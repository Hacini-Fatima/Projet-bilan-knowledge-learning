<?php

namespace App\DataFixtures;

use App\Entity\Cursus;
use App\Entity\Lesson;
use App\Entity\Theme;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ContentFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Themes, cursus and lessons from the brief (prices in cents)
        $data = [
            'Musique' => [
                ['Cursus d\'initiation à la guitare', 50, [
                    ['Leçon n°1 : Découverte de l\'instrument', 26],
                    ['Leçon n°2 : Les accords et les gammes', 26],
                ]],
                ['Cursus d\'initiation au piano', 50, [
                    ['Leçon n°1 : Découverte de l\'instrument', 26],
                    ['Leçon n°2 : Les accords et les gammes', 26],
                ]],
            ],
            'Informatique' => [
                ['Cursus d\'initiation au développement web', 60, [
                    ['Leçon n°1 : Les langages Html et CSS', 32],
                    ['Leçon n°2 : Dynamiser votre site avec Javascript', 32],
                ]],
            ],
            'Jardinage' => [
                ['Cursus d\'initiation au jardinage', 30, [
                    ['Leçon n°1 : Les outils du jardinier', 16],
                    ['Leçon n°2 : Jardiner avec la lune', 16],
                ]],
            ],
            'Cuisine' => [
                ['Cursus d\'initiation à la cuisine', 44, [
                    ['Leçon n°1 : Les modes de cuisson', 23],
                    ['Leçon n°2 : Les saveurs', 23],
                ]],
                ['Cursus d\'initiation à l\'art du dressage culinaire', 48, [
                    ['Leçon n°1 : Mettre en œuvre le style dans l\'assiette', 26],
                    ['Leçon n°2 : Harmoniser un repas à quatre plats', 26],
                ]],
            ],
        ];

        foreach ($data as $themeName => $cursusList) {
            $theme = new Theme();
            $theme->setName($themeName);
            $theme->setSlug(strtolower(str_replace(' ', '-', $themeName)));
            $theme->setCreatedAt(new \DateTimeImmutable());
            $theme->setCreatedBy('fixtures');
            $manager->persist($theme);

            foreach ($cursusList as [$cursusTitle, $cursusPrice, $lessons]) {
                $cursus = new Cursus();
                $cursus->setTitle($cursusTitle);
                $cursus->setPrice($cursusPrice * 100);
                $cursus->setTheme($theme);
                $cursus->setCreatedAt(new \DateTimeImmutable());
                $cursus->setCreatedBy('fixtures');
                $manager->persist($cursus);

                foreach ($lessons as [$lessonTitle, $lessonPrice]) {
                    $lesson = new Lesson();
                    $lesson->setTitle($lessonTitle);
                    $lesson->setPrice($lessonPrice * 100);
                    $lesson->setContent("Lorem ipsum dolor sit amet, consectetur adipiscing elit.");
                    $lesson->setVideoUrl('https://www.youtube.com/embed/dQw4w9WgXcQ');
                    $lesson->setCursus($cursus);
                    $lesson->setCreatedAt(new \DateTimeImmutable());
                    $lesson->setCreatedBy('fixtures');
                    $manager->persist($lesson);
                }
            }
        }

        $manager->flush();
    }
}