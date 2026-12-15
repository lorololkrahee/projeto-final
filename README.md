# ByteForge — Forje seu desempenho

Loja virtual de componentes de computador com vitrine pública e painel administrativo para gerenciamento de produtos, categorias e estoque. Projeto Final do curso MS Code.

**Integrantes**
- Mateus Geraldo da Silva Giacomin
- Lorenzo do Amaral Novaes

## Telas

### Vitrine
![Vitrine da ByteForge](docs/screenshots/vitrine.png)

### Detalhes do produto
![Detalhes de um produto na ByteForge](docs/screenshots/produto.png)

## Funcionalidades

- Vitrine de produtos com categorias e página de detalhes.
- Carrinho e finalização do pedido.
- Consulta de endereço pelo CEP usando o ViaCEP no backend.
- Área administrativa protegida por autenticação para gerenciar produtos, categorias e estoque.
- Upload de imagens de produtos em JPG, PNG ou WEBP, com limite de 2 MB.

## Tecnologias

- PHP 8.4+
- Symfony 8.1
- MySQL 8
- Doctrine ORM e Migrations
- Twig e AssetMapper

## Requisitos

- PHP 8.4 ou superior, com `pdo_mysql`
- Composer
- MySQL 8
- Symfony CLI (opcional, para iniciar o servidor com `symfony serve`)

## Como executar localmente

1. Instale as dependências:

   ```bash
   composer install
   ```

2. Crie suas configurações locais a partir do exemplo:

   ```bash
   cp .env.example .env.local
   ```

   Edite `.env.local` e informe as credenciais do MySQL em `DATABASE_URL`. O exemplo usa o banco `projeto_symfony_estoque`; altere o nome se preferir. Troque também o valor de `APP_SECRET` por um segredo aleatório. Para gerar um:

   ```bash
   php -r 'echo bin2hex(random_bytes(32)), PHP_EOL;'
   ```

3. Crie o banco e aplique as migrations:

   ```bash
   php bin/console doctrine:database:create
   php bin/console doctrine:migrations:migrate --no-interaction
   ```

4. Prepare a pasta onde serão guardadas as imagens enviadas:

   ```bash
   mkdir -p public/uploads/produtos
   ```

5. Crie um usuário para entrar na área administrativa:

   ```bash
   php bin/console app:criar-usuario admin@byteforge.local 'SUA_SENHA'
   ```

   Substitua o e-mail e use uma senha forte. O comando recebe o e-mail e a senha como argumentos.

6. Inicie o servidor:

   ```bash
   symfony server:start
   ```

   Acesse o endereço informado pelo Symfony CLI, normalmente `https://127.0.0.1:8000`.
