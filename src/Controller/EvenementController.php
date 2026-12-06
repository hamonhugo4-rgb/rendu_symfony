<?php

namespace App\Controller;

use App\Entity\Evenement;
use App\Entity\Reservation;
use App\Form\ReservationType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Partie publique des événements : fiche d'un événement et réservation.
 */
class EvenementController extends AbstractController
{
    /**
     * Fiche d'un événement. L'événement est récupéré automatiquement
     * grâce au paramConverter (404 si l'id n'existe pas).
     */
    #[Route('/evenement/{id}', name: 'app_evenement_show', requirements: ['id' => '\d+'])]
    public function show(Evenement $evenement, Request $request, EntityManagerInterface $em, TranslatorInterface $translator): Response
    {
        // Formulaire de réservation
        $reservation = new Reservation();
        $form = $this->createForm(ReservationType::class, $reservation);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            // Il faut être connecté pour réserver
            $this->denyAccessUnlessGranted('ROLE_USER');

            if (!$form->isValid()) {
                $this->addFlash('danger', $translator->trans('flash.formulaire_invalide'));
            } elseif ($evenement->isPasse()) {
                // On ne réserve pas pour un événement passé
                $this->addFlash('danger', $translator->trans('flash.reservation.evenement_passe'));
            } elseif ($reservation->getNbPlaces() > $evenement->getPlacesRestantes()) {
                // Impossible de réserver plus de places qu'il n'en reste
                $this->addFlash('danger', $translator->trans('flash.reservation.places_insuffisantes'));
            } else {
                // L'utilisateur connecté et l'événement sont attribués automatiquement
                $reservation->setUtilisateur($this->getUser());
                $reservation->setEvenement($evenement);

                $em->persist($reservation);
                $em->flush();

                $this->addFlash('success', $translator->trans('flash.reservation.ajoutee'));

                return $this->redirectToRoute('app_evenement_show', ['id' => $evenement->getId()]);
            }
        }

        return $this->render('evenement/show.html.twig', [
            'evenement' => $evenement,
            'form' => $form,
        ]);
    }
}
