<?php

namespace App\Controller;

use App\Entity\Authentificator;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class DetailAdminController extends AbstractController
{

    private EntityManagerInterface $entityManager; // Injection de dépendance

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/details/compte/user/{id}', name: 'app_details_admin')]
    #[IsGranted('ROLE_USER')]
public function details(int $id): Response
{
    // Récupérer l'utilisateur depuis la base de données
    $userRepository = $this->entityManager->getRepository(Authentificator::class);
    $admin = $userRepository->find($id);

    // Vérifier si l'utilisateur existe
    if (!$admin) {
        throw $this->createNotFoundException('Utilisateur non trouvé avec l\'ID : ' . $id);
    }

    // Afficher les détails de l'utilisateur dans la vue
    return $this->render('detail_admin/index.html.twig', [
        'admin' => $admin,
    ]);
}
       
}
