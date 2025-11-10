<?php
require 'config.php';

$username = 'admin';
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare('INSERT INTO usuarios (username, senha) VALUES (?, ?)');
$stmt->bind_param('ss', $username, $hash);
if ($stmt->execute()) {
    echo 'Usuário criado com sucesso!';
} else {
    echo 'Erro ao criar usuário: ' . $stmt->error;
}
$stmt->close();
$conn->close();
?>
