<?php

namespace App\Controller;

use App\Form\ProfilType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Page "Mon compte" : modification du profil de l'internaute connecté.
 */
#[IsGranted('ROLE_USER')]
class CompteController extends AbstractController
{
    #[Route('/mon-compte', name: 'app_compte')]
    public function index(Request $request, EntityManagerInterface $em, TranslatorInterface $translator): Response
    {
        // On donne au formulaire l'utilisateur connecté => mise à jour (et non ajout)
        $utilisateur = $this->getUser();
        $form = $this->createForm(ProfilType::class, $utilisateur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($utilisateur);
            $em->flush();

            $this->addFlash('success', $translator->trans('flash.compte.modifie'));

            return $this->redirectToRoute('app_compte');
        } elseif ($form->isSubmitted()) {
            // On recharge l'utilisateur depuis la base pour ne pas garder les données invalides
            $em->refresh($utilisateur);
            $this->addFlash('danger', $translator->trans('flash.formulaire_invalide'));
        }

        return $this->render('compte/index.html.twig', [
            'form' => $form,
        ]);
    }
}
