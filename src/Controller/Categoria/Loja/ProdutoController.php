<?php

namespace App\Controller\Categoria\Loja;

use App\Entity\Produto;
use App\Repository\CategoriaRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProdutoController extends AbstractController
{
    #[Route('/produto/{id}', name: 'loja_produto', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Produto $produto, CategoriaRepository $categoriaRepository): Response
    {
        return $this->render('loja/produto/show.html.twig', [
            'produto' => $produto,
            'categorias' => $categoriaRepository->findBy([], ['nome' => 'ASC']),
            'categoriaAtual' => $produto->getCategoria(),
        ]);
    }
}