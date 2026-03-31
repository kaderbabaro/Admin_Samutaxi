<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Tarif;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class ListeTarifController extends AbstractController
{

    private EntityManagerInterface $entityManager; // Injection de dépendance

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/liste/tarif', name: 'app_liste_tarif')]
    #[IsGranted('ROLE_USER')]
    public function index(): Response
    {
        
        $tarifs = $this->entityManager->getRepository(Tarif::class)->findAll(); // Utilisation du gestionnaire d'entités

        return $this->render('liste_tarif/index.html.twig', [
            'tarifs' => $tarifs,
        ]);
    }
}
