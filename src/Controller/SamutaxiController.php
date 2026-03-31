<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class SamutaxiController extends AbstractController
{
    #[Route('/samutaxi', name: 'app_samutaxi')]
    #[IsGranted('ROLE_USER')]
    public function index(): Response
    {
        return $this->render('samutaxi/index.html.twig', [
            'controller_name' => 'SamutaxiController',
        ]);
    }
}
