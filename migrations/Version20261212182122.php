<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261212182122 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE item_pedido DROP FOREIGN KEY `FK_42156301105CFD56`');
        $this->addSql('ALTER TABLE item_pedido ADD produto_nome VARCHAR(255) NOT NULL, CHANGE produto_id produto_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE item_pedido ADD CONSTRAINT FK_42156301105CFD56 FOREIGN KEY (produto_id) REFERENCES produto (id) ON DELETE SET NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE item_pedido DROP FOREIGN KEY FK_42156301105CFD56');
        $this->addSql('ALTER TABLE item_pedido DROP produto_nome, CHANGE produto_id produto_id INT NOT NULL');
        $this->addSql('ALTER TABLE item_pedido ADD CONSTRAINT `FK_42156301105CFD56` FOREIGN KEY (produto_id) REFERENCES produto (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
    }
}
