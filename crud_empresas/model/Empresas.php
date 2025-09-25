<?php

require_once(__DIR__ . "/TipoTurismo.php");
require_once(__DIR__ . "/Cidade.php");

class Empresa {

    private ?int $id;
    private ?string $nome;
    private ?string $descricao;
    private ?string $telefone;
    private ?string $email;
    private ?TipoTurismo $tipo;
    private ?Cidade $cidade;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getNome(): ?string
    {
        return $this->nome;
    }

    public function setNome(?string $nome): self
    {
        $this->nome = $nome;
        return $this;
    }

    public function getDescricao(): ?string
    {
        return $this->descricao;
    }

    public function setDescricao(?string $descricao): self
    {
        $this->descricao = $descricao;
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

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function getTipo(): ?TipoTurismo
    {
        return $this->tipo;
    }

    public function setTipo(?TipoTurismo $tipo): self
    {
        $this->tipo = $tipo;
        return $this;
    }

    public function getCidade(): ?Cidade
    {
        return $this->cidade;
    }

    public function setCidade(?Cidade $cidade): self
    {
        $this->cidade = $cidade;
        return $this;
    }
}
