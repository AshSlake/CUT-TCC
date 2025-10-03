<?php
// PARTE 1: LÓGICA PHP (ocorre no servidor antes da página carregar)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Carregamento das classes a partir da pasta 'model'
require_once 'model/Paciente.php';
require_once 'model/Responsavel.php';
require_once 'model/Terapeuta.php';

// Criação dos Objetos
$paciente1 = new Paciente("João Silva", "joao.silva@email.com", "senhaforte123", "15/06/2005", "Transtorno do Espectro Autista (TEA)");
$responsavel1 = new Responsavel("Maria Silva", "maria.silva@email.com", "senha456abc", "123.456.789-00");
$terapeuta1 = new Terapeuta("Dr. Carlos Souza", "carlos.souza@email.com", "senha789xyz", "06/12584", "Psicólogo");
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NeuroHug - Simulação de Sistema</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header>
        <h1>Módulo de Cadastro - NeuroHug</h1>
    </header>

    <main class="container">

        <article class="card">
            <h3>1. Execução do Cadastro dos Usuários</h3>
            <div class="output-box">
                <?php
                // Usamos a tag <pre> para que a saída do PHP respeite as quebras de linha (\n)
                // Isso torna a saída no HTML mais limpa do que usar <br>
                echo "<pre>";
                $paciente1->cadastrar();
                $responsavel1->cadastrar();
                $terapeuta1->cadastrar();
                echo "</pre>";
                ?>
            </div>
        </article>

        <article class="card">
            <h3>2. Simulação de Interações no Sistema</h3>
            <div class="output-box">
                <?php
                echo "<pre>";
                // Associar o Responsável ao Paciente
                $responsavel1->associarPaciente($paciente1);

                // Associar o Terapeuta ao Paciente (agora funciona!)
                $terapeuta1->associarPaciente($paciente1);

                // Terapeuta cria um plano de tratamento
                $terapeuta1->criarPlanoTratamento($paciente1, "Sessões semanais de terapia comportamental.");

                // Terapeuta agenda uma consulta
                $terapeuta1->gerenciarAgenda("10/05/2025", "14:00", $paciente1);

                // Paciente usa um método específico
                $paciente1->registrarHumor("Feliz e motivado após a sessão de hoje.");

                // Responsável verifica a lista de pacientes
                $responsavel1->listarPacientesAssociados();
                echo "</pre>";
                ?>
            </div>
        </article>

    </main>

    <footer>
        <p>Desenvolvido por Paulo Henrique Barboza Filho - 2025</p>
        <p>Simulação concluída. Obrigado por utilizar o sistema NeuroHug!</p>
    </footer>

</body>

</html>