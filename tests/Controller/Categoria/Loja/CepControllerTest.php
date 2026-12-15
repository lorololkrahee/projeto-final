<?php

namespace App\Tests\Controller\Categoria\Loja;

use App\Service\Loja\CepLookupService;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

final class CepControllerTest extends WebTestCase
{
    public function testConsultaCepEDevolveEnderecoEmJson(): void
    {
        $httpClient = new MockHttpClient(new MockResponse(json_encode([
            'cep' => '29000-000',
            'logradouro' => 'Rua Exemplo',
            'complemento' => '',
            'bairro' => 'Centro',
            'localidade' => 'Vitória',
            'uf' => 'ES',
        ], JSON_THROW_ON_ERROR)));

        $client = static::createClient();
        static::getContainer()->set(CepLookupService::class, new CepLookupService($httpClient));
        $client->request('GET', '/api/cep?cep=29000-000');

        self::assertResponseIsSuccessful();
        self::assertJsonStringEqualsJsonString(json_encode([
            'cep' => '29000-000',
            'logradouro' => 'Rua Exemplo',
            'complemento' => '',
            'bairro' => 'Centro',
            'localidade' => 'Vitória',
            'uf' => 'ES',
        ], JSON_THROW_ON_ERROR), $client->getResponse()->getContent());
        self::assertSame(1, $httpClient->getRequestsCount());
    }

    public function testRejeitaCepInvalidoSemConsultarProvedor(): void
    {
        $httpClient = new MockHttpClient();

        $client = static::createClient();
        static::getContainer()->set(CepLookupService::class, new CepLookupService($httpClient));
        $client->request('GET', '/api/cep?cep=123');

        self::assertResponseStatusCodeSame(400);
        self::assertSame(0, $httpClient->getRequestsCount());
    }
}
