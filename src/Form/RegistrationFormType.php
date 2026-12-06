<?php

namespace App\Form;

use App\Entity\Utilisateur;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

/**
 * Formulaire d'inscription (généré avec make:registration-form puis nettoyé).
 * Les rôles et la date d'inscription ne sont pas dans le formulaire.
 */
class RegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('prenom', TextType::class, [
                'label' => 'form.prenom',
            ])
            ->add('nom', TextType::class, [
                'label' => 'form.nom',
            ])
            ->add('email', EmailType::class, [
                'label' => 'form.email',
            ])
            // Mot de passe en clair : non associé à l'entité, il est hashé dans le controller
            ->add('plainPassword', PasswordType::class, [
                'label' => 'form.mot_de_passe',
                'mapped' => false,
                'attr' => ['autocomplete' => 'new-password'],
                'constraints' => [
                    new NotBlank(message: 'champ.obligatoire'),
                    new Length(
                        min: 6,
                        max: 4096,
                        minMessage: 'utilisateur.mot_de_passe.trop_court',
                    ),
                ],
            ])
            ->add('inscription', SubmitType::class, [
                'label' => 'form.inscription',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Utilisateur::class,
        ]);
    }
}
