<?php
require_once 'Usuario.php';
require_once 'Paciente.php';

class Terapeuta extends Usuario
{
    // atributos específicos do Terapeuta
    private string $crp;
    private string $especialidade;
    private array $pacientes_associados = []; // Começa como um array vazio

    // construtor do Terapeuta
    public function __construct(
        string $nome,
        string $email,
        string $senha,
        string $crp,
        string $especialidade
    ) {
        parent::__construct($nome, $email, $senha, 'Terapeuta');
        $this->crp = $crp;
        $this->especialidade = $especialidade;
    }

    // Implementação do Método Abstrato
    public function cadastrar(): void
    {
        echo "-----------------------------------------<br>";
        echo "Iniciando cadastro do TERAPEUTA...<br>";
        echo "Nome: " . $this->getNome() . "<br>";
        echo "Email: " . $this->getEmail() . "<br>";
        echo "Registro Profissional (CRP): " . $this->crp . "<br>";
        echo "Especialidade: " . $this->especialidade . "<br>";
        echo "=> Terapeuta cadastrado com sucesso no sistema!<br>";
        echo "-----------------------------------------<br>";
        // Lógica de inserção no banco de dados (INSERT INTO...)
    }

    //  Métodos Específicos do Terapeuta 

    /**
     * Cria um plano de tratamento para um paciente específico.
     * @param Paciente $paciente O objeto Paciente que receberá o plano.
     * @param string $descricaoPlano A descrição do plano de tratamento.
     */
    public function criarPlanoTratamento(Paciente $paciente, string $descricaoPlano): void
    {
        echo "PLANO DE TRATAMENTO: O terapeuta " . $this->getNome()
            . " criou o seguinte plano para o paciente " . $paciente->getNome() . ":<br>";
        echo "<em>\"" . $descricaoPlano . "\"</em><br>";
    }

    public function gerenciarAgenda(string $data, string $horario, Paciente $paciente): void
    {
        echo "AGENDA: Consulta agendada para o paciente " . $paciente->getNome()
            . " com o terapeuta " . $this->getNome()
            . " no dia " . $data . " às " . $horario . ".<br>";
    }

    public function associarPaciente(Paciente $paciente): void
    {
        $this->pacientes_associados[] = $paciente->getNome();
    }

    // Getters para os atributos específicos
    public function getCrp(): string
    {
        return $this->crp;
    }

    public function getEspecialidade(): string
    {
        return $this->especialidade;
    }
}
