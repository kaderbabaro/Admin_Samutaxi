<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class DetailCompteUserController extends AbstractController
{
    #[Route('/detail/compte/user/{id}', name: 'app_detail_compte_user')]
    #[IsGranted('ROLE_USER')]
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/details/compte/user/{id}', name: 'app_details_compte_user')]
    #[IsGranted('ROLE_USER')]
    public function details(int $id): Response
    {
        // Récupérer l'utilisateur depuis la base de données
        $userRepository = $this->entityManager->getRepository(User::class);
        $user = $userRepository->find($id);

        // Afficher les détails de l'utilisateur dans la vue
        return $this->render('detail_compte_user/index.html.twig', [
            'user' => $user,
        ]);
    }
}
