<?php

namespace App\Service;

use App\Entity\Cursus;
use App\Entity\Lesson;
use App\Entity\LessonProgress;
use App\Entity\User;
use App\Repository\LessonProgressRepository;
use App\Repository\PurchaseItemRepository;
use Doctrine\ORM\EntityManagerInterface;

class AccessService
{
    public function __construct(
        private PurchaseItemRepository $purchaseItemRepo,
        private LessonProgressRepository $progressRepo,
        private EntityManagerInterface $em
    ) {}

    // Check if user bought this lesson or its parent cursus
    public function canAccessLesson(User $user, Lesson $lesson): bool
    {
        // Admin can access all lessons
        if (in_array('ROLE_ADMIN', $user->getRoles())) {
            return true;
        }
    
        if (!$user->isVerified()) {
            return false;
        }

        $items = $this->purchaseItemRepo->findByUserAndPaid($user);

        foreach ($items as $item) {
            if ($item->getLesson() === $lesson) {
                return true;
            }
            if ($item->getCursus() === $lesson->getCursus()) {
                return true;
            }
        }
        return false;
    }

    // Check if user bought this cursus
    // Check if user bought this cursus (or is admin)
    public function canAccessCursus(User $user, Cursus $cursus): bool
    {
        // Admin can access all cursus
        if (in_array('ROLE_ADMIN', $user->getRoles())) {
            return true;
        }

        if (!$user->isVerified()) {
            return false;
        }

        $items = $this->purchaseItemRepo->findByUserAndPaid($user);
        foreach ($items as $item) {
            if ($item->getCursus() === $cursus) {
                return true;
            }
        }
        return false;
    }
    
    // Validate a lesson for the user (creates or updates LessonProgress)
    public function validateLesson(User $user, Lesson $lesson): void
    {
        $progress = $this->progressRepo->findOneBy(['user' => $user, 'lesson' => $lesson]);
        if (!$progress) {
            $progress = new LessonProgress();
            $progress->setUser($user);
            $progress->setLesson($lesson);
            $progress->setCreatedAt(new \DateTimeImmutable());
            $progress->setCreatedBy($user->getEmail());
            $this->em->persist($progress);
        }
        $progress->setIsValidated(true);
        $progress->setValidatedAt(new \DateTimeImmutable());
        $progress->setUpdatedAt(new \DateTimeImmutable());
        $this->em->flush();
    }

    // Check if all lessons of a cursus are validated
    public function isCursusValidated(User $user, Cursus $cursus): bool
    {
        foreach ($cursus->getLessons() as $lesson) {
            $progress = $this->progressRepo->findOneBy(['user' => $user, 'lesson' => $lesson]);
            if (!$progress || !$progress->isValidated()) {
                return false;
            }
        }
        return true;
    }
}