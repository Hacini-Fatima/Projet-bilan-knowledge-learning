<?php

namespace App\Controller;

use App\Repository\PurchaseRepository;
use App\Repository\ThemeRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin')]
#[IsGranted('ROLE_ADMIN')]
class AdminController extends AbstractController
{
    // Admin dashboard (/admin)
    #[Route('', name: 'app_admin')]
    public function index(
        UserRepository $userRepo,
        ThemeRepository $themeRepo,
        PurchaseRepository $purchaseRepo
    ): Response {
        return $this->render('admin/index.html.twig', [
            'users' => $userRepo->findAll(),
            'themes' => $themeRepo->findAll(),
            'purchases' => $purchaseRepo->findAll(),
        ]);
    }
}