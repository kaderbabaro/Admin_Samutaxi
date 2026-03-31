<?php

namespace App\Controller;

use App\Entity\Authentificator;
use App\Form\RegistrationFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class RegistrationController extends AbstractController
{
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/register', name: 'app_register')]
    public function register(Request $request, UserPasswordHasherInterface $userPasswordHasher, EntityManagerInterface $entityManager): Response
    {
        $authentification = new Authentificator();
        $form = $this->createForm(RegistrationFormType::class, $authentification);
        $authentification->setCreatedAt(new \DateTimeImmutable());
        $authentification->setDateModification(new \DateTime());
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
                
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
                    printf("Il y a une erreur, veuillez vérifier votre numéro de téléphone");
                }

                $authentification->setPhotoProfil($newFilename);
            }
            // encode the plain password
            $authentification->setPassword(
                $userPasswordHasher->hashPassword(
                    $authentification,
                    $form->get('plainPassword')->getData()
                )
            );

            $entityManager->persist($authentification);
            $entityManager->flush();

            // do anything else you need here, like send an email

            return $this->redirectToRoute('app_liste_admin');
        }

        return $this->render('registration/register.html.twig', [
            'auth' => $authentification,
            'registrationForm' => $form,
        ]);
    }

    #[Route('/deleteadmin/{id}', name: 'app_delete_admin')]
    #[IsGranted('ROLE_USER')]
    public function deleteadmin(int $id): Response
    {
        $deleteadmin = $this->entityManager->getRepository(Authentificator::class)->find($id);

        if (!$deleteadmin) {
            throw $this->createNotFoundException('Le compte n\'existe pas.');
        }

        // Supprimer l'entité Authentificator
        $this->entityManager->remove($deleteadmin);
        $this->entityManager->flush();
        return $this->redirectToRoute('app_liste_admin');
    }

    #[Route('/blockadmin/{id}', name: 'app_block_admin')]
    #[IsGranted('ROLE_USER')]
    public function blockadmin(int $id): Response
    {
        $user = $this->entityManager->getRepository(Authentificator::class)->find($id);

        if (!$user) {
            throw $this->createNotFoundException('Le compte n\'existe pas.');
        }

        // Bloquer l'utilisateur
        $user->setStatut(Authentificator::STATUS_BLOCKED);
        $this->entityManager->flush();

        return $this->redirectToRoute('app_liste_admin');
    }

    #[Route('/deactivateadmin/{id}', name: 'app_deactivate_admin')]
    #[IsGranted('ROLE_USER')]
    public function deactivateadmin(int $id): Response
    {
        $user = $this->entityManager->getRepository(Authentificator::class)->find($id);

        if (!$user) {
            throw $this->createNotFoundException('Le compte n\'existe pas.');
        }

        // Désactiver l'utilisateur
        $user->setStatut(Authentificator::STATUS_INACTIVE);
        $this->entityManager->flush();

        return $this->redirectToRoute('app_liste_admin');
    }

    #[Route('/liste/admin', name: 'app_liste_admin')]
    public function index(): Response
    {
        $userRepository = $this->entityManager->getRepository(Authentificator::class);
        $admin = $userRepository->findAll();

        return $this->render('retirer_admin/index.html.twig', [
            'admin' => $admin,
        ]);
    }
}
