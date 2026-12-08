<?php

namespace App\Entity;

use App\Repository\EnderecoRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EnderecoRepository::class)]
class Endereco
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'enderecos')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Cliente $cliente = null;

    #[ORM\Column(length: 150)]
    private ?string $logradouro = null;

    #[ORM\Column(length: 20)]
    private ?string $numero = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $complemento = null;

    #[ORM\Column(length: 100)]
    private ?string $bairro = null;

    #[ORM\Column(length: 100)]
    private ?string $cidade = null;

    #[ORM\Column(length: 2)]
    private ?string $uf = null;

    #[ORM\Column(length: 10)]
    private ?string $cep = null;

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
    public function getLogradouro(): ?string
    {
        return $this->logradouro;
    }
    public function setLogradouro(string $logradouro): self
    {
        $this->logradouro = $logradouro;
        return $this;
    }
    public function getNumero(): ?string
    {
        return $this->numero;
    }
    public function setNumero(string $numero): self
    {
        $this->numero = $numero;
        return $this;
    }
    public function getComplemento(): ?string
    {
        return $this->complemento;
    }
    public function setComplemento(?string $complemento): self
    {
        $this->complemento = $complemento;
        return $this;
    }
    public function getBairro(): ?string
    {
        return $this->bairro;
    }
    public function setBairro(string $bairro): self
    {
        $this->bairro = $bairro;
        return $this;
    }
    public function getCidade(): ?string
    {
        return $this->cidade;
    }
    public function setCidade(string $cidade): self
    {
        $this->cidade = $cidade;
        return $this;
    }
    public function getUf(): ?string
    {
        return $this->uf;
    }
    public function setUf(string $uf): self
    {
        $this->uf = strtoupper($uf);
        return $this;
    }
    public function getCep(): ?string
    {
        return $this->cep;
    }
    public function setCep(string $cep): self
    {
        $this->cep = $cep;
        return $this;
    }
}
