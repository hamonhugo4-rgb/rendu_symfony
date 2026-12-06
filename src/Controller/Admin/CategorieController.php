<?php

namespace App\Controller\Admin;

use App\Entity\Categorie;
use App\Form\CategorieType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Administration des catégories (généré avec make:crud puis adapté :
 * validation, messages flash traduits, sécurité).
 */
#[IsGranted('ROLE_ADMIN')]
#[Route('/admin/categorie')]
class CategorieController extends AbstractController
{
    #[Route('', name: 'app_admin_categorie_index', methods: ['GET'])]
    public function index(EntityManagerInterface $em): Response
    {
        return $this->render('admin/categorie/index.html.twig', [
            'categories' => $em->getRepository(Categorie::class)->findBy([], ['nom' => 'ASC']),
        ]);
    }

    #[Route('/ajouter', name: 'app_admin_categorie_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em, TranslatorInterface $translator): Response
    {
        $categorie = new Categorie();
        $form = $this->createForm(CategorieType::class, $categorie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($categorie);
            $em->flush();

            $this->addFlash('success', $translator->trans('flash.categorie.ajoutee'));

            return $this->redirectToRoute('app_admin_categorie_index');
        } elseif ($form->isSubmitted()) {
            $this->addFlash('danger', $translator->trans('flash.formulaire_invalide'));
        }

        return $this->render('admin/categorie/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}/modifier', name: 'app_admin_categorie_edit', methods: ['GET', 'POST'])]
    public function edit(Categorie $categorie, Request $request, EntityManagerInterface $em, TranslatorInterface $translator): Response
    {
        $form = $this->createForm(CategorieType::class, $categorie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->addFlash('success', $translator->trans('flash.categorie.modifiee'));

            return $this->redirectToRoute('app_admin_categorie_index');
        } elseif ($form->isSubmitted()) {
            $this->addFlash('danger', $translator->trans('flash.formulaire_invalide'));
        }

        return $this->render('admin/categorie/edit.html.twig', [
            'categorie' => $categorie,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/supprimer', name: 'app_admin_categorie_delete', methods: ['POST'])]
    public function delete(Categorie $categorie, Request $request, EntityManagerInterface $em, TranslatorInterface $translator): Response
    {
        if (!$this->isCsrfTokenValid('delete'.$categorie->getId(), $request->request->get('csrf'))) {
            $this->addFlash('danger', $translator->trans('flash.csrf_invalide'));
        } elseif (count($categorie->getEvenements()) > 0) {
            // On ne supprime pas une catégorie qui contient encore des événements
            $this->addFlash('danger', $translator->trans('flash.categorie.non_vide'));
        } else {
            $em->remove($categorie);
            $em->flush();
            $this->addFlash('success', $translator->trans('flash.categorie.supprimee'));
        }

        return $this->redirectToRoute('app_admin_categorie_index');
    }
}
