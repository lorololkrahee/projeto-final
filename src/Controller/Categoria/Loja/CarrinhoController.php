<?php

namespace App\Controller\Categoria\Loja;

use App\Entity\Cliente;
use App\Entity\Endereco;
use App\Entity\ItemPedido;
use App\Entity\Pedido;
use App\Entity\Produto;
use App\Repository\ProdutoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CarrinhoController extends AbstractController
{
    #[Route('/carrinho', name: 'loja_carrinho', methods: ['GET'])]
    public function index(Request $request, ProdutoRepository $produtoRepository): Response
    {
        $session = $request->getSession();
        $carrinho = $session->get('carrinho', []);
        $produtos = [];

        foreach ($carrinho as $produtoId => $quantidade) {
            $produto = $produtoRepository->find($produtoId);

            if (!$produto || $produto->getQuantidade() <= 0) {
                unset($carrinho[$produtoId]);
                continue;
            }

            $qtdAjustada = min((int) $quantidade, (int) $produto->getQuantidade());
            $carrinho[$produtoId] = $qtdAjustada;

            $produtos[] = [
                'produto' => $produto,
                'quantidade' => $qtdAjustada,
            ];
        }

        $session->set('carrinho', $carrinho);

        return $this->render('loja/carrinho/index.html.twig', [
            'produtos' => $produtos,
        ]);
    }

    #[Route('/carrinho/adicionar/{id}', name: 'loja_carrinho_adicionar', methods: ['POST'])]
    public function adicionar(Produto $produto, Request $request, ProdutoRepository $produtoRepository): Response
    {
        $token = (string) $request->request->get('_token');
        if (!$this->isCsrfTokenValid('adicionar_carrinho' . $produto->getId(), $token)) {
            throw $this->createAccessDeniedException('Token CSRF inválido.');
        }

        $produtoAtual = $produtoRepository->find($produto->getId()) ?? $produto;
        $quantidadeSolicitada = max(1, (int) $request->request->get('quantidade', 1));

        $session = $request->getSession();
        $carrinho = $session->get('carrinho', []);
        $id = $produtoAtual->getId();
        $qtdAtual = (int) ($carrinho[$id] ?? 0);
        $estoqueMaximo = (int) $produtoAtual->getQuantidade();

        if ($estoqueMaximo <= 0) {
            $this->addFlash('warning', sprintf('O produto "%s" está sem estoque.', $produtoAtual->getNome()));
            return $this->redirectToRoute('loja_carrinho');
        }

        if ($qtdAtual >= $estoqueMaximo) {
            $this->addFlash('warning', sprintf('Estoque máximo (%d) atingido para "%s".', $estoqueMaximo, $produtoAtual->getNome()));
            return $this->redirectToRoute('loja_carrinho');
        }

        $carrinho[$id] = min($qtdAtual + $quantidadeSolicitada, $estoqueMaximo);
        $session->set('carrinho', $carrinho);

        return $this->redirectToRoute('loja_carrinho');
    }

    #[Route('/carrinho/remover/{id}', name: 'loja_carrinho_remover', methods: ['POST'])]
    public function remover(Produto $produto, Request $request): Response
    {
        if (!$this->isCsrfTokenValid('remover_carrinho' . $produto->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Token CSRF inválido.');
        }

        $session = $request->getSession();
        $carrinho = $session->get('carrinho', []);
        $id = $produto->getId();

        if (isset($carrinho[$id])) {
            if ($carrinho[$id] > 1) {
                $carrinho[$id]--;
            } else {
                unset($carrinho[$id]);
            }
            $session->set('carrinho', $carrinho);
        }

        return $this->redirectToRoute('loja_carrinho');
    }

    #[Route('/carrinho/excluir/{id}', name: 'loja_carrinho_excluir', methods: ['POST'])]
    public function excluir(Produto $produto, Request $request): Response
    {
        if (!$this->isCsrfTokenValid('excluir_carrinho' . $produto->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Token CSRF inválido.');
        }

        $session = $request->getSession();
        $carrinho = $session->get('carrinho', []);
        unset($carrinho[$produto->getId()]);
        $session->set('carrinho', $carrinho);

        return $this->redirectToRoute('loja_carrinho');
    }

    #[Route('/carrinho/checkout', name: 'loja_checkout', methods: ['GET'])]
    public function checkout(Request $request, ProdutoRepository $produtoRepository): Response
    {
        $session = $request->getSession();
        $idsSelecionados = array_map('intval', $request->query->all('itens_selecionados'));
        $carrinho = $session->get('carrinho', []);

        if (empty($idsSelecionados)) {
            $this->addFlash('warning', 'Selecione ao menos um item para seguir para o checkout.');
            return $this->redirectToRoute('loja_carrinho');
        }

        $itensPedido = [];
        $totalCentavos = 0;

        foreach ($idsSelecionados as $id) {
            if (!isset($carrinho[$id])) {
                continue;
            }

            $produto = $produtoRepository->find($id);
            if (!$produto || $produto->getQuantidade() <= 0) {
                continue;
            }

            $quantidade = min((int) $carrinho[$id], (int) $produto->getQuantidade());
            $subtotal = $produto->getValor() * $quantidade;

            $itensPedido[] = [
                'produto' => $produto,
                'quantidade' => $quantidade,
                'subtotal' => $subtotal,
            ];
            $totalCentavos += $subtotal;
        }

        if (empty($itensPedido)) {
            $this->addFlash('warning', 'Nenhum item válido selecionado para compra.');
            return $this->redirectToRoute('loja_carrinho');
        }

        $session->set('checkout_ids', array_column(array_map(fn($i) => ['id' => $i['produto']->getId()], $itensPedido), 'id'));

        return $this->render('loja/carrinho/checkout.html.twig', [
            'itens' => $itensPedido,
            'totalCentavos' => $totalCentavos,
        ]);
    }

    #[Route('/carrinho/checkout', name: 'loja_carrinho_finalizar', methods: ['POST'])]
    public function finalizar(
        Request $request,
        ProdutoRepository $produtoRepository,
        EntityManagerInterface $entityManager
    ): Response {
        $token = (string) $request->request->get('_token');
        if (!$this->isCsrfTokenValid('finalizar_pedido', $token)) {
            throw $this->createAccessDeniedException('Token CSRF inválido.');
        }

        $session = $request->getSession();
        $checkoutIds = array_map('intval', $session->get('checkout_ids', []));
        $carrinho = $session->get('carrinho', []);

        if (empty($checkoutIds)) {
            $this->addFlash('warning', 'Nenhum item selecionado para finalizar o pedido.');
            return $this->redirectToRoute('loja_carrinho');
        }

        $dadosCliente = $request->request->all('cliente');
        $dadosEndereco = $request->request->all('endereco');
        $formaPagamento = trim((string) $request->request->get('forma_pagamento', 'pix'));

        $nome = trim((string) ($dadosCliente['nome'] ?? ''));
        $email = trim((string) ($dadosCliente['email'] ?? ''));
        $telefone = trim((string) ($dadosCliente['telefone'] ?? ''));

        $logradouro = trim((string) ($dadosEndereco['logradouro'] ?? ''));
        $numero = trim((string) ($dadosEndereco['numero'] ?? ''));
        $complemento = trim((string) ($dadosEndereco['complemento'] ?? ''));
        $bairro = trim((string) ($dadosEndereco['bairro'] ?? ''));
        $cidade = trim((string) ($dadosEndereco['cidade'] ?? ''));
        $uf = strtoupper(trim((string) ($dadosEndereco['uf'] ?? '')));
        $cep = trim((string) ($dadosEndereco['cep'] ?? ''));

        if (
            $nome === '' || $email === '' || $telefone === '' ||
            $logradouro === '' || $numero === '' || $bairro === '' ||
            $cidade === '' || $uf === '' || $cep === ''
        ) {
            $this->addFlash('danger', 'Preencha todos os campos obrigatórios de cliente e endereço.');
            return $this->redirectToRoute('loja_checkout', ['itens_selecionados' => $checkoutIds]);
        }

        if (preg_match('/\A\(\d{2}\)\s\d{4,5}-\d{4}\z/', $telefone) !== 1) {
            $this->addFlash('danger', 'Informe um telefone válido com DDD no formato (00) 00000-0000.');
            return $this->redirectToRoute('loja_checkout', ['itens_selecionados' => $checkoutIds]);
        }

        if (!in_array($formaPagamento, ['pix', 'cartao', 'boleto'], true)) {
            $this->addFlash('danger', 'Selecione uma forma de pagamento válida (PIX, Cartão ou Boleto).');
            return $this->redirectToRoute('loja_checkout', ['itens_selecionados' => $checkoutIds]);
        }

        $entityManager->beginTransaction();

        try {
            $cliente = (new Cliente())
                ->setNome($nome)
                ->setEmail($email)
                ->setTelefone($telefone);

            $endereco = (new Endereco())
                ->setLogradouro($logradouro)
                ->setNumero($numero)
                ->setComplemento($complemento !== '' ? $complemento : null)
                ->setBairro($bairro)
                ->setCidade($cidade)
                ->setUf($uf)
                ->setCep($cep);

            $cliente->addEndereco($endereco);

            $pedido = (new Pedido())
                ->setCliente($cliente)
                ->setEnderecoEntrega($endereco)
                ->setFormaPagamento($formaPagamento)
                ->setStatus('confirmado');

            $itensProcessados = 0;

            foreach ($checkoutIds as $produtoId) {
                if (!isset($carrinho[$produtoId])) {
                    continue;
                }

                $produto = $produtoRepository->find($produtoId);
                if (!$produto) {
                    continue;
                }

                $qtdSolicitada = (int) $carrinho[$produtoId];
                $estoqueAtual = (int) $produto->getQuantidade();
                $qtdFinal = min($qtdSolicitada, $estoqueAtual);

                if ($qtdFinal <= 0) {
                    continue;
                }

                $produto->setQuantidade($estoqueAtual - $qtdFinal);

                $itemPedido = (new ItemPedido())
                    ->setProduto($produto)
                    ->setProdutoNome((string) $produto->getNome())
                    ->setQuantidade($qtdFinal)
                    ->setPrecoUnitarioCentavos((int) $produto->getValor());

                $pedido->addItem($itemPedido);

                unset($carrinho[$produtoId]);
                $itensProcessados++;
            }

            if ($itensProcessados === 0) {
                $entityManager->rollback();
                $this->addFlash('warning', 'Os itens selecionados não têm estoque disponível no momento.');
                return $this->redirectToRoute('loja_carrinho');
            }

            $pedido->recalcularTotal();

            $entityManager->persist($cliente);
            $entityManager->persist($pedido);
            $entityManager->flush();
            $entityManager->commit();

            $session->set('carrinho', $carrinho);
            $session->remove('checkout_ids');

            return $this->redirectToRoute('loja_pedido_confirmacao', ['id' => $pedido->getId()]);
        } catch (\Throwable $e) {
            $entityManager->rollback();
            $this->addFlash('danger', 'Não foi possível concluir o pedido agora.');
            return $this->redirectToRoute('loja_carrinho');
        }
    }

    #[Route('/pedido/{id}/confirmacao', name: 'loja_pedido_confirmacao', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function confirmacao(Pedido $pedido): Response
    {
        return $this->render('loja/carrinho/confirmacao.html.twig', [
            'pedido' => $pedido,
        ]);
    }
}
