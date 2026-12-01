<?php

namespace App\Controller\Categoria\Loja;

use App\Repository\CategoriaRepository;
use App\Repository\ProdutoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class VitrineController extends AbstractController
{
    #[Route('/vitrine', name: 'loja_vitrine', methods: ['GET'])]
    public function index(
        Request $request,
        ProdutoRepository $produtoRepository,
        CategoriaRepository $categoriaRepository,
    ): Response {
        $categorias = $categoriaRepository->findBy([], ['nome' => 'ASC']);

        $categoriaAtual = null;
        $categoriaId = $request->query->getInt('categoria');

        if ($categoriaId > 0) {
            $categoriaAtual = $categoriaRepository->find($categoriaId);

            if ($categoriaAtual === null) {
                throw $this->createNotFoundException('Categoria não encontrada.');
            }
        }

        $criterio = $categoriaAtual ? ['categoria' => $categoriaAtual] : [];

        return $this->render('loja/vitrine/index.html.twig', [
            'categorias' => $categorias,
            'categoriaAtual' => $categoriaAtual,
            'produtos' => $produtoRepository->findBy($criterio, ['nome' => 'ASC']),
        ]);
    }
}