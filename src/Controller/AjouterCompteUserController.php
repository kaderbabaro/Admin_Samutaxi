<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\UserType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class AjouterCompteUserController extends AbstractController
{
    private EntityManagerInterface $entityManager; // Injection de dépendance

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }
    
    #[Route('/ajouter/compte/user', name: 'app_ajouter_compte_user')]
    #[IsGranted('ROLE_USER')]
    public function index(Request $request): Response
    {
        $user = new User();
        $user->setDateCreation(new \DateTime());
        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Gestion de l'upload de la photo de profil
            $photoFile = $form->get('photoprofil')->getData();
            if ($photoFile) {
                $originalFilename = pathinfo($photoFile->getClientOriginalName(), PATHINFO_FILENAME);
                $newFilename = uniqid() . '.' . $photoFile->guessExtension();

                try {
                    $photoFile->move(
                        $this->getParameter('kernel.project_dir') . '/assets/Images',
                        $newFilename
                    );
                } catch (FileException $e) {
                    // Gérer l'exception si quelque chose se passe pendant le téléchargement du fichier
                }

                $user->setPhotoProfil($newFilename);
            }

            // Enregistrer l'entité utilisateur
            $this->entityManager->persist($user);
            $this->entityManager->flush();

            return $this->redirectToRoute('app_liste_compte_user');
        }

        return $this->render('ajouter_compte_user/index.html.twig', [
            'user' => $user,
            'form' => $form->createView(),
        ]);
    }
}
