<?php

namespace App\Form;

use App\Entity\Authentificator;
use App\Entity\User;
use PHPUnit\Framework\Constraint\IsTrue;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File as ConstraintsFile;

class UserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
        ->add('Statut', ChoiceType::class, [
            'choices' => [
                'Actif' => 'actif',
                'Inactif' => 'inactif',
            ],
        ])
        ->add('DateCreation', null, [
            'widget' => 'single_text',
        ])
        ->add('Mail')
        ->add('MotdePasse', PasswordType::class, [
            'attr' => [
                'placeholder' => 'Mot de passe du compte',
                'class' => 'form-control'
            ]
        ])
        ->add('Nom')
        ->add('Prenom')
        ->add('Genre', ChoiceType::class, [
            'choices' => [
                'Masculin' => 'masculin',
                'Féminin' => 'féminin',
            ],
        ])
        ->add('Identifiant')
        ->add('Telephone')
        ->add('DatedeNaissance', null, [
            'widget' => 'single_text',
        ])
        ->add('photoprofil', FileType::class, [
            'label' => 'Photo de profil (JPEG ou PNG)',
            'mapped' => false,
            'required' => false,
            'constraints' => [
                new ConstraintsFile([
                    'maxSize' => '1024k',
                    'mimeTypes' => [
                        'image/jpeg',
                        'image/png',
                    ],
                    'mimeTypesMessage' => 'Veuillez télécharger une image JPEG ou PNG valide.',
                ])
            ],
        ])
        ->add('typedecompte', ChoiceType::class, [
            'choices' => [
                'Client' => 'client',
                'Chauffeur' => 'chauffeur',
            ],
        ]);
        
       /* ->add('administrateur', EntityType::class, [
            'class' => Authentificator::class,
            'choice_label' => 'username'
        ])
        ;*/

    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
