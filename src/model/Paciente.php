<?php
    require_once 'Usuario.php';

    class Paciente extends Usuario {
        // Atributos específicos do Paciente
        private string $data_nascimento;
        private string $diagnostico;

        // Construtor
        public function __construct(
            string $nome,
            string $email,
            string $senha,
            string $data_nascimento,
            string $diagnostico
        ) {
            parent:: __construct($nome, $email, $senha, 'Paciente');
            $this->data_nascimento = $data_nascimento;
            $this->diagnostico = $diagnostico;

        }

        // simulação do cadastro do paciente
        public function cadastrar(): void
        {
            echo "-----------------------------------------<br>";
            echo "Iniciando cadastro do PACIENTE...<br>";
            echo "Nome: " . $this->getNome() . "<br>"; // Usando o getter da classe pai
            echo "Email: " . $this->getEmail() . "<br>";
            echo "Data de Nascimento: " . $this->data_nascimento . "<br>";
            echo "Diagnóstico: " . $this->diagnostico . "<br>";
            echo "=> Paciente cadastrado com sucesso no sistema!<br>";
            echo "-----------------------------------------<br>";
            // Aqui entraria a lógica de inserção no banco de dados (INSERT INTO...)
        }

        public function vizualizarTratamentos(): void{
            echo "-----------------------------------------<br>";
            echo "Visualizando tratamentos do paciente " . $this->getNome() . "...<br>";
            // Aqui entraria a lógica de consulta ao banco de dados (SELECT...)
            echo "Tratamento 1: Fisioterapia semanal<br>";
            echo "Tratamento 2: Uso de medicação X<br>";
            echo "-----------------------------------------<br>";
        }

        public function registrarHumor(string $humor): void{
            echo "-----------------------------------------<br>";
            echo "Registrando humor do paciente " . $this->getNome() . "...<br>";
            echo "Humor registrado: " . $humor . "<br>";
            // Aqui entraria a lógica de inserção no banco de dados (INSERT INTO...)
            echo "-----------------------------------------<br>";
        }

        // getters e setters

        public function getDataNascimento(): string {
            return $this->data_nascimento;
        }

        public function getDiagnostico(): string {
            return $this->diagnostico;
        }
    }