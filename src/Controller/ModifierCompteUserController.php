<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\UserType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class ModifierCompteUserController extends AbstractController
{
    #[Route('/modifier/compte/user', name: 'app_modifier_compte_user')]
    #[IsGranted('ROLE_USER')]
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/modifier/compte/user/{id}', name: 'app_modifier_compte_user')]
    #[IsGranted('ROLE_USER')]
    public function modifier(Request $request, int $id): Response
    {
        // Récupérer l'utilisateur à modifier depuis la base de données
        $userRepository = $this->entityManager->getRepository(User::class);
        $user = $userRepository->find($id);

        // Vérifier si l'utilisateur existe
        if (!$user) {
            throw $this->createNotFoundException('Utilisateur non trouvé avec l\'ID : ' . $id);
        }

        // Créer le formulaire de modification avec les données de l'utilisateur
        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);

        // Vérifier si le formulaire a été soumis et est valide
        if ($form->isSubmitted() && $form->isValid()) {
            // Enregistrer les modifications dans la base de données
            $this->entityManager->flush();

            // Rediriger vers une page de confirmation ou une autre page
            return $this->redirectToRoute('app_liste_compte_user');
        }

        // Afficher le formulaire de modification dans la vue
        return $this->render('modifier_compte_user/index.html.twig', [
            'user' => $user,
            'form' => $form->createView(),
        ]);
    }
}
