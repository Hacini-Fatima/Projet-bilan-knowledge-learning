<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\CertificationRepository;
use App\Repository\LessonProgressRepository;
use App\Repository\PurchaseRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/users')]
#[IsGranted('ROLE_ADMIN')]
class AdminUserController extends AbstractController
{
    // List all users
    #[Route('', name: 'app_admin_users')]
    public function index(UserRepository $userRepo): Response
    {
        return $this->render('admin/users.html.twig', ['users' => $userRepo->findAll()]);
    }

    // Show user detail: purchases, certifications, lesson progress
    #[Route('/{id}', name: 'app_admin_user_show', methods: ['GET'])]
    public function show(
        User $user,
        PurchaseRepository $purchaseRepo,
        CertificationRepository $certRepo,
        LessonProgressRepository $progressRepo
    ): Response {
        return $this->render('admin/user_show.html.twig', [
            'user' => $user,
            'purchases' => $purchaseRepo->findBy(['user' => $user]),
            'certifications' => $certRepo->findBy(['user' => $user]),
            'progress' => $progressRepo->findBy(['user' => $user]),
        ]);
    }

    // Change user role
    #[Route('/{id}/role', name: 'app_admin_user_role', methods: ['POST'])]
    public function role(User $user, Request $request, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('role_user_' . $user->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }

        $role = $request->request->get('role');
        $user->setRoles([$role]);
        $em->flush();

        $this->addFlash('success', 'Rôle mis à jour.');
        return $this->redirectToRoute('app_admin_users');
    }

    // Delete user
    #[Route('/{id}/delete', name: 'app_admin_user_delete', methods: ['POST'])]
    public function delete(User $user, Request $request, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('delete_user_' . $user->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }

        $em->remove($user);
        $em->flush();

        $this->addFlash('success', 'Utilisateur supprimé.');
        return $this->redirectToRoute('app_admin_users');
    }
}