<?php

namespace App\Controller\Categoria\Loja;

use App\Repository\ProdutoRepository;
use App\Entity\Produto;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CarrinhoController extends AbstractController
{
    #[Route('/carrinho', name: 'loja_carrinho', methods: ['GET'])]
    public function index(
        Request $request,
        ProdutoRepository $produtoRepository
    ): Response {
        $carrinho = $request->getSession()->get('carrinho', []);

        $produtos = [];

        foreach ($carrinho as $id => $quantidade) {
            $produto = $produtoRepository->find($id);

            if ($produto) {
                $produtos[] = [
                    'produto' => $produto,
                    'quantidade' => $quantidade,
                ];
            }
        }

        return $this->render('loja/carrinho/index.html.twig', [
            'produtos' => $produtos,
        ]);
    }

    #[Route('/carrinho/adicionar/{id}', name: 'loja_carrinho_adicionar', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function adicionar(Produto $produto, Request $request): Response
    {
        if (!$this->isCsrfTokenValid('carrinho' . $produto->getId(), $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException('Token inválido.');
        }

        $quantidade = max(1, $request->request->getInt('quantidade', 1));

        $session = $request->getSession();
        $carrinho = $session->get('carrinho', []);
        $noCarrinho = $carrinho[$produto->getId()] ?? 0;

        if ($noCarrinho + $quantidade > $produto->getQuantidade()) {
            $this->addFlash('error', 'Estoque insuficiente. Você já tem ' . $noCarrinho . ' no carrinho.');

            return $this->redirectToRoute('loja_produto', ['id' => $produto->getId()]);
        }

        $carrinho[$produto->getId()] = $noCarrinho + $quantidade;
        $session->set('carrinho', $carrinho);

        $this->addFlash('success', '"' . $produto->getNome() . '" adicionado ao carrinho!');

        return $this->redirectToRoute('loja_produto', ['id' => $produto->getId()]);
    }

    #[Route('/carrinho/remover/{id}', name: 'loja_carrinho_remover', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function remover(Produto $produto, Request $request): Response
    {
        if (!$this->isCsrfTokenValid('remover_carrinho' . $produto->getId(), $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException('Token inválido.');
        }

        $session = $request->getSession();
        $carrinho = $session->get('carrinho', []);

        if ($carrinho[$produto->getId()] > 1) {
            $carrinho[$produto->getId()]--;
        } else {
            unset($carrinho[$produto->getId()]);
        }

        $session->set('carrinho', $carrinho);

        $this->addFlash('success', '"' . $produto->getNome() . '" removido do carrinho.');

        return $this->redirectToRoute('loja_carrinho');
    }
    
    #[Route('/carrinho/remover-tudo/{id}', name: 'loja_carrinho_remover_tudo', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function removerTudo(Produto $produto, Request $request): Response
    {
    if (!$this->isCsrfTokenValid(
        'remover_tudo_carrinho' . $produto->getId(),
        $request->request->getString('_token')
    )) {
        throw $this->createAccessDeniedException('Token inválido.');
    }

    $session = $request->getSession();
    $carrinho = $session->get('carrinho', []);

    unset($carrinho[$produto->getId()]);

    $session->set('carrinho', $carrinho);

    $this->addFlash(
        'success',
        '"' . $produto->getNome() . '" foi removido completamente do carrinho.'
    );

    return $this->redirectToRoute('loja_carrinho');
}

}
