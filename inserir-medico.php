<?php

use miguel\CLinica\Dominio\Modulos\Medico;
use miguel\Clinica\Infraestrutura\Repositorios\RepositorioMedico;

require_once "vendor/autoload.php";

$medico = new Medico(4, "CRM/PI 1111", "Antonio Carlos", "Otorrino");

$pdoMedico = new RepositorioMedico();
$resposta = $pdoMedico->inserir($medico);

var_dump($resposta);