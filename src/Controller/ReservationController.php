<?php

namespace App\Controller;

use App\Entity\Reservation;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Réservations de l'internaute connecté.
 */
#[IsGranted('ROLE_USER')]
class ReservationController extends AbstractController
{
    /**
     * Liste "Mes réservations".
     */
    #[Route('/mes-reservations', name: 'app_reservation_index')]
    public function index(EntityManagerInterface $em): Response
    {
        $reservations = $em->getRepository(Reservation::class)->findBy(
            ['utilisateur' => $this->getUser()],
            ['dateReservation' => 'DESC']
        );

        return $this->render('reservation/index.html.twig', [
            'reservations' => $reservations,
        ]);
    }

    /**
     * Annulation d'une réservation (POST + jeton CSRF).
     * La réservation n'est pas supprimée : son état passe à false.
     */
    #[Route('/reservation/{id}/annuler', name: 'app_reservation_annuler', methods: ['POST'])]
    public function annuler(Reservation $reservation, Request $request, EntityManagerInterface $em, TranslatorInterface $translator): Response
    {
        // On vérifie que la réservation appartient bien à l'utilisateur connecté
        if ($reservation->getUtilisateur() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        if (!$this->isCsrfTokenValid('annuler'.$reservation->getId(), $request->request->get('csrf'))) {
            $this->addFlash('danger', $translator->trans('flash.csrf_invalide'));
        } elseif (!$reservation->isEtat() || $reservation->getEvenement()->isPasse()) {
            // Déjà annulée ou événement passé : annulation impossible
            $this->addFlash('danger', $translator->trans('flash.reservation.annulation_impossible'));
        } else {
            $reservation->setEtat(false);
            $em->persist($reservation);
            $em->flush();
            $this->addFlash('success', $translator->trans('flash.reservation.annulee'));
        }

        return $this->redirectToRoute('app_reservation_index');
    }
}
