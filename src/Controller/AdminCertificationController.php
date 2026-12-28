<?php

namespace App\Controller;

use App\Repository\CertificationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/certifications')]
#[IsGranted('ROLE_ADMIN')]
class AdminCertificationController extends AbstractController
{
    // List all certifications (admin view)
    #[Route('', name: 'app_admin_certifications')]
    public function index(CertificationRepository $certRepo): Response
    {
        return $this->render('admin/certifications.html.twig', [
            'certifications' => $certRepo->findAll(),
        ]);
    }
}