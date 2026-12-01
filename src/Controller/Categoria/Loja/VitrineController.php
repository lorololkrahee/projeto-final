<?php

namespace App\Controller\Categoria\Loja;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class VitrineController extends AbstractController
{
    #[Route('/vitrine', name: 'loja_vitrine', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('loja/vitrine/index.html.twig');
    }
}