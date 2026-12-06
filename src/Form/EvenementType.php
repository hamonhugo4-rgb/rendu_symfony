<?php

namespace App\Form;

use App\Entity\Categorie;
use App\Entity\Evenement;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;

/**
 * Formulaire d'ajout / modification d'un événement.
 * La date de création n'apparaît pas : elle est renseignée automatiquement.
 */
class EvenementType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre', TextType::class, [
                'label' => 'form.titre',
            ])
            ->add('description', TextareaType::class, [
                'label' => 'form.description',
            ])
            ->add('dateEvenement', DateTimeType::class, [
                'label' => 'form.date_evenement',
                'widget' => 'single_text',
            ])
            ->add('lieu', TextType::class, [
                'label' => 'form.lieu',
            ])
            ->add('nbPlaces', IntegerType::class, [
                'label' => 'form.nb_places',
                'attr' => ['min' => 1],
            ])
            ->add('prix', NumberType::class, [
                'label' => 'form.prix',
                'scale' => 2,
                'input' => 'string', // le prix est un decimal (chaîne) dans l'entité
            ])
            // Upload de l'affiche : champ non associé à l'entité (mapped false),
            // le nom du fichier est enregistré dans le controller
            ->add('affiche', FileType::class, [
                'label' => 'form.affiche',
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new File(
                        maxSize: '2M',
                        mimeTypes: [
                            'image/jpg',
                            'image/jpeg',
                            'image/png',
                            'image/webp',
                        ],
                        maxSizeMessage: 'evenement.affiche.trop_lourde',
                        mimeTypesMessage: 'evenement.affiche.type_invalide',
                    ),
                ],
            ])
            ->add('categorie', EntityType::class, [
                'label' => 'form.categorie',
                'class' => Categorie::class,
                'choice_label' => 'nom',
                'placeholder' => 'form.choisir_categorie',
            ])
            ->add('enregistrer', SubmitType::class, [
                'label' => 'form.enregistrer',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Evenement::class,
        ]);
    }
}
