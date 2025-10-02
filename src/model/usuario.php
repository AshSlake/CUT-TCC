<?php
    //========Define que esta classe é um modelo e não pode ser usada para criar um objeto diretamente.==========
    abstract class Usuario {
    // Atributos
    protected int $id;
    protected string $nome;
    protected string $email;
    protected string $senha; // o correto seria um hash mais fica para a proxima :)
    protected string $tipo_usuario; // 'PACIENTE' , 'RESPONSAVEL' , 'TERAPEUTA'

    public function __construct(string $id, string $nome, string $email, string $senha, string $tipo_usuario)
    {
        $this->nome = $nome;
        $this->email = $email;
        $this->setSenha($senha);
        $this->tipo_usuario = $tipo_usuario;
    }

    // Métodos getters e setters

    public function setSenha(string $senha): void {
        // metodo simples para senha
        if (strlen($senha) < 8) {
            throw new Exception("Senha deve ter no mínimo 8 caracteres.");
        }

        $this->senha = $senha;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function getTipoUsuario(): string {
        return $this->tipo_usuario;
    }

    public function getNome(): string {
        return $this->nome;
    }

    // metodos de ações

    public function login(string $email): void {
        echo "Tentando logar com email: $email\n";
    }

    public function logout(): void {
        echo "Usuário {$this->nome} deslogou.\n";
    }

    //metodo abstrato para ser implementado nas classes filhas
    abstract public function cadastrar(): void;
    
}