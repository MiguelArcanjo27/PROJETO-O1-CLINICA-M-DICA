<?php

namespace miguel\Clinica\Dominio\Modulos;

use DateTimeImmutable;

class Paciente {

    function __construct(
        private ?int $id,
        private string $cpf,
        private string $nome,
        private DateTimeImmutable $dataNascimento,
        private array $telefone,
        private string $sexo,
        private string $idade,
        private string $cidade
    ) {}
    

    public function getCpf(): string
    {
        return $this->cpf;
    }

    public function getNome(): string
    {
        return $this->nome;
    }
    
    public function getDataNascimento(): DateTimeImmutable
    {
        return $this->dataNascimento;
    }

    public function getTelefone(): array
    {
        return $this->telefone;
    }

    public function getSexo(): string
    {
        return $this->sexo;
    }

    public function getIdade(): string
    {
        return $this->idade;
    }

    public function getCidade(): string
    {
        return $this->Cidade;
    }

}
