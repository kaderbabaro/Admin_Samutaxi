<?php

namespace App\Controller;

use App\Entity\User;
use App\Entity\Vehicule;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class DetailVehiculController extends AbstractController
{
    private EntityManagerInterface $entityManager; // Injection de dépendance

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/details/vehicule/{id}', name: 'app_details_vehicule')]
    public function index(int $id): Response
    {
        // Récupérer l'utilisateur depuis la base de données
        $vehiculeRepository = $this->entityManager->getRepository(Vehicule::class);
        $vehicul = $vehiculeRepository->find($id);
        $users = new User;

        if ($users->getTypedecompte()=="Chauffeur") {
            $users = $this->entityManager->getRepository(User::class)->findAll();
        }

        // Vérifier si l'utilisateur existe
        if (!$vehicul) {
            throw $this->createNotFoundException('Utilisateur non trouvé avec l\'ID : ' . $id);
        }

        // Afficher les détails de l'utilisateur dans la vue
        return $this->render('detail_vehicul/index.html.twig', [
            'vehicules' => $vehicul,
            'chauffeur' => $users,
        ]);
    }
}
