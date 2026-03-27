# 🏥 Sistema de Gestão Médica em PHP

## 📌 Descrição

Este projeto foi desenvolvido como atividade prática proposta pelo professor **Luiz Lins**, com o objetivo de aplicar conceitos fundamentais de desenvolvimento backend utilizando PHP.

O sistema simula uma **clínica médica**, permitindo o gerenciamento de:

- 👨‍⚕️ Médicos  
- 🧑‍🤝‍🧑 Pacientes  
- 📅 Consultas  

O foco principal está na aplicação de boas práticas de desenvolvimento, organização de código e arquitetura de software.

---

## 🚀 Tecnologias Utilizadas

- PHP 8+
- Composer (PSR-4 Autoload)
- PDO
- SQLite
- Programação Orientada a Objetos (POO)

---

## 🧠 Conceitos Aplicados

### ✅ Domain-Driven Design (DDD)
Separação clara entre:
- **Domínio** → Regras de negócio
- **Infraestrutura** → Banco de dados, conexão, queries

---

### ✅ Repository Pattern
- Interfaces definem contratos
- Repositórios implementam acesso aos dados
- Evita acoplamento com o banco

---

### ✅ Value Objects
- Classe `Telefone` com validação e formatação automática

---

### ✅ Validações de Domínio
- ✔ CPF válido na entidade `Paciente`
- ✔ Telefone com formato brasileiro (DDD + número)

---

## 📂 Estrutura do Projeto
PROJETO-01/
├── composer.json
├── README.md
├── banco.sqlite
├── index.php
├── src/
│ ├── Dominio/
│ │ ├── Modulos/
│ │ │ ├── Medico.php
│ │ │ ├── Paciente.php
│ │ │ └── Consulta.php
│ │ └── Repositorio/
│ │ ├── RepositorioMedicoInterface.php
│ │ ├── RepositorioPacienteInterface.php
│ │ └── RepositorioConsultaInterface.php
│ └── Infraestrutura/
│ ├── Configuracoes/
│ │ └── Telefone.php
│ ├── Persistencia/
│ │ └── FabricaConexao.php
│ └── Repositorios/
│ ├── RepositorioMedico.php
│ ├── RepositorioPaciente.php
│ └── RepositorioConsulta.php
└── vendor/

---

## 🗄️ Banco de Dados

O sistema utiliza **SQLite** para facilitar o uso.

### 📌 Tabela `medicos`
```sql
CREATE TABLE medicos (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    crm TEXT NOT NULL,
    nome TEXT NOT NULL,
    especialidade TEXT NOT NULL
);

CREATE TABLE pacientes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    cpf TEXT UNIQUE NOT NULL,
    nome TEXT NOT NULL,
    telefone TEXT,
    data_nascimento DATE
);

CREATE TABLE consultas (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    medico_id INTEGER,
    paciente_id INTEGER,
    data_consulta DATETIME,
    valor REAL,
    
    FOREIGN KEY (medico_id) REFERENCES medicos(id),
    FOREIGN KEY (paciente_id) REFERENCES pacientes(id)
);

## Instalação

composer install
composer dump-autoload 

▶️ Execução
php index.php
🔌 Conexão com o Banco

A conexão é centralizada na classe:

FabricaConexao

Ela utiliza PDO para conectar ao SQLite de forma segura.

🧱 Entidades do Sistema
👨‍⚕️ Medico
CRM
Nome
Especialidade
🧑 Paciente
CPF (com validação)
Nome
Telefones
Data de nascimento

✔ CPF inválido gera exceção automaticamente

📅 Consulta
Médico
Paciente
Data
Valor
🔁 Repositórios
✔ RepositorioMedico
Inserir
Listar
Atualizar
Deletar
✔ RepositorioPaciente
CRUD completo
Persistência de CPF validado
✔ RepositorioConsulta
CRUD completo
Inclui valor da consulta
Relacionamento entre médico e paciente
🧪 Funcionalidades Implementadas
✔ Cadastro de médicos
✔ Cadastro de pacientes com validação de CPF
✔ Registro de consultas com valor
✔ Relacionamento entre entidades
✔ Uso de prepared statements (segurança)
✔ Estrutura organizada com DDD
📚 Aprendizados
Organização de projetos PHP profissional
Separação de responsabilidades
Uso de interfaces
Manipulação de banco com PDO
Validação de dados no domínio
Boas práticas de código
🚀 Melhorias Futuras
🔹 API REST
🔹 Interface web (HTML/CSS)
🔹 Autenticação de usuários
🔹 Relatórios (faturamento, consultas por período)
🔹 Testes com PHPUnit
🔹 Migrations de banco
👨‍🏫 Projeto Proposto por

Luiz Lins
📧 luizmagao@gmail.com

👨‍💻 Desenvolvido por

Miguel Arcanjo

📌 Observação

Este projeto é de caráter educacional, com foco em aprendizado de arquitetura e boas práticas em PHP.