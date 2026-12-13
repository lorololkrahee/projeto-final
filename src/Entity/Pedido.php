<?php

namespace App\Entity;

use App\Repository\PedidoRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PedidoRepository::class)]
class Pedido
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'pedidos')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Cliente $cliente = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Endereco $enderecoEntrega = null;

    #[ORM\Column]
    private ?int $totalCentavos = 0;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $formaPagamento = 'pix';

    #[ORM\Column(length: 30)]
    private string $status = 'pendente';

    #[ORM\Column]
    private \DateTimeImmutable $criadoEm;

    /** @var Collection<int, ItemPedido> */
    #[ORM\OneToMany(targetEntity: ItemPedido::class, mappedBy: 'pedido', cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $itens;

    public function __construct()
    {
        $this->itens = new ArrayCollection();
        $this->criadoEm = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCliente(): ?Cliente
    {
        return $this->cliente;
    }

    public function setCliente(?Cliente $cliente): self
    {
        $this->cliente = $cliente;
        return $this;
    }

    public function getEnderecoEntrega(): ?Endereco
    {
        return $this->enderecoEntrega;
    }

    public function setEnderecoEntrega(?Endereco $enderecoEntrega): self
    {
        $this->enderecoEntrega = $enderecoEntrega;
        return $this;
    }

    public function getTotalCentavos(): ?int
    {
        return $this->totalCentavos;
    }

    public function setTotalCentavos(int $totalCentavos): self
    {
        $this->totalCentavos = $totalCentavos;
        return $this;
    }

    public function getFormaPagamento(): ?string
    {
        return $this->formaPagamento;
    }

    public function setFormaPagamento(?string $formaPagamento): self
    {
        $this->formaPagamento = $formaPagamento;
        return $this;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): self
    {
        $this->status = $status;
        return $this;
    }

    public function getCriadoEm(): \DateTimeImmutable
    {
        return $this->criadoEm;
    }

    /** @return Collection<int, ItemPedido> */
    public function getItens(): Collection
    {
        return $this->itens;
    }

    public function addItem(ItemPedido $item): self
    {
        if (!$this->itens->contains($item)) {
            $this->itens->add($item);
            $item->setPedido($this);
        }
        return $this;
    }

    public function recalcularTotal(): void
    {
        $total = 0;
        foreach ($this->itens as $item) {
            $total += $item->getSubtotalCentavos();
        }
        $this->totalCentavos = $total;
    }
}
