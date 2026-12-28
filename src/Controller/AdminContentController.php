<?php

namespace App\Controller;

use App\Entity\Cursus;
use App\Entity\Lesson;
use App\Entity\Theme;
use App\Repository\CursusRepository;
use App\Repository\ThemeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/content')]
#[IsGranted('ROLE_ADMIN')]
class AdminContentController extends AbstractController
{
    // List all themes
    #[Route('', name: 'app_admin_content')]
    public function index(ThemeRepository $themeRepo): Response
    {
        return $this->render('admin/content.html.twig', ['themes' => $themeRepo->findAll()]);
    }

    // Add a new theme
    #[Route('/theme/new', name: 'app_admin_theme_new', methods: ['POST'])]
    public function newTheme(Request $request, EntityManagerInterface $em): Response
    {
        // CSRF check
        if (!$this->isCsrfTokenValid('theme_new', $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }

        $theme = new Theme();
        $theme->setName($request->request->get('name'));
        $theme->setSlug($request->request->get('slug'));
        $theme->setCreatedAt(new \DateTimeImmutable());

        $user = $this->getUser();
        if (!$user instanceof \App\Entity\User) {
            throw $this->createAccessDeniedException();
        }
        $theme->setCreatedBy($user->getEmail());

        $em->persist($theme);
        $em->flush();

        return $this->redirectToRoute('app_admin_content');
    }

    // Add a new cursus to a theme
    #[Route('/cursus/new', name: 'app_admin_cursus_new', methods: ['POST'])]
    public function newCursus(Request $request, ThemeRepository $themeRepo, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('cursus_new', $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }

        $cursus = new Cursus();
        $cursus->setTitle($request->request->get('title'));
        $cursus->setPrice((int) $request->request->get('price'));
        $cursus->setTheme($themeRepo->find($request->request->get('theme')));
        $cursus->setCreatedAt(new \DateTimeImmutable());

        $user = $this->getUser();
        if (!$user instanceof \App\Entity\User) {
            throw $this->createAccessDeniedException();
        }
        $cursus->setCreatedBy($user->getEmail());

        $em->persist($cursus);
        $em->flush();

        return $this->redirectToRoute('app_admin_content');
    }

    // Add a new lesson to a cursus
    #[Route('/lesson/new', name: 'app_admin_lesson_new', methods: ['POST'])]
    public function newLesson(Request $request, CursusRepository $cursusRepo, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('lesson_new', $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }

        $lesson = new Lesson();
        $lesson->setTitle($request->request->get('title'));
        $lesson->setPrice((int) $request->request->get('price'));
        $lesson->setContent($request->request->get('content'));
        $lesson->setVideoUrl($request->request->get('videoUrl'));
        $lesson->setCursus($cursusRepo->find($request->request->get('cursus')));
        $lesson->setCreatedAt(new \DateTimeImmutable());

        $user = $this->getUser();
        if (!$user instanceof \App\Entity\User) {
            throw $this->createAccessDeniedException();
        }
        $lesson->setCreatedBy($user->getEmail());

        $em->persist($lesson);
        $em->flush();

        return $this->redirectToRoute('app_admin_content');
    }

    // Delete a theme
    #[Route('/theme/{id}/delete', name: 'app_admin_theme_delete', methods: ['POST'])]
    public function deleteTheme(Theme $theme, Request $request, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('delete_theme_' . $theme->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }

        $em->remove($theme);
        $em->flush();

        return $this->redirectToRoute('app_admin_content');
    }

    // Delete a cursus
    #[Route('/cursus/{id}/delete', name: 'app_admin_cursus_delete', methods: ['POST'])]
    public function deleteCursus(Cursus $cursus, Request $request, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('delete_cursus_' . $cursus->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }

        $em->remove($cursus);
        $em->flush();

        return $this->redirectToRoute('app_admin_content');
    }

    // Delete a lesson
    #[Route('/lesson/{id}/delete', name: 'app_admin_lesson_delete', methods: ['POST'])]
    public function deleteLesson(Lesson $lesson, Request $request, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('delete_lesson_' . $lesson->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }

        $em->remove($lesson);
        $em->flush();

        return $this->redirectToRoute('app_admin_content');
    }
}