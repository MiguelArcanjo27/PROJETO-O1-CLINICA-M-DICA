<?php

namespace miguel\Clinica\Dominio\Modulos;

use miguel\Clinica\Dominio\Modulos\Medico;
use miguel\Clinica\Dominio\Modulos\Paciente;
use DateTimeImmutable;

class Consulta {

    function __construct(
        private ?int $id,
        private Medico $medicoId,
        private Paciente $pacienteId,
        private DateTimeImmutable $dataConsulta,
        private float $valor
    ) {}

    public function getMedico(): Medico
    {
        return $this->medico;
    }

    public function getPaciente(): Paciente
    {
        return $this->paciente;
    }

    public function getData(): DateTimeImmutable
    {
        return $this->data;
    }

    public function getValor(): float
    {
        return $this->valor;
    }

}