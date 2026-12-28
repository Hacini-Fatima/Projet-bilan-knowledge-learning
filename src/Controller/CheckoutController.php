<?php

namespace App\Controller;

use App\Entity\Purchase;
use App\Entity\PurchaseItem;
use App\Entity\User;
use App\Repository\CursusRepository;
use App\Repository\LessonRepository;
use App\Service\CartService;
use App\Service\StripeService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class CheckoutController extends AbstractController
{
    // Start checkout (/checkout)
    #[Route('/checkout', name: 'app_checkout')]
    public function checkout(
        CartService $cart,
        CursusRepository $cursusRepo,
        LessonRepository $lessonRepo,
        EntityManagerInterface $em,
        StripeService $stripe
    ): Response {
        // Block if account not verified
        /** @var User $user */
        $user = $this->getUser();
        if (!$user->isVerified()) {
            $this->addFlash('error', 'Activez votre compte avant d\'acheter.');
            return $this->redirectToRoute('app_cart');
        }

        $items = $cart->getItems();
        if (empty($items)) {
            return $this->redirectToRoute('app_cart');
        }

        // Create Purchase
        $purchase = new Purchase();
        $purchase->setUser($user);
        $purchase->setStatus('pending');
        $purchase->setTotal($cart->getTotal());
        $purchase->setCreatedAt(new \DateTimeImmutable());
        $purchase->setCreatedBy($user->getEmail());

        foreach ($items as $key => $item) {
            $pi = new PurchaseItem();
            $pi->setItemType($item['type']);
            $pi->setUnitPrice($item['price']);
            $pi->setPurchase($purchase);
            $pi->setCreatedAt(new \DateTimeImmutable());
            $pi->setCreatedBy($user->getEmail());

            if ($item['type'] === 'cursus') {
                \call_user_func([$pi, 'setCursus'], $cursusRepo->find($item['id']));
            } else {
                $pi->setLesson($lessonRepo->find($item['id']));
            }
            $em->persist($pi);
        }

        $em->persist($purchase);
        $em->flush();

        // Create Stripe PaymentIntent
        $intent = $stripe->createPaymentIntent($purchase->getTotal());

        $cart->clear();

        return $this->render('checkout/index.html.twig', [
            'clientSecret' => $intent->client_secret,
            'purchase' => $purchase,
        ]);
    }

    // Payment success (/checkout/success/{id})
    #[Route('/checkout/success/{id}', name: 'app_checkout_success')]
    public function success(Purchase $purchase, EntityManagerInterface $em): Response
    {
        $purchase->setStatus('paid');
        $purchase->setUpdatedAt(new \DateTimeImmutable());
        $em->flush();

        return $this->render('checkout/success.html.twig', ['purchase' => $purchase]);
    }
}