<?php

namespace App\Controller\Pedido;

use App\Repository\PedidoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ListarController extends AbstractController
{
    #[Route('/app/pedidos', name: 'listar_pedidos', methods: ['GET'])]
    public function __invoke(PedidoRepository $pedidoRepository): Response
    {
        $pedidos = $pedidoRepository->findBy([], ['id' => 'DESC']);

        return $this->render('app/pedido/listar.html.twig', [
            'pedidos' => $pedidos,
        ]);
    }
}
