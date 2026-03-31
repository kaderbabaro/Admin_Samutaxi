<?php

namespace App\Controller;
use App\Entity\TodoListe;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class HomePageController extends AbstractController
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/home/page', name: 'app_home_page')]
    #[IsGranted('ROLE_USER')]
    public function listeutilisateurs(): Response
    {
        
        $users = $this->entityManager->getRepository(User::class)->findAll(); // Utilisation du gestionnaire d'entités

        $commentaires = $this->entityManager->getRepository(TodoListe::class)->findAll();

        return $this->render('home_page/index.html.twig', [
            'users' => $users,
            
            'commentaire' => $commentaires,
        ]);
    }


    #[Route('/add-comment', name: 'add_comment', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function addComment(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $commentText = $data['comment'];
        $time = $data['time'];

        $comment = new TodoListe();
        $comment->setCommentaire($commentText);
        $comment->setTemps($time);

        $this->entityManager->persist($comment);
        $this->entityManager->flush();

        return new JsonResponse(['id' => $comment->getId(), 'comment' => $comment->getCommentaire(), 'temps' => $comment->getTemps()]);
    }

    #[Route('/delete-comment/{id}', name: 'delete_comment', methods: ['DELETE'])]
    #[IsGranted('ROLE_USER')]
    public function deleteComment(int $id): JsonResponse
    {
        $comment = $this->entityManager->getRepository(TodoListe::class)->find($id);

        if ($comment) {
            $this->entityManager->remove($comment);
            $this->entityManager->flush();

            return new JsonResponse(['status' => 'success']);
        }

        return new JsonResponse(['status' => 'error', 'message' => 'Comment not found'], 404);
    }

}
