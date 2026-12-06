<?php
require "conexao.php";

// Quando o formulário é enviado, faz o INSERT
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $categoria = $_POST['categoria'];
    $quantidade = $_POST['quantidade'];
    $preco = $_POST['preco'];

    // INSERT: grava o produto novo no banco
    // os ? são preenchidos pelo bind_param (evita SQL Injection)
    $stmt = $conn->prepare("INSERT INTO produtos (nome, categoria, quantidade, preco) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssid", $nome, $categoria, $quantidade, $preco);
    $stmt->execute();

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Cadastrar produto</title>
</head>
<body>
    <h1>Cadastrar produto</h1>
    <form method="post">
        Nome: <input type="text" name="nome" required><br><br>
        Categoria: <input type="text" name="categoria" required><br><br>
        Quantidade: <input type="number" name="quantidade" required><br><br>
        Preço: <input type="number" step="0.01" name="preco" required><br><br>
        <button type="submit">Salvar</button>
        <a href="index.php">Voltar</a>
    </form>
</body>
</html>
