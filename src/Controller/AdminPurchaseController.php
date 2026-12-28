<?php

namespace App\Controller;

use App\Entity\Purchase;
use App\Repository\PurchaseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/purchases')]
#[IsGranted('ROLE_ADMIN')]
class AdminPurchaseController extends AbstractController
{
    // List all purchases
    #[Route('', name: 'app_admin_purchases')]
    public function index(PurchaseRepository $purchaseRepo): Response
    {
        return $this->render('admin/purchases.html.twig', [
            'purchases' => $purchaseRepo->findAll(),
        ]);
    }

    // Delete a purchase (admin only)
    #[Route('/{id}/delete', name: 'app_admin_purchase_delete', methods: ['POST'])]
    public function delete(Purchase $purchase, Request $request, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('delete_purchase_' . $purchase->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }

        // Remove items first (FK constraints)
        foreach ($purchase->getItems() as $item) {
            $em->remove($item);
        }

        $em->remove($purchase);
        $em->flush();

        $this->addFlash('success', 'Achat supprimé.');
        return $this->redirectToRoute('app_admin_purchases');
    }
}