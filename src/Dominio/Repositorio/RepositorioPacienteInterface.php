<?php

namespace miguel\CLinica\Dominio\Repositorio;

use Miguel\Clinica\Dominio\Modulos\Paciente;

interface RepositorioPacienteInterface
{

    public function listar(): array;
    public function inserir(Paciente $paciente): bool;
    public function deletar(Paciente $paciente): bool;
    public function atualizar(Paciente $paciente);
    public function recuperar(Paciente $paciente);

}
