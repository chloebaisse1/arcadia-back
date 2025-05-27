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
    #[Route('/like/{animalId}', methods: ['POST', 'OPTIONS'])]
    public function likeAnimal(Request $request, int $animalId, DocumentManager $dm): JsonResponse
    {
        // Si la méthode est OPTIONS, renvoie les en-têtes CORS
        if ($request->isMethod('OPTIONS')) {
            return new JsonResponse(null, 200, [
                'Access-Control-Allow-Origin' => 'http://localhost:3307',  // Origin autorisée
                'Access-Control-Allow-Methods' => 'POST, OPTIONS',
                'Access-Control-Allow-Headers' => 'Content-Type, Authorization',
                'Access-Control-Allow-Credentials' => 'true', // Si nécessaire
                'Access-Control-Max-Age' => '3600',
            ]);
        }

        // Recherche le compteur de likes pour l'animal
        $likeCounter = $dm->getRepository(LikeCounter::class)->findOneBy(['animalId' => $animalId]);

        if (!$likeCounter) {
            // Crée un nouveau compteur de likes si aucun n'existe
            $likeCounter = new LikeCounter($animalId);  // Utilise le constructeur avec l'animalId en int
        }

        // Incrémente le compteur de likes
        $likeCounter->increment();

        // Sauvegarde le compteur dans la base de données
        $dm->persist($likeCounter);
        $dm->flush();

        return new JsonResponse(['message' => 'Like added', 'likes' => $likeCounter->getCount()], 201);
    }

    #[Route('/likes', methods: ['GET', 'OPTIONS'])]
    public function getLikes(Request $request, DocumentManager $dm): JsonResponse
    {
        // Si la méthode est OPTIONS, renvoie les en-têtes CORS
        if ($request->isMethod('OPTIONS')) {
            return new JsonResponse(null, 200, [
                'Access-Control-Allow-Origin' => 'http://localhost:3307',  // Origin autorisée
                'Access-Control-Allow-Methods' => 'GET, OPTIONS',
                'Access-Control-Allow-Headers' => 'Content-Type, Authorization',
                'Access-Control-Allow-Credentials' => 'true',
                'Access-Control-Max-Age' => '3600',
            ]);
        }

        // Récupère tous les compteurs de likes
        $likeCounters = $dm->getRepository(LikeCounter::class)->findAll();

        // Organise les données sous forme de tableau d'objets avec 'animalId' et 'likes'
        $likes = [];
        foreach ($likeCounters as $likeCounter) {
            $likes[$likeCounter->getAnimalId()] = $likeCounter->getCount();
        }

        // Retourne les likes sous forme de tableau d'objets
        return new JsonResponse(['likes' => $likes], 200);

        // ajout d'un commentaire pour forcer le build
    }
}