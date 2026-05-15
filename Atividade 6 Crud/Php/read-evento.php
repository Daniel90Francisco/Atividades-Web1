<?php
    // Inclui o arquivo de conexão com o banco de dados
    require_once 'db2.php';

    // Obtém o ID do evento a partir da URL usando o método GET
    $id = $_GET['id'];

    // Prepara a instrução SQL para selecionar o evento pelo ID
    $stmt = $pdo->prepare("SELECT * FROM eventos WHERE id = ?");
    // Executa a instrução SQL, passando o ID do evento como parâmetro
    $stmt->execute([$id]);

    // Recupera os dados do evento como um array associativo
    $evento = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes do Evento</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1>Bem-vindo ao Sistema de Gerenciamento de evento</h1>
        <nav>
            <ul>
                <li><a href="../index.php">Home</a></li>
                <li><a href="index-evento.php">Listar Eventos</a></li>
                <li><a href="create-evento.php">Adicionar Evento</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Detalhes do Evento</h2>
        <?php if ($evento): ?>
            <!-- Exibe os detalhes do evento -->
            <p><strong>ID:</strong> <?= $evento['id'] ?></p>
            <p><strong>Nome:</strong> <?= $evento['nome'] ?></p>
            <p><strong>Organizador:</strong> <?= $evento['organizador'] ?></p>
            <p><strong>Data do Evento:</strong> <?= $evento['data_eve'] ?></p>
            <p><strong>Horário do Evento:</strong> <?= $evento['hora'] ?></p>
            <p><strong>Local do Evento:</strong> <?= $evento['local_eve'] ?></p>
            <p><strong>Quantidade de Pessoas:</strong> <?= $evento['capacidade_max'] ?></p>
            <p><strong>Descrição do Evento:</strong> <?= $evento['descricao'] ?></p>
            <p><strong>Valor do Ingresso:</strong> <?= $evento['ingresso_valor'] ?></p>
            <p>
                <!-- Links para editar e excluir o evento -->
                <a href="update-evento.php?id=<?= $evento['id'] ?>">Editar</a>
                <a href="delete-evento.php?id=<?= $evento['id'] ?>">Excluir</a>
            </p>
        <?php else: ?>
            <!-- Exibe uma mensagem caso o evento não seja encontrado -->
            <p>Evento não encontrado.</p>
        <?php endif; ?>
    </main>

    <footer>
        <p>&copy; 2024 - Sistema de Gerenciamento de Eventos</p>
    </footer>
</body>
</html>