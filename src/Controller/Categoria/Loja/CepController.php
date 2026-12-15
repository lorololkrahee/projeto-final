<?php

namespace App\Controller\Categoria\Loja;

use App\Service\Loja\CepLookupException;
use App\Service\Loja\CepLookupService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class CepController extends AbstractController
{
    #[Route('/api/cep', name: 'loja_cep_consultar', methods: ['GET'])]
    public function consultar(Request $request, CepLookupService $cepLookupService): JsonResponse
    {
        $cep = $request->query->get('cep');
        if (!is_string($cep) || !preg_match('/\A\d{5}-?\d{3}\z/', $cep)) {
            return $this->json(['message' => 'Informe um CEP válido com 8 dígitos.'], JsonResponse::HTTP_BAD_REQUEST);
        }

        try {
            $endereco = $cepLookupService->buscarEndereco(str_replace('-', '', $cep));
        } catch (CepLookupException) {
            return $this->json(
                ['message' => 'O serviço de consulta de CEP está indisponível. Tente novamente ou preencha manualmente.'],
                JsonResponse::HTTP_BAD_GATEWAY,
            );
        }

        if ($endereco === null) {
            return $this->json(['message' => 'CEP não encontrado.'], JsonResponse::HTTP_NOT_FOUND);
        }

        return $this->json($endereco);
    }
}
