<?php

// Inclui a definição da classe pai
require_once 'Usuario.php';
// Incluímos Paciente.php para que a classe Responsavel conheça o tipo Paciente
require_once 'Paciente.php';

class Responsavel extends Usuario {
    // Atributos específicos da classe Responsavel
    private string $cpf;
    private array $pacientes_associados = []; // Começa como um array vazio

    // Construtor do Responsavel
    public function __construct(
        string $nome, 
        string $email, 
        string $senha, 
        string $cpf) 
        {
        parent::__construct($nome, $email, $senha, 'Responsavel');
        $this->cpf = $cpf;
    }

    // Implementação do Método Abstrato 
    public function cadastrar(): void {
        echo "-----------------------------------------<br>";
        echo "Iniciando cadastro do RESPONSÁVEL...<br>";
        echo "Nome: " . $this->getNome() . "<br>";
        echo "Email: " . $this->getEmail() . "<br>";
        echo "CPF: " . $this->cpf . "<br>";
        echo "=> Responsável cadastrado com sucesso no sistema!<br>";
        echo "-----------------------------------------<br>";
        // Aqui entraria a lógica de INSERT no banco de dados
    }

    //  Métodos Específicos do Responsavel 

    /**
     * Associa um objeto do tipo Paciente a este responsável.
     * @param Paciente $paciente O objeto Paciente a ser associado.
     */
    public function associarPaciente(Paciente $paciente): void {
        // Adicionamos o nome do paciente ao nosso array para simulação
        $this->pacientes_associados[] = $paciente->getNome();
        echo "SUCESSO: O paciente " . $paciente->getNome() . " foi associado ao responsável " . $this->getNome() . ".<br>";
    }

    public function listarPacientesAssociados(): void {
        echo "-----------------------------------------<br>";
        echo "Listando pacientes do responsável: " . $this->getNome() . "<br>";
        if (empty($this->pacientes_associados)) {
            echo "Nenhum paciente associado.<br>";
        } else {
            foreach ($this->pacientes_associados as $nomePaciente) {
                echo "- " . $nomePaciente . "<br>";
            }
        }
        echo "-----------------------------------------<br>";
    }

    // Getter para o CPF
    public function getCpf(): string {
        return $this->cpf;
    }
}