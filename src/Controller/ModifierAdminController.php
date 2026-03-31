<?php
namespace App\Controller;

use App\Entity\Authentificator;
use App\Form\ModifierAdminType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\String\Slugger\SluggerInterface;

class ModifierAdminController extends AbstractController
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/modifier/admin/{id}', name: 'app_modifier_admin')]
    #[IsGranted('ROLE_USER')]
    public function index(Request $request, int $id, SluggerInterface $slugger): Response
    {
        $userRepository = $this->entityManager->getRepository(Authentificator::class);
        $auth = $userRepository->find($id);

        // Vérifier si l'utilisateur existe
        if (!$auth) {
            throw $this->createNotFoundException('Utilisateur non trouvé avec l\'ID : ' . $id);
        }

        // Créer le formulaire de modification avec les données de l'utilisateur
        $form = $this->createForm(ModifierAdminType::class, $auth);
        $form->handleRequest($request);

        // Vérifier si le formulaire a été soumis et est valide
        if ($form->isSubmitted() && $form->isValid()) {
            // Gestion de l'upload de la photo de profil
            $photoFile = $form->get('photoprofil')->getData();
            if ($photoFile) {
                $originalFilename = pathinfo($photoFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid() . '.' . $photoFile->guessExtension();

                try {
                    $photoFile->move(
                        $this->getParameter('kernel.project_dir') . '/assets/Images',
                        $newFilename
                    );
                } catch (FileException $e) {
                    // Gérer l'exception si quelque chose se passe pendant le téléchargement du fichier
                }

                $auth->setPhotoprofil($newFilename);
            }

            $auth->setDateModification(new \DateTime());
            $this->entityManager->flush();

            return $this->redirectToRoute('app_liste_admin');
        }

        // Rediriger vers une page de confirmation ou une autre page
        return $this->render('modifier_admin/index.html.twig', [
            'registrationForm' => $form->createView(),
            'auth' => $auth
        ]);
    }
}
