<?php

namespace App\Controller;

use App\Entity\Abonnement;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class DetailAbonnementController extends AbstractController
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/detail/abonnement/{id}', name: 'app_detail_abonnement')]
    #[IsGranted('ROLE_USER')]
    public function details(int $id): Response
{
    $abonnement = $this->entityManager->getRepository(Abonnement::class)->find($id);

    if (!$abonnement) {
        throw $this->createNotFoundException('Abonnement introuvable avec l\'ID : ' . $id);
    }

    return $this->render('detail_abonnement/index.html.twig', [
        'detailAbonnement' => $abonnement,
    ]);
    }
}
