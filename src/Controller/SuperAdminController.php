<?php

namespace App\Controller;

use App\Entity\Evenement;
use App\Entity\Reservation;
use App\Entity\Utilisateur;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Pages réservées au ROLE_SUPER_ADMIN.
 * Les listes utilisent des requêtes personnalisées écrites dans les repositories.
 */
#[IsGranted('ROLE_SUPER_ADMIN')]
#[Route('/super-admin')]
class SuperAdminController extends AbstractController
{
    /**
     * Evénements complets (plus aucune place restante).
     */
    #[Route('/evenements-complets', name: 'app_super_admin_complets')]
    public function complets(EntityManagerInterface $em): Response
    {
        return $this->render('super_admin/complets.html.twig', [
            'evenements' => $em->getRepository(Evenement::class)->findComplets(),
        ]);
    }

    /**
     * Réservations d'un événement avec le nom de l'utilisateur et le nombre de places.
     */
    #[Route('/evenement/{id}/reservations', name: 'app_super_admin_reservations')]
    public function reservations(Evenement $evenement, EntityManagerInterface $em): Response
    {
        return $this->render('super_admin/reservations.html.twig', [
            'evenement' => $evenement,
            'reservations' => $em->getRepository(Reservation::class)->findByEvenementAvecUtilisateur($evenement),
        ]);
    }

    /**
     * Utilisateurs inscrits aujourd'hui, du plus récent au plus ancien.
     */
    #[Route('/inscrits-aujourdhui', name: 'app_super_admin_inscrits')]
    public function inscrits(EntityManagerInterface $em): Response
    {
        return $this->render('super_admin/inscrits.html.twig', [
            'utilisateurs' => $em->getRepository(Utilisateur::class)->findInscritsAujourdhui(),
        ]);
    }
}
