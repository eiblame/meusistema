<?php
// Conexão com o banco de dados usando MySQLi (sem ORM)
$conn = new mysqli("localhost", "sistema", "Estoque@2026", "mercadinho");

// Se der erro na conexão, mostra a mensagem e para
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>
