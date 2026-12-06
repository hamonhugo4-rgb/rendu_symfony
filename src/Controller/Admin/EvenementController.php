<?php

namespace App\Controller\Admin;

use App\Entity\Evenement;
use App\Form\EvenementType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Administration des événements (make:crud adapté : upload de l'affiche,
 * validation, messages flash traduits, sécurité).
 */
#[IsGranted('ROLE_ADMIN')]
#[Route('/admin/evenement')]
class EvenementController extends AbstractController
{
    #[Route('', name: 'app_admin_evenement_index', methods: ['GET'])]
    public function index(EntityManagerInterface $em): Response
    {
        return $this->render('admin/evenement/index.html.twig', [
            'evenements' => $em->getRepository(Evenement::class)->findBy([], ['dateEvenement' => 'ASC']),
        ]);
    }

    #[Route('/ajouter', name: 'app_admin_evenement_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em, TranslatorInterface $translator): Response
    {
        $evenement = new Evenement();
        $form = $this->createForm(EvenementType::class, $evenement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UploadedFile $afficheFile */
            $afficheFile = $form->get('affiche')->getData();

            // Upload de l'affiche si un fichier a été envoyé
            if ($afficheFile) {
                $nomFichier = $this->uploadAffiche($afficheFile);
                if ($nomFichier == null) {
                    $this->addFlash('danger', $translator->trans('flash.upload_erreur'));

                    return $this->redirectToRoute('app_admin_evenement_new');
                }
                $evenement->setAffiche($nomFichier);
            }

            $em->persist($evenement);
            $em->flush();

            $this->addFlash('success', $translator->trans('flash.evenement.ajoute'));

            return $this->redirectToRoute('app_evenement_show', ['id' => $evenement->getId()]);
        } elseif ($form->isSubmitted()) {
            $this->addFlash('danger', $translator->trans('flash.formulaire_invalide'));
        }

        return $this->render('admin/evenement/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}/modifier', name: 'app_admin_evenement_edit', methods: ['GET', 'POST'])]
    public function edit(Evenement $evenement, Request $request, EntityManagerInterface $em, TranslatorInterface $translator): Response
    {
        $form = $this->createForm(EvenementType::class, $evenement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UploadedFile $afficheFile */
            $afficheFile = $form->get('affiche')->getData();

            // Nouvelle affiche : on l'upload puis on supprime l'ancienne du serveur
            if ($afficheFile) {
                $nomFichier = $this->uploadAffiche($afficheFile);
                if ($nomFichier == null) {
                    $this->addFlash('danger', $translator->trans('flash.upload_erreur'));

                    return $this->redirectToRoute('app_admin_evenement_edit', ['id' => $evenement->getId()]);
                }

                $ancienneAffiche = $this->getParameter('upload_directory').'/'.$evenement->getAffiche();
                if ($evenement->getAffiche() != null && file_exists($ancienneAffiche)) {
                    unlink($ancienneAffiche);
                }

                $evenement->setAffiche($nomFichier);
            }

            $em->flush();

            $this->addFlash('success', $translator->trans('flash.evenement.modifie'));

            return $this->redirectToRoute('app_evenement_show', ['id' => $evenement->getId()]);
        } elseif ($form->isSubmitted()) {
            $this->addFlash('danger', $translator->trans('flash.formulaire_invalide'));
        }

        return $this->render('admin/evenement/edit.html.twig', [
            'evenement' => $evenement,
            'form' => $form,
        ]);
    }

    /**
     * Suppression : l'affiche est supprimée du serveur par l'événement
     * Doctrine PostRemove de l'entité Evenement.
     */
    #[Route('/{id}/supprimer', name: 'app_admin_evenement_delete', methods: ['POST'])]
    public function delete(Evenement $evenement, Request $request, EntityManagerInterface $em, TranslatorInterface $translator): Response
    {
        if ($this->isCsrfTokenValid('delete'.$evenement->getId(), $request->request->get('csrf'))) {
            $em->remove($evenement);
            $em->flush();
            $this->addFlash('success', $translator->trans('flash.evenement.supprime'));
        } else {
            $this->addFlash('danger', $translator->trans('flash.csrf_invalide'));
        }

        return $this->redirectToRoute('app_admin_evenement_index');
    }

    /**
     * Déplace le fichier uploadé dans le dossier défini dans services.yaml
     * avec un nom unique. Retourne le nom du fichier, ou null en cas d'erreur.
     */
    private function uploadAffiche(UploadedFile $afficheFile): ?string
    {
        $nomFichier = uniqid().'.'.$afficheFile->guessExtension();

        try {
            $afficheFile->move($this->getParameter('upload_directory'), $nomFichier);
        } catch (FileException $e) {
            return null;
        }

        return $nomFichier;
    }
}
