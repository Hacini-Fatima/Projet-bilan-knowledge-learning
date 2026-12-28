<?php

namespace App\Controller;

use App\Entity\Cursus;
use App\Entity\Lesson;
use App\Entity\User;
use App\Service\CartService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/cart', name: 'app_cart')]
class CartController extends AbstractController
{
    // Show cart 
    #[Route('', name: '')]
    public function index(CartService $cart): Response
    {
        return $this->render('cart/index.html.twig', [
            'items' => $cart->getItems(),
            'total' => $cart->getTotal(),
        ]);
    }

    // Add a cursus to cart
    #[Route('/add/cursus/{id}', name: '_add_cursus')]
    public function addCursus(Cursus $cursus, CartService $cart): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
 
        /** @var User $user */
        $user = $this->getUser();

        // Block purchase if account is not verified
        if (!$user->isVerified()) {
            $this->addFlash('error', 'Veuillez activer votre compte par email avant d\'acheter.');
            return $this->redirectToRoute('app_cursus_show', ['id' => $cursus->getId()]);
        }

        $cart->add('cursus', $cursus->getId(), $cursus->getPrice());
        return $this->redirectToRoute('app_cart');
    }

    // Add a lesson to cart
    #[Route('/add/lesson/{id}', name: '_add_lesson')]
    public function addLesson(Lesson $lesson, CartService $cart): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        /** @var User $user */
        $user = $this->getUser();

        if (!$user->isVerified()) {
            $this->addFlash('error', 'Veuillez activer votre compte par email avant d\'acheter.');
            return $this->redirectToRoute('app_lesson_show', ['id' => $lesson->getId()]);
        }

        $cart->add('lesson', $lesson->getId(), $lesson->getPrice());
        return $this->redirectToRoute('app_cart');
    }

    // Remove an item from cart
    #[Route('/remove/{key}', name: '_remove', methods: ['POST'])]
    public function remove(string $key, Request $request, CartService $cart): Response
    {
        // CSRF check
        if (!$this->isCsrfTokenValid('cart_remove_' . $key, $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }

        $cart->remove($key);
        return $this->redirectToRoute('app_cart');
    }
}