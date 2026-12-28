<?php

namespace App\Controller;

use App\Entity\Certification;
use App\Repository\CertificationRepository;
use App\Repository\PurchaseItemRepository;
use App\Repository\ThemeRepository;
use App\Service\AccessService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CertificationController extends AbstractController
{
    // List certifications + purchased cursus/lessons (/certifications)
    #[Route('/certifications', name: 'app_certifications')]
    public function index(
        CertificationRepository $certRepo,
        PurchaseItemRepository $purchaseItemRepo,
        ThemeRepository $themeRepo,
        AccessService $access,
        EntityManagerInterface $em
    ): Response {
        $user = $this->getUser();

        // Auto-grant certification if all lessons of a theme are validated
        foreach ($themeRepo->findAll() as $theme) {
            $allValidated = true;
            foreach ($theme->getCursus() as $cursus) {
                if (!$access->isCursusValidated($user, $cursus)) {
                    $allValidated = false;
                    break;
                }
            }
            if ($allValidated && count($theme->getCursus()) > 0) {
                $existing = $certRepo->findOneBy(['user' => $user, 'theme' => $theme]);
                if (!$existing) {
                    $cert = new Certification();
                    $cert->setUser($user);
                    $cert->setTheme($theme);
                    $cert->setObtainedAt(new \DateTimeImmutable());
                    $cert->setCreatedAt(new \DateTimeImmutable());
                    $cert->setCreatedBy($user->getUserIdentifier());
                    $em->persist($cert);
                    $em->flush();
                }
            }
        }

        // Get purchased items (cursus / lessons) where purchase status is paid
        $purchasedItems = $purchaseItemRepo->findByUserAndPaid($user);

        return $this->render('certification/index.html.twig', [
            'certifications' => $certRepo->findBy(['user' => $user]),
            'purchasedItems' => $purchasedItems,
        ]);
    }
}