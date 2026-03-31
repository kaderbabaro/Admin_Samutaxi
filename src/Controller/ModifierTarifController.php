<?php

namespace App\Controller;

use App\Entity\Tarif;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class ModifierTarifController extends AbstractController
{

    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/supprimer/tarif/{id}', name: 'app_supprimer_tarif')]
    #[IsGranted('ROLE_USER')]
    public function supprimer(int $id): Response
    {
        // Rechercher l'entité Tarif par son ID
        $tarif = $this->entityManager->getRepository(Tarif::class)->find($id);

        if (!$tarif) {
            throw $this->createNotFoundException('Le tarif n\'existe pas.');
        }

        // Supprimer l'entité Tarif
        $this->entityManager->remove($tarif);
        $this->entityManager->flush();

        // Redirection vers une autre page après la suppression
        return $this->redirectToRoute('app_liste_tarif');
    }
}
