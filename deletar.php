<?php
require "conexao.php";

// DELETE: apaga o produto com o id que veio na URL
$id = $_GET['id'];
$stmt = $conn->prepare("DELETE FROM produtos WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: index.php");
?>
