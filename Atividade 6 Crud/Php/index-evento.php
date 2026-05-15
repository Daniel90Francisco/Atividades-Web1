<?php
// Inclui o arquivo de conexão com o banco de dados
require_once 'db2.php';

// Executa a consulta para obter todos os Eventos
$stmt = $pdo->query("SELECT * FROM eventos");
// Recupera todos os resultados da consulta como um array associativo
$eventos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Eventos</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1>Bem-vindo ao Sistema de Gerenciamento de Eventos</h1>
        <nav>
            <ul>
                <li><a href="../index.php">Home</a></li>
                <li><a href="index-evento.php">Listar Eventos</a></li>
                <li><a href="create-evento.php">Adicionar Eventos</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Lista de Eventos</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Organizador</th>
                    <th>Data do Evento</th>
                    <th>Horário do Evento</th>
                    <th>Local do Evento</th>
                    <th>Quantidade de Pessoas</th>
                    <th>Descrição do Evento</th>
                    <th>Valor do Ingresso</th>
                </tr>
            </thead>
            <tbody>
                <!-- Itera sobre os evento e cria uma linha para cada evento na tabela -->
                <?php foreach ($eventos as $evento): ?>
                    <tr>
                        <!-- Exibe os dados do evento -->
                        <td><?= $evento['id'] ?></td>
                        <td><?= $evento['nome'] ?></td>
                        <td><?= $evento['organizador'] ?></td>
                        <td><?= $evento['data_eve'] ?></td>
                        <td><?= $evento['hora'] ?></td>
                        <td><?= $evento['local_eve'] ?></td>
                        <td><?= $evento['capacidade_max'] ?></td>
                        <td><?= $evento['descricao'] ?></td>
                        <td><?= $evento['ingresso_valor'] ?></td>
                        <td>
                            <!-- Links para visualizar, editar e excluir o evento -->
                            <a href="read-evento.php?id=<?= $evento['id'] ?>">Visualizar</a>
                            <a href="update-evento.php?id=<?= $evento['id'] ?>">Editar</a>
                            <a href="delete-evento.php?id=<?= $evento['id'] ?>">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>

    <footer>
        <p>&copy; 2024 - Sistema de Gerenciamento de eventos</p>
    </footer>
</body>
</html>