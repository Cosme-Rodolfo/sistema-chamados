<?php 
require_once 'config/conexao.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $titulo = $_POST['titulo'];
    $status = $_POST['status'];
    $prioridade = $_POST['prioridade'];

    $sqlUpdate = "UPDATE chamados SET titulo = :titulo, status = :status, prioridade = :prioridade WHERE id = :id";
    $stmtUpdate = $pdo->prepare($sqlUpdate);
    $stmtUpdate->execute([
        ':titulo' => $titulo, 
        ':status' => $status,
        ':prioridade' => $prioridade,
        ':id' => $id
    ]);

    header('Location: index.php');
    exit;
}
//1. Pega o número do ID que veio depois do "?" na URL (ex: ?id=1)
$id = $_GET['id'];

//2. Busca apenas esse chamado especifico no banco de dados
$sql = "SELECT * FROM chamados WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);

//3. Guarda o resultado (uma única linha) na variável $chamado
$chamado = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Editar Chamado</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
</head>

<body>
    <main class="container">
        <h1>Editar Chamado#<?= $chamado['id'] ?></h1>
        <p><a href="index.php">
                <- Voltar para a listagem</a>
        </p>

        <form method="POST" action="editar_chamado.php">
            <!--Campo invisível para enviar o ID junto no POST -->
            <input type="hidden" name="id" value="<?= $chamado['id'] ?>">
            <div>
                <label for="titulo">Título do Problema:</label><br>
                <input type="text" id="titulo" name="titulo" value="<?= htmlspecialchars($chamado['titulo']) ?>" required>
            </div>
            <br>
            <div>
                <label for="status">Status:</label><br>
                <select id="status" name="status">
                    <option value="aberto" <?= $chamado['status'] === 'aberto' ?   'selected' : '' ?>>Aberto</option>
                    <option value="fechado" <?= $chamado['status'] === 'fechado' ? 'selected' : '' ?>>Fechado</option>
                </select>
            </div>
            <br>
            <div>
                <label for="prioridade">Prioridade:</label><br>
                <select id="prioridade" name="prioridade">
                    <option value="baixa" <?= $chamado['prioridade'] === 'baixa' ? 'selected' : '' ?>>Baixa</option>
                    <option value="media" <?= $chamado['prioridade'] === 'media' ? 'selected' : '' ?>>Média</option>
                    <option value="alta" <?= $chamado['prioridade'] === 'alta' ? 'selected' : '' ?>>Alta</option>
                </select>
            </div>
            <br>
            <button type="submit">Salvar Alterações</button>
        </form>
    </main>

</body>

</html>