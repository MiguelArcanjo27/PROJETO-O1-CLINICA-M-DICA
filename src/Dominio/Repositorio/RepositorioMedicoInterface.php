<?php

namespace miguel\CLinica\Dominio\Repositorio;

use Miguel\Clinica\Dominio\Modulos\Medico;

interface RepositorioMedicoInterface
{

    public function listar(): array;
    public function inserir(Medico $medico): bool;
    public function deletar(Medico $medico): bool;
    public function atualizar(Medico $medico);
    public function recuperar(Medico $medico);

}
