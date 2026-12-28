<?php

namespace App\Controller;

use App\Entity\Cursus;
use App\Entity\Lesson;
use App\Entity\Theme;
use App\Service\AccessService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ThemeController extends AbstractController
{
    // Show a theme with its cursus list (/theme/{id})
    #[Route('/theme/{id}', name: 'app_theme_show')]
    public function show(Theme $theme): Response
    {
        return $this->render('theme/show.html.twig', [
            'theme' => $theme,
        ]);
    }

    // Show a cursus with its lessons (/cursus/{id})
    #[Route('/cursus/{id}', name: 'app_cursus_show')]
    public function cursus(Cursus $cursus, AccessService $access): Response
    {
        $user = $this->getUser();
        return $this->render('cursus/show.html.twig', [
            'cursus' => $cursus,
            'hasAccess' => $user ? $access->canAccessCursus($user, $cursus) : false,
        ]);
    }

    // Show a lesson (/lesson/{id}) -> only if purchased
    #[Route('/lesson/{id}', name: 'app_lesson_show')]
    public function lesson(Lesson $lesson, AccessService $access): Response
    {
        $user = $this->getUser();

        if (!$user || !$access->canAccessLesson($user, $lesson)) {
            $this->addFlash('error', 'Vous devez acheter cette leçon ou son cursus pour y accéder.');
            return $this->redirectToRoute('app_cursus_show', ['id' => $lesson->getCursus()->getId()]);
        }

        return $this->render('lesson/show.html.twig', [
            'lesson' => $lesson,
            'cursusValidated' => $access->isCursusValidated($user, $lesson->getCursus()),
            'hasAccess' => $access->canAccessLesson($user, $lesson),
        ]);
    }

    // Validate a lesson (POST /lesson/{id}/validate)
    #[Route('/lesson/{id}/validate', name: 'app_lesson_validate', methods: ['POST'])]
    public function validateLesson(Lesson $lesson, AccessService $access, Request $request): Response
    {
        if (!$this->isCsrfTokenValid('validate_lesson_' . $lesson->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }

        $user = $this->getUser();
        if (!$user || !$access->canAccessLesson($user, $lesson)) {
            $this->addFlash('error', 'Accès refusé.');
            return $this->redirectToRoute('app_home');
        }

        $access->validateLesson($user, $lesson);
        $this->addFlash('success', 'Leçon validée !');

        return $this->redirectToRoute('app_lesson_show', ['id' => $lesson->getId()]);
    }
}