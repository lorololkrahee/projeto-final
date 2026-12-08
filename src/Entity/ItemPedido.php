<?php

namespace App\Entity;

use App\Repository\ItemPedidoRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ItemPedidoRepository::class)]
class ItemPedido
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'itens')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Pedido $pedido = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Produto $produto = null;

    #[ORM\Column]
    private ?int $quantidade = null;

    #[ORM\Column]
    private ?int $precoUnitarioCentavos = null;

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getPedido(): ?Pedido
    {
        return $this->pedido;
    }
    public function setPedido(?Pedido $pedido): self
    {
        $this->pedido = $pedido;
        return $this;
    }
    public function getProduto(): ?Produto
    {
        return $this->produto;
    }
    public function setProduto(?Produto $produto): self
    {
        $this->produto = $produto;
        return $this;
    }
    public function getQuantidade(): ?int
    {
        return $this->quantidade;
    }
    public function setQuantidade(int $quantidade): self
    {
        $this->quantidade = $quantidade;
        return $this;
    }
    public function getPrecoUnitarioCentavos(): ?int
    {
        return $this->precoUnitarioCentavos;
    }
    public function setPrecoUnitarioCentavos(int $precoUnitarioCentavos): self
    {
        $this->precoUnitarioCentavos = $precoUnitarioCentavos;
        return $this;
    }

    public function getSubtotalCentavos(): int
    {
        return (int) $this->precoUnitarioCentavos * (int) $this->quantidade;
    }
}
