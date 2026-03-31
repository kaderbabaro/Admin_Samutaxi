<?php

namespace App\Controller;

use App\Entity\Tarif;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class DetailsTarifController extends AbstractController
{
    private EntityManagerInterface $entityManager; // Injection de dépendance

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }


    #[Route('/details/tarif/{id}', name: 'app_details_tarif')]
    #[IsGranted('ROLE_USER')]
    public function index(int $id): Response
    {
        // Récupérer l'utilisateur depuis la base de données
        $tarifRepository = $this->entityManager->getRepository(Tarif::class);
        $tarif = $tarifRepository->find($id);

        // Vérifier si l'utilisateur existe
        if (!$tarif) {
            throw $this->createNotFoundException('Utilisateur non trouvé avec l\'ID : ' . $id);
        }

        // Afficher les détails de l'utilisateur dans la vue
        return $this->render('details_tarif/index.html.twig', [
            'tarif' => $tarif,
        ]);
    }
}
