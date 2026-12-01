<?php 
require_once 'config/conexao.php';

$sql = "SELECT chamados.id, chamados.titulo, chamados.status, chamados.prioridade, usuarios.nome AS usuario_nome
FROM chamados
INNER JOIN usuarios ON chamados.usuario_id = usuarios.id
ORDER BY chamados.id ASC";

$stmt = $pdo->query($sql);
$chamados = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
        <meta charset="UTF-8">
        <title>Sistema de Chamados</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
</head>
<body>
    <main class="container">
        <h1>Chamados Registrados</h1>
        <p><a href="novo_chamado.php">+ Abrir Novo Chamado</a></p>
        <table cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Status</th>
                    <th>Prioridade</th>
                    <th>Solicitante</th>
                    <th>Ações</th>
                </tr>
            </thead> 
            <tbody>
                <?php foreach ($chamados as $chamado): ?>
                    <tr>
                        <td><?= $chamado['id'] ?></td>
                        <td><?= htmlspecialchars($chamado['titulo']) ?></td>
                        <td><?= $chamado['status'] ?></td>
                        <td><?= $chamado['prioridade'] ?></td>
                        <td><?= htmlspecialchars($chamado['usuario_nome']) ?></td>
                        <td> 
                            <a href="editar_chamado.php?id=<?= $chamado['id'] ?>">Editar</a>
                            <a href="excluir_chamado.php?id=<?= $chamado['id'] ?>" onclick="return confirm('Tem certeza que deseja excluir este chamado?');">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table> 
    </main>
</body>
</html>


