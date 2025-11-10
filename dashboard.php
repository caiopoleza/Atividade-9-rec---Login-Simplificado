<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Clínica Médica</title>
    <style>
        body { font-family: Arial; background: #e8f5e9; }
        .box { background: #fff; padding: 30px; margin: 100px auto; width: 400px; border-radius: 8px; box-shadow: 0 0 10px #ccc; }
        a { color: #d32f2f; text-decoration: none; }
    </style>
</head>
<body>
<div class="box">
    <h2>Bem-vindo, <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?>!</h2>
    <p>Você está logado no sistema da Clínica Médica.</p>
    <a href="logout.php">Sair</a>
</div>
</body>
</html>
