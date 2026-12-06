<?php
require "conexao.php";

// SELECT: busca todos os produtos no banco
$resultado = $conn->query("SELECT * FROM produtos");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Controle de Estoque</title>
</head>
<body>
    <h1>Controle de Estoque - Mercadinho</h1>
    <p>Felipe Gabriel da Silva Dantas e Jhaelson Cauan de Souza Matias - Informática para Internet 1V</p>

    <a href="inserir.php">Cadastrar novo produto</a>
    <br><br>

    <table border="1" cellpadding="6">
        <tr>
            <th>ID</th>
            <th>Produto</th>
            <th>Categoria</th>
            <th>Quantidade</th>
            <th>Preço</th>
            <th>Ações</th>
        </tr>
        <?php while ($p = $resultado->fetch_assoc()) { ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= htmlspecialchars($p['nome']) ?></td>
            <td><?= htmlspecialchars($p['categoria']) ?></td>
            <td><?= $p['quantidade'] ?></td>
            <td>R$ <?= number_format($p['preco'], 2, ',', '.') ?></td>
            <td>
                <a href="atualizar.php?id=<?= $p['id'] ?>">Editar</a>
                <a href="deletar.php?id=<?= $p['id'] ?>" onclick="return confirm('Excluir?')">Excluir</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
