<?php

namespace App\Controller;

use App\Entity\Abonnement;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class AbonnementController extends AbstractController
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }
    #[Route('/abonnement', name: 'app_abonnements')]
    #[IsGranted('ROLE_USER')]
    public function list(): Response
    {
    $abonnements = $this->entityManager->getRepository(Abonnement::class)->findAll();

    return $this->render('abonnement/index.html.twig', [
        'abonnements' => $abonnements,
    ]);
    }
}
