<?php

namespace App\Controller;

use App\Document\LikeCounter;
use Doctrine\ODM\MongoDB\DocumentManager;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class LikeCounterController extends AbstractController
{
    #[Route('/like/{animalId}', methods: ['POST'])]
    public function likeAnimal(int $animalId, DocumentManager $dm): JsonResponse
    {
        // Recherche le compteur de likes pour l'animal
        $likeCounter = $dm->getRepository(LikeCounter::class)->findOneBy(['animalId' => $animalId]);

        if (!$likeCounter) {
            // Crée un nouveau compteur de likes si aucun n'existe
            $likeCounter = new LikeCounter($animalId);
        }

        // Incrémente le compteur de likes
        $likeCounter->increment();

        // Sauvegarde dans la base de données
        $dm->persist($likeCounter);
        $dm->flush();

        return new JsonResponse([
            'message' => 'Like added',
            'likes' => $likeCounter->getCount(),
        ], 201);
    }

    #[Route('/likes', methods: ['GET'])]
    public function getLikes(DocumentManager $dm): JsonResponse
    {
        $likeCounters = $dm->getRepository(LikeCounter::class)->findAll();

        $likes = [];
        foreach ($likeCounters as $likeCounter) {
            $likes[$likeCounter->getAnimalId()] = $likeCounter->getCount();
        }

        return new JsonResponse(['likes' => $likes], 200);
    }
}