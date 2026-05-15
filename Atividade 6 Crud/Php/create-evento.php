<?php
// Inclui o arquivo de conexão com o banco de dados
require_once 'db2.php';

// Verifica se o formulário foi submetido através do método POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obtém os dados enviados pelo formulário
    $nome = $_POST['nome'];
    $organizador = $_POST['organizador'];
    $data_eve = $_POST['data_eve'];
    $hora = $_POST['hora'];
    $local_eve = $_POST['local_eve'];
    $capacidade_max = $_POST['capacidade_max'];
    $descricao = $_POST['descricao'];
    $ingresso_valor = $_POST['ingresso_valor'];

    // Prepara a instrução SQL para inserir um novo evento no banco de dados
    $stmt = $pdo->prepare("INSERT INTO eventos (nome, organizador, data_eve, hora, local_eve, capacidade_max, descricao, ingresso_valor) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    
    // Executa a instrução SQL com os dados do formulário
    $stmt->execute([$nome, $organizador, $data_eve, $hora, $local_eve, $capacidade_max, $descricao, $ingresso_valor]);
    
    // Redireciona para a página de listagem de eventos após a inserção
    header('Location: index-evento.php');
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Evento</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1>Bem-vindo ao Sistema de Gerenciamento de Eventos</h1>
        <nav>
            <ul>
                <li><a href="../index.php">Home</a></li>
                <li><a href="index-evento.php">Listar Alunos</a></li>
                <li><a href="create-evento.php">Adicionar Aluno</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Adicionar Evento</h2>
        <!-- Formulário para adicionar um novo evento-->
        <form method="POST">
            <label for="nome">Nome:</label>
            <!-- Campo para inserir o nome do evento -->
            <input type="text" id="nome" name="nome" required>
            
            <label for="organizador">Organizador:</label>
            <!-- Campo para inserir o organizador do evento -->
            <input type="text" id="organizador" name="organizador" required>
            
            <label for="data_eve">Data do Evento:</label>
            <!-- Campo para inserir a data do evento-->
            <input type="date" id="data_eve" name="data_eve" required>
            
            <label for="hora">Horário do Evento:</label>
            <!-- Campo para inserir o horario do evento -->
            <input type="time" id="hora" name="hora" required>

            <label for="local_eve">Local do Evento:</label>
            <!-- Campo para inserir local do evento -->
            <input type="text" id="local_eve" name="local_eve" required>

            <label for="capacidade_max">Quantidade de Pessoas:</label>
            <!-- Campo para inserir a capacidade de pessoas que o evento porta -->
            <input type="number" id="capacidade_max" name="capacidade_max" required>

            <label for="descricao">Descrição do Evento:</label>
            <!-- Campo para inserir a descrião do evento -->
            <input type="text" id="descricao" name="descricao" required>
            
            <label for="ingresso_valor">Valor do Ingresso:</label>
            <!-- Campo para inserir o valor do ingresso -->
            <input type="number" id="ingresso_valor" name="ingresso_valor" required>

            <!-- Botão para submeter o formulário -->
            <button type="submit">Adicionar</button>
        </form>
    </main>

    <footer>
        <p>&copy; 2024 - Sistema de Gerenciamento de Eventos</p>
    </footer>
</body>
</html>