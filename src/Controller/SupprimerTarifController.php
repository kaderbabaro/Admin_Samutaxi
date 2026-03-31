<?php

namespace App\Controller;

use App\Entity\Tarif;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class SupprimerTarifController extends AbstractController
{
    
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/modifier/tarif/{id}', name: 'app_modifier_tarif')]
    #[IsGranted('ROLE_USER')]
    public function modifier(int $id, Request $request): Response
    {
        // Récupérer le tarif à modifier
    $tarif = $this->entityManager->getRepository(Tarif::class)->find($id);

     if (!$tarif) {
            throw $this->createNotFoundException('Le tarif avec l\'ID ' . $id . ' n\'existe pas.');
        }

        // Vérifier si le formulaire a été soumis
    if ($request->isMethod('POST')) {
            // Récupérer les données du formulaire
            $typeTarif = $request->request->get('tariftype');
            $distance = $request->request->get('distancetarif');
            $prixPlage = $request->request->get('prixtarif');
            $description = $request->request->get('descriptiontarif');

            // Mettre à jour les propriétés du tarif
            $tarif->setTypeTarif($typeTarif);
            $tarif->setDistance($distance);
            $tarif->setPrixPlage($prixPlage);
            $tarif->setDescription($description);

            // Enregistrer les modifications
            $this->entityManager->flush();

            // Rediriger vers la liste des tarifs après la modification
            return $this->redirectToRoute('app_liste_tarif');
        }
            return $this->render('modifier_tarif/index.html.twig', [
                'tarifs' => $tarif,
            ]);
        }
    
}