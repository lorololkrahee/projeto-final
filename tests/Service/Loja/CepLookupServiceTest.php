<?php

namespace App\Tests\Service\Loja;

use App\Service\Loja\CepLookupException;
use App\Service\Loja\CepLookupService;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

final class CepLookupServiceTest extends TestCase
{
    public function testBuscaEMapeiaEndereco(): void
    {
        $request = [];
        $httpClient = new MockHttpClient(
            static function (string $method, string $url, array $options) use (&$request): MockResponse {
                $request = [$method, $url, $options];

                return new MockResponse(json_encode([
                    'cep' => '29000-000',
                    'logradouro' => 'Rua Exemplo',
                    'complemento' => '',
                    'bairro' => 'Centro',
                    'localidade' => 'Vitória',
                    'uf' => 'ES',
                ], JSON_THROW_ON_ERROR));
            },
        );

        $endereco = (new CepLookupService($httpClient))->buscarEndereco('29000000');

        self::assertSame([
            'cep' => '29000-000',
            'logradouro' => 'Rua Exemplo',
            'complemento' => '',
            'bairro' => 'Centro',
            'localidade' => 'Vitória',
            'uf' => 'ES',
        ], $endereco);
        self::assertSame('GET', $request[0]);
        self::assertSame('https://viacep.com.br/ws/29000000/json/', $request[1]);
        self::assertSame(5.0, $request[2]['timeout']);
    }

    public function testRejeitaCepComFormatoInvalidoSemConsultarProvedor(): void
    {
        $httpClient = new MockHttpClient();
        $service = new CepLookupService($httpClient);

        try {
            $service->buscarEndereco('29000-000');
            self::fail('Era esperado que o serviço rejeitasse CEP formatado.');
        } catch (\InvalidArgumentException) {
            self::assertSame(0, $httpClient->getRequestsCount());
        }
    }

    public function testRetornaNuloQuandoCepNaoExiste(): void
    {
        $httpClient = new MockHttpClient(new MockResponse('{"erro": true}'));

        self::assertNull((new CepLookupService($httpClient))->buscarEndereco('00000000'));
    }

    public function testSinalizaFalhaDoProvedor(): void
    {
        $httpClient = new MockHttpClient(new MockResponse('', ['http_code' => 503]));

        $this->expectException(CepLookupException::class);
        (new CepLookupService($httpClient))->buscarEndereco('29000000');
    }
}
