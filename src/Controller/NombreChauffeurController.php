<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\ChauffeurRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

use function PHPSTORM_META\type;

class NombreChauffeurController extends AbstractController
{
    private  EntityManagerInterface $entityManager;
    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }
    #[Route('/nombre/chauffeur', name: 'app_nombre_chauffeur')]
    #[IsGranted('ROLE_USER')]

    public function nombreChauffeurs(UserRepository $userRepository) : Response
    {
        $nombreChauffeurs = $userRepository->countChauffeurs();
        $chauffeurs = $userRepository->findAllChauffeurs();

        return $this->render('nombre_chauffeur/index.html.twig', [
            'nombre_chauffeurs' => $nombreChauffeurs,
            'chauffeurs' => $chauffeurs,
        ]);
    }
}