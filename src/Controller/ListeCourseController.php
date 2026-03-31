<?php

namespace App\Controller;

use App\Entity\Course;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class ListeCourseController extends AbstractController
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/liste/course', name: 'app_liste_course')]
    #[IsGranted('ROLE_USER')]
    public function index(): Response
    {
        $courses = $this->entityManager->getRepository(Course::class)->findAll();

        return $this->render('liste_course/index.html.twig', [
            'courses' => $courses,
        ]);
    }

    #[Route('/details/course/{id}', name: 'app_details_course')]
    #[IsGranted('ROLE_USER')]
    public function details(int $id): Response
    {
        $course = $this->entityManager->getRepository(Course::class)->find($id);

        if (!$course) {
            throw $this->createNotFoundException('Course introuvable avec l\'ID : ' . $id);
        }

        return $this->render('details_courses/index.html.twig', [
            'detailCourse' => $course,
        ]);
    }
}
