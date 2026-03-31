<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\Security;

class ProfiladminController extends AbstractController
{
    private $security;

    public function __construct(Security $security)
    {
        $this->security = $security;
    }

    #[Route('/profiladmin', name: 'app_profiladmin')]
    public function index(): Response
    {
        // Récupérer l'utilisateur connecté
        $user = $this->security->getUser();

        if (!$user) {
            throw $this->createNotFoundException('Utilisateur non connecté.');
        }

        return $this->render('profiladmin/index.html.twig', [
            'profil' => $user,
        ]);
    }
}
