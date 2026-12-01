<?php

namespace App\Service;

use App\Entity\Produto;
use App\Repository\CategoriaRepository;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;

class ProdutoFormulario
{
    private const IMAGENS_PERMITIDAS = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    private const TAMANHO_MAXIMO_IMAGEM = 2 * 1024 * 1024; // 2 MB

    public function __construct(
        private CategoriaRepository $categoriaRepository,
        #[Autowire('%kernel.project_dir%/public/uploads/produtos')]
        private string $imagensDir,
    ) {
    }

    public function preencher(Produto $produto, Request $request, bool $comQuantidade): array
    {
        $nome = trim($request->request->getString('nome'));
        $descricao = trim($request->request->getString('descricao'));
        $categoriaId = trim($request->request->getString('categoria'));
        $valor = str_replace(',', '.', trim($request->request->getString('valor')));
        $quantidade = trim($request->request->getString('quantidade'));

        $erros = [];

        if ($nome === '' || mb_strlen($nome) > 100) {
            $erros[] = 'Informe o nome com até 100 caracteres.';
        }

        $categoria = ctype_digit($categoriaId) ? $this->categoriaRepository->find((int) $categoriaId) : null;
        if ($categoria === null) {
            $erros[] = 'Selecione uma categoria válida.';
        }

        // limite: 2147483647 centavos (INTEGER)
        if (!is_numeric($valor) || (float) $valor < 0 || (float) $valor > 21474836.47) {
            $erros[] = 'Informe um valor entre 0 e 21474836,47.';
        }

        $quantidadeInt = null;
        if ($comQuantidade) {
            if (ctype_digit($quantidade) && (int) $quantidade <= 2147483647) {
                $quantidadeInt = (int) $quantidade;
            } else {
                $erros[] = 'Informe a quantidade como um número inteiro maior ou igual a zero.';
            }
        }

        /** @var UploadedFile|null $imagem */
        $imagem = $request->files->get('imagem');
        $extensaoImagem = null;

        if ($imagem !== null) {
            if (!$imagem->isValid()) {
                $erros[] = 'Falha no envio da imagem. Tente novamente.';
            } elseif ($imagem->getSize() > self::TAMANHO_MAXIMO_IMAGEM) {
                $erros[] = 'A imagem deve ter no máximo 2 MB.';
            } else {
                $extensaoImagem = self::IMAGENS_PERMITIDAS[$imagem->getMimeType()] ?? null;
                if ($extensaoImagem === null) {
                    $erros[] = 'Envie uma imagem JPG, PNG ou WEBP.';
                }
            }
        }

        if ($erros) {
            return $erros;
        }

        $produto->setNome($nome);
        $produto->setDescricao($descricao === '' ? null : $descricao);
        $produto->setCategoria($categoria);
        $produto->setValor((int) round((float) $valor * 100));

        if ($quantidadeInt !== null) {
            $produto->setQuantidade($quantidadeInt);
        }

        if ($imagem !== null) {
            $antiga = $produto->getImagem();

            $novoNome = bin2hex(random_bytes(16)) . '.' . $extensaoImagem;
            $imagem->move($this->imagensDir, $novoNome);
            $produto->setImagem($novoNome);

            if ($antiga) {
                @unlink($this->imagensDir . '/' . $antiga);
            }
        }

        return [];
    }
}