<?php 
require_once 'config/conexao.php';

//1. Pega o número do ID que veio depois do "?" na URL (ex: ?id=1)
$id = $_GET['id'];

//2. Busca apenas esse chamado especifico no banco de dados
$sql = "SELECT * FROM chamados WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);

//3. Guarda o resultado (uma única linha) na variável $chamado
$chamado = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<pre><?php var_dump($chamado); 
?></pre>
