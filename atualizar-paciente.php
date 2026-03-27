<?php

use miguel\Clinica\Dominio\Modulos\Paciente;
use miguel\Clinica\Infraestrutura\Repositorios\RepositorioPaciente;

require_once "vendor/autoload.php";

$paciente = new Paciente(1, "145.624.398-45", "José Roberto", "17/02/2004", "(88)988567487","Masculino","22","Florianópolis");

$pdoPacie = new RepositorioPaciente();
$resposta = $pdoPaciente->atualizar($paciente);

var_dump($resposta);