<?php

namespace miguel\Clinica\Infraestrutura\Repositorios;

use miguel\Clinica\Dominio\Modulos\Consulta;
use miguel\Clinica\Dominio\Repositorio\RepositorioConsultaInterface;
use miguel\Clinica\Infraestrutura\Persistencia\FabricaConexao;
use PDO;
use PDOStatement;

class RepositorioConsulta implements RepositorioConsultaInterface
{
    private PDO $conexao;

    public function __construct()
    {
        $this->conexao = FabricaConexao::criarConexao();
    }

    public function listar(): array
    {
        $sqlQuery = "SELECT * FROM consultas;";
        $stmt = $this->conexao->query($sqlQuery);

        return $this->hidratacao($stmt);
    }

    public function inserir(Consulta $consulta): bool
    {
        $inserirQuery = "INSERT INTO consultas (
            medico_id,
            paciente_id,
            data_consulta,
            valor
        ) VALUES (
            :medico_id,
            :paciente_id,
            :data_consulta,
            :valor
        );";

        $stmt = $this->conexao->prepare($inserirQuery);

        $sucesso = $stmt->execute([
            ':medico_id' => $consulta->recuperarMedicoId(),
            ':paciente_id' => $consulta->recuperarPacienteId(),
            ':data_consulta' => $consulta->recuperarDataConsulta()->format('Y-m-d H:i:s'),
            ':valor' => $consulta->recuperarValor(),
        ]);

        $consulta->definirId($this->conexao->lastInsertId());

        return $sucesso;
    }

    public function deletar(Consulta $consulta): bool
    {
        $stmt = $this->conexao->prepare("DELETE FROM consultas WHERE id = ?;");
        $stmt->bindValue(1, $consulta->recuperarId(), PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function atualizar(Consulta $consulta): bool
    {
        $atualizarQuery = "UPDATE consultas 
                            SET 
                                medico_id = :medico_id,
                                paciente_id = :paciente_id,
                                data_consulta = :data_consulta,
                                valor = :valor
                            WHERE 
                                id = :id;";

        $stmt = $this->conexao->prepare($atualizarQuery);

        $stmt->bindValue(':medico_id', $consulta->recuperarMedicoId());
        $stmt->bindValue(':paciente_id', $consulta->recuperarPacienteId());
        $stmt->bindValue(':data_consulta', $consulta->recuperarDataConsulta()->format('Y-m-d H:i:s'));
        $stmt->bindValue(':valor', $consulta->recuperarValor());
        $stmt->bindValue(':id', $consulta->recuperarId(), PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function hidratacao(PDOStatement $stmt): array
    {
        $listaDados = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $listaConsultas = [];

        foreach ($listaDados as $consulta) {
            $listaConsultas[] = new Consulta(
                $consulta['id'],
                $consulta['medico_id'],
                $consulta['paciente_id'],
                new \DateTimeImmutable($consulta['data_consulta']),
                $consulta['valor']
            );
        }

        return $listaConsultas;
    }
}