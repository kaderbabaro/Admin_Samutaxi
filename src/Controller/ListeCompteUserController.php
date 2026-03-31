<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class ListeCompteUserController extends AbstractController
{

    private EntityManagerInterface $entityManager; // Injection de dépendance

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }
    #[Route('/liste/compte/user', name: 'app_liste_compte_user')]
    #[IsGranted('ROLE_USER')]
    public function index(): Response
    {
        $users = $this->entityManager->getRepository(User::class)->findAll(); // Utilisation du gestionnaire d'entités
    
        return $this->render('liste_compte_user/index.html.twig', [
            'users' => $users,
        ]);
    }
}
