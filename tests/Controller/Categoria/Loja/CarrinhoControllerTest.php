<?php

namespace App\Tests\Controller\Categoria\Loja;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\BrowserKit\Cookie;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;

final class CarrinhoControllerTest extends WebTestCase
{
    public function testRejeitaTelefoneForaDoFormatoAntesDeCriarPedido(): void
    {
        $client = static::createClient();
        $session = static::getContainer()->get('session.factory')->createSession();
        $session->set('checkout_ids', [1]);
        $session->set('carrinho', [1 => 1]);
        $requestStack = static::getContainer()->get(RequestStack::class);
        $request = new Request();
        $request->setSession($session);
        $requestStack->push($request);
        try {
            $token = static::getContainer()
                ->get(CsrfTokenManagerInterface::class)
                ->getToken('finalizar_pedido')
                ->getValue();
        } finally {
            $requestStack->pop();
        }
        $session->save();
        $client->getCookieJar()->set(new Cookie($session->getName(), $session->getId()));

        $client->request('POST', '/carrinho/checkout', [
            '_token' => $token,
            'cliente' => [
                'nome' => 'Cliente Teste',
                'email' => 'teste@example.com',
                'telefone' => '27999999999',
            ],
            'endereco' => [
                'logradouro' => 'Rua Teste',
                'numero' => '1',
                'bairro' => 'Centro',
                'cidade' => 'Vitória',
                'uf' => 'ES',
                'cep' => '29000-000',
            ],
            'forma_pagamento' => 'pix',
        ]);

        self::assertResponseRedirects();
        self::assertSame(302, $client->getResponse()->getStatusCode());
        self::assertStringContainsString('/carrinho/checkout', $client->getResponse()->headers->get('Location'));
    }
}
