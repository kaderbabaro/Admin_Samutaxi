<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PreloaderController extends AbstractController
{
    #[Route('/preloader', name: 'app_preloader')]
    public function index(): Response
    {
        return $this->render('preloader/index.html.twig', [
            'controller_name' => 'PreloaderController',
        ]);
    }
}
