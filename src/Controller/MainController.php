<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MainController extends AbstractController
{
    #[Route('/', name: 'app_main')]
    public function index(): Response
    {
        return $this->render('main/index.html.twig', [
            'controller_name' => 'MainController',
        ]);
    }

    #[Route('/tips', name: 'app_tips')]
    public function tips(): Response
    {
        return $this->render('tips/tips_index.html.twig', [
            'controller_name' => 'MaiController',
        ]);
    }

    #[Route('/quizzes', name: 'app_quizzes')]
    public function quizzes(): Response
    {
        return $this->render('quizzes/quizzes_index.html.twig', [
            'controller_name' => 'MainController',
        ]);
    }
}
