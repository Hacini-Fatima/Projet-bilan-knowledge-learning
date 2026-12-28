<?php

namespace App\Controller;

use App\Repository\ThemeRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    // Home page (/): list of all themes
    #[Route('/', name: 'app_home')]
    public function index(ThemeRepository $themeRepo): Response
    {
        return $this->render('home/index.html.twig', [
            'themes' => $themeRepo->findAll(),
        ]);
    }
}