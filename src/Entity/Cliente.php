<?php

namespace App\Entity;

use App\Repository\ClienteRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ClienteRepository::class)]
class Cliente
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    private ?string $nome = null;

    #[ORM\Column(length: 180)]
    private ?string $email = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $telefone = null;

    /** @var Collection<int, Endereco> */
    #[ORM\OneToMany(targetEntity: Endereco::class, mappedBy: 'cliente', cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $enderecos;

    /** @var Collection<int, Pedido> */
    #[ORM\OneToMany(targetEntity: Pedido::class, mappedBy: 'cliente')]
    private Collection $pedidos;

    public function __construct()
    {
        $this->enderecos = new ArrayCollection();
        $this->pedidos = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNome(): ?string
    {
        return $this->nome;
    }

    public function setNome(string $nome): self
    {
        $this->nome = $nome;
        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function getTelefone(): ?string
    {
        return $this->telefone;
    }

    public function setTelefone(?string $telefone): self
    {
        $this->telefone = $telefone;
        return $this;
    }

    /** @return Collection<int, Endereco> */
    public function getEnderecos(): Collection
    {
        return $this->enderecos;
    }

    public function addEndereco(Endereco $endereco): self
    {
        if (!$this->enderecos->contains($endereco)) {
            $this->enderecos->add($endereco);
            $endereco->setCliente($this);
        }
        return $this;
    }

    public function removeEndereco(Endereco $endereco): self
    {
        if ($this->enderecos->removeElement($endereco)) {
            if ($endereco->getCliente() === $this) {
                $endereco->setCliente(null);
            }
        }
        return $this;
    }

    /** @return Collection<int, Pedido> */
    public function getPedidos(): Collection
    {
        return $this->pedidos;
    }
}
