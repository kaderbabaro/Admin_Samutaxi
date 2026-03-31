<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class SupprimerCompteUserController extends AbstractController
{
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/supprimer/compte/user/{id}', name: 'app_supprimer_compte_user')]
    #[IsGranted('ROLE_USER')]
    public function index(int $id): Response
    {       
            $deleteuser = $this->entityManager->getRepository(User::class)->find($id);
    
            if (!$deleteuser) {
                throw $this->createNotFoundException('Le compte n\'existe pas.');
            }
    
            // Supprimer l'entité Tarif
            $this->entityManager->remove($deleteuser);
            $this->entityManager->flush();
            return $this->redirectToRoute('app_liste_compte_user');

            return $this->render('liste_compte_user/index.html.twig');
    }
   
}
