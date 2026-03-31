<?php

namespace App\Controller;

use App\Entity\User;
use App\Entity\Vehicule;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class VehiculeController extends AbstractController
{

    private EntityManagerInterface $entityManager; // Injection de dépendance

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }
    #[IsGranted('ROLE_USER')]
    #[Route('/vehicules', name: 'app_vehicules')]
    public function index(): Response
    {

        $vehicule = $this->entityManager->getRepository(Vehicule::class)->findAll();
        $users = new User;

        if ($users->getTypedecompte() == "Chauffeur") {
            $users = $this->entityManager->getRepository(User::class)->findAll();
        }

        return $this->render('vehicules/index.html.twig', [
            'vehicul' => $vehicule,
            'chauffeur' => $users,
        ]);
    }
}
