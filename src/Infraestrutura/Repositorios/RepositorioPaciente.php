<?php

namespace miguel\Clinica\Infraestrutura\Repositorios;

use miguel\Clinica\Dominio\Modulos\Paciente;
use miguel\Clinica\Dominio\Repositorio\RepositorioPacienteInterface;
use miguel\Clinica\Infraestrutura\Persistencia\FabricaConexao;
use PDO;
use PDOStatement;

class RepositorioPaciente implements RepositorioPacienteInterface
{
    private PDO $conexao;

    public function __construct()
    {
        $this->conexao = FabricaConexao ::criarConexao();
    }

    public function listar(): array
    {
        $sqlQuery = "SELECT * FROM pacientes;";
        $stmt = $this->conexao->query($sqlQuery);

        return $this->hidratacao($stmt);
    }

    public function inserir(Paciente $paciente): bool
    {
        $inserirQuery = "INSERT INTO pacientes (
            cpf,
            nome,
            data_nascimento,
            telefone,
            sexo,
            idade,
            cidade
        ) VALUES (
            :cpf,
            :nome,
            :data_nascimento,
            :telefone,
            :sexo,
            :idade,
            :cidade
        );";

        $stmt = $this->conexao->prepare($inserirQuery);

        $sucesso = $stmt->execute([
            ':cpf' => $paciente->recuperarCpf(),
            ':nome' => $paciente->recuperarNome(),
            ':data_nascimento' => $paciente->recuperarDataNascimento(),
            ':telefone' => $paciente->recuperarTelefone(),
            ':sexo' => $paciente->recuperarSexo(),
            ':idade' => $paciente->recuperarIdade(),
            ':cidade' => $paciente->recuperarCidade(),
            
        ]);

            $paciente->definirId($this->conexao->lastInsertId());
    
            return $sucesso;
        }
    
        public function deletar(Paciente $paciente): bool
        {
            $stmt = $this->conexao->prepare("DELETE FROM pacientes WHERE id = ?;");
            $stmt->bindValue(1, $paciente->recuperarId(), PDO:: PARAM_INT);

            return $stmt->execute();
        }

        public function atualizar(Paciente $paciente): bool
        {
            $atualizarQuery = "UPDATE pacientes
                                SET
                                    cpf = :cpf,
                                    nome = :nome,
                                    data_nascimento = :data_nascimento,
                                    telefone = :telefone,
                                    sexo = :sexo,
                                    idade = :idade,
                                    cidade = :cidade
                                WHERE
                                    id = :id;";
                                    
            $stmt = $this->conexao->prepare($atualizarQuery);

            $stmt->bindValue(':cpf', $paciente->recuperarCpf());
            $stmt->bindValue(':nome', $paciente->recuperarNome());
            $stmt->bindValue(':data_nascimento', $paciente->recuperarDataNascimento());
            $stmt->bindValue(':telefone', $paciente->recuperarTelefone());
            $stmt->bindValue(':sexo', $paciente->recuperarSexo());
            $stmt->bindValue(':idade', $paciente->recuperarIdade());
            $stmt->bindValue(':cidade', $paciente->recuperarCidade());
            $stmt->bindValue(':id', $paciente->recuperarId(), PDO::PARAM_INT);
    
            return $stmt->execute();
        }
    
        public function recuperar(Paciente $paciente): bool
        {
            $stmt = $this->conexao->prepare('SELECT * FROM pacientes WHERE id=?;');
            $stmt->bindValue(1, $paciente->recuperarId(), PDO:: PARAM_INT);
            $stmt->execute();

            $dados = $stmt->fetch(PDO:: FETCH_ASSOC);

            if (!$dados) {
                return false;
            } 

            $paciente->definirCpf($dados['cpf']);
            $paciente->definirNome($dados['nome']);
            $paciente->definirDataNasciemnto($dados['data_nascimento']);
            $paciente->definirTelefone($dados['telefone']);
            $paciente->definirSexo($dados['sexo']);
            $paciente->definirIdade($dados['Idade']);
            $paciente->definirCidade($dados['cidade']);

            return true;
        }

        public function hidratacao(PDOStatement $stmt): array
        {
            $listaDadosPacientes = $stmt->fetchall(PDO::FETCH_ASSOC);
            $listaPacientes = [];

            foreach ($listaDadosPacientes as $paciente) {
                $listaPacientes [] = new paciente (
                    $paciente['id'],
                    $paciente['Cpf'],
                    $paciente['Nome'],
                    $paciente['Data de Nascimento'],
                    $paciente['Telefone'],
                    $paciente['Sexo'],
                    $paciente['Idade'],
                    $paciente['Cidade'],
                );
            }
            return $listaPacientes;
        }
}
