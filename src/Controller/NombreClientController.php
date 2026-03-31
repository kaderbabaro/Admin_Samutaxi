<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class NombreClientController extends AbstractController
{

    private  EntityManagerInterface $entityManager;
    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }
    #[Route('/nombre/client', name: 'app_nombre_client')]
    #[IsGranted('ROLE_USER')]
        public function nombreClients(UserRepository $userRepository): Response
        {
         
        $nombreClients = $userRepository->countClients();
        $clients = $userRepository->findAllClients();

        return $this->render('nombre_client/index.html.twig', [
            'nombre_clients' => $nombreClients,
            'clients' => $clients,
        ]);
    }
}
