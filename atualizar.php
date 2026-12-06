<?php
require "conexao.php";

// Quando o formulário é enviado, faz o UPDATE
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $nome = $_POST['nome'];
    $categoria = $_POST['categoria'];
    $quantidade = $_POST['quantidade'];
    $preco = $_POST['preco'];

    // UPDATE: altera os dados do produto com esse id
    $stmt = $conn->prepare("UPDATE produtos SET nome=?, categoria=?, quantidade=?, preco=? WHERE id=?");
    $stmt->bind_param("ssidi", $nome, $categoria, $quantidade, $preco, $id);
    $stmt->execute();

    header("Location: index.php");
    exit;
}

// Busca o produto para preencher o formulário
$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM produtos WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Editar produto</title>
</head>
<body>
    <h1>Editar produto</h1>
    <form method="post">
        <input type="hidden" name="id" value="<?= $p['id'] ?>">
        Nome: <input type="text" name="nome" value="<?= htmlspecialchars($p['nome']) ?>" required><br><br>
        Categoria: <input type="text" name="categoria" value="<?= htmlspecialchars($p['categoria']) ?>" required><br><br>
        Quantidade: <input type="number" name="quantidade" value="<?= $p['quantidade'] ?>" required><br><br>
        Preço: <input type="number" step="0.01" name="preco" value="<?= $p['preco'] ?>" required><br><br>
        <button type="submit">Atualizar</button>
        <a href="index.php">Voltar</a>
    </form>
</body>
</html>
