<?php
session_start();
require 'config.php';

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $stmt = $conn->prepare('SELECT id, senha FROM usuarios WHERE username = ?');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $hash);
        $stmt->fetch();
        if (password_verify($password, $hash)) {
            $_SESSION['usuario_id'] = $id;
            $_SESSION['usuario_nome'] = $username;
            header('Location: dashboard.php');
            exit;
        } else {
            $erro = 'Usuário ou senha inválidos!';
        }
    } else {
        $erro = 'Usuário ou senha inválidos!';
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Clínica Médica</title>
    <style>
        body { font-family: Arial; background: #f0f0f0; }
        .login-box { background: #fff; padding: 30px; margin: 100px auto; width: 300px; border-radius: 8px; box-shadow: 0 0 10px #ccc; }
        input { width: 100%; padding: 8px; margin: 8px 0; }
        .erro { color: red; }
    </style>
</head>
<body>
<div class="login-box">
    <h2>Login Clínica</h2>
    <?php if ($erro) echo '<div class="erro">'.$erro.'</div>'; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Usuário" required autofocus>
        <input type="password" name="password" placeholder="Senha" required>
        <input type="submit" value="Entrar">
    </form>
</div>
</body>
</html>
