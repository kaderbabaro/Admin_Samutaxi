<?php

namespace App\Form;

use App\Entity\Authentificator;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;

class ModifierAdminType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('username')
            ->add('mail')
            ->add('Nom')
            ->add('Prenom')
            ->add('NumeroTel')
            ->add('Statut', ChoiceType::class,[
            'choices' => [
                'Actif' => '1',
                'Inactif' => '2',
                'Bloqué' => '3'
                ]
            ])
            ->add('photoprofil', FileType::class, [
                'label' => 'Photo de profil (JPEG ou PNG)',
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new File([
                        'maxSize' => '1024k',
                        'mimeTypes' => [
                            'image/jpeg',
                            'image/png',
                        ],
                        'mimeTypesMessage' => 'Veuillez télécharger une image JPEG ou PNG valide.',
                    ])
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Authentificator::class,
        ]);
    }
}
