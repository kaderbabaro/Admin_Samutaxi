<?php

namespace App\Controller;

use App\Entity\Tarif;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class AjouterTarifController extends AbstractController
{
    private EntityManagerInterface $entityManager; // Injection de dépendance

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/ajouter/tarif', name: 'app_ajouter_tarif')]
    #[IsGranted('ROLE_USER')]
    public function form(Request $request): Response
    {  
        if ($request->isMethod('POST')) {
            $tarifType = $request->request->get('tariftype');
            $distance = $request->request->get('distancetarif');
            $prix = $request->request->get('prixtarif');
            $description = $request->request->get('descriptiontarif');

            // Check if the record already exists
            $existingTarif = $this->entityManager->getRepository(Tarif::class)->findOneBy([
                'typeTarif' => $tarifType,
                'distance' => $distance,
                'prixPlage' => $prix,
                'description' => $description,
            ]);

            if ($existingTarif) {
                // Record exists, add a flash message
                $this->addFlash('error', 'Ce tarif existe déjà.');
            } else {
                // Create and save the new tarif
                $tarif = new Tarif();
                $tarif->setTypeTarif($tarifType)
                      ->setDistance($distance)
                      ->setPrixPlage($prix)
                      ->setDescription($description);
                
                $this->entityManager->persist($tarif);
                $this->entityManager->flush();

                // Add a success message
                $this->addFlash('success', 'Tarif ajouté avec succès.');

                // Redirect to avoid form resubmission
                return $this->redirectToRoute('app_ajouter_tarif');
            }
        }

        return $this->render('ajouter_tarif/index.html.twig');
    }
}
