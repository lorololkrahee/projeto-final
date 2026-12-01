<?php

namespace App\Controller\Categoria\Loja;

use App\Repository\ProdutoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class VitrineController extends AbstractController
{
    #[Route('/vitrine', name: 'loja_vitrine')]
    public function index(ProdutoRepository $produtoRepository): Response
    {
        return $this->render('loja/vitrine/index.html.twig', [
            'produtos' => $produtoRepository->findAll(),
        ]);
    }
}