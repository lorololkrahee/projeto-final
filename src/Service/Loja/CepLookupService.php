<?php

namespace App\Service\Loja;

use Symfony\Contracts\HttpClient\Exception\DecodingExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final class CepLookupService
{
    public function __construct(private readonly HttpClientInterface $httpClient)
    {
    }

    /**
     * @return array{cep: string, logradouro: string, complemento: string, bairro: string, localidade: string, uf: string}|null
     */
    public function buscarEndereco(string $cep): ?array
    {
        if (!preg_match('/\A\d{8}\z/', $cep)) {
            throw new \InvalidArgumentException('O CEP deve conter exatamente 8 dígitos.');
        }

        try {
            $response = $this->httpClient->request(
                'GET',
                sprintf('https://viacep.com.br/ws/%s/json/', $cep),
                ['timeout' => 5],
            );

            if ($response->getStatusCode() !== 200) {
                throw new CepLookupException('O ViaCEP retornou uma resposta inválida.');
            }

            $dados = $response->toArray(false);
        } catch (TransportExceptionInterface|DecodingExceptionInterface $exception) {
            throw new CepLookupException('Não foi possível consultar o ViaCEP.', previous: $exception);
        }

        if (($dados['erro'] ?? false) === true) {
            return null;
        }

        if (!is_string($dados['localidade'] ?? null) || !is_string($dados['uf'] ?? null)) {
            throw new CepLookupException('O ViaCEP retornou dados incompletos.');
        }

        $campoTexto = static fn (string $campo): string => is_string($dados[$campo] ?? null)
            ? $dados[$campo]
            : '';

        return [
            'cep' => $campoTexto('cep'),
            'logradouro' => $campoTexto('logradouro'),
            'complemento' => $campoTexto('complemento'),
            'bairro' => $campoTexto('bairro'),
            'localidade' => $dados['localidade'],
            'uf' => $dados['uf'],
        ];
    }
}
