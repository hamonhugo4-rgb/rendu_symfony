<?php

namespace App\Controller;

use App\Entity\Categorie;
use App\Entity\Evenement;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Page d'accueil : liste des événements à venir.
 */
class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(EntityManagerInterface $em, Request $request): Response
    {
        // Filtre par catégorie : l'id de la catégorie est passé en paramètre GET (?categorie=1)
        $categorieSelectionnee = null;
        if ($request->query->get('categorie')) {
            $categorieSelectionnee = $em->getRepository(Categorie::class)->find($request->query->get('categorie'));
        }

        // Evénements à venir, du plus proche au plus lointain (requête dans EvenementRepository)
        $evenements = $em->getRepository(Evenement::class)->findAVenir($categorieSelectionnee);

        return $this->render('home/index.html.twig', [
            'evenements' => $evenements,
            'categories' => $em->getRepository(Categorie::class)->findBy([], ['nom' => 'ASC']),
            'categorieSelectionnee' => $categorieSelectionnee,
        ]);
    }
}
