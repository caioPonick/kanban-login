<?php
session_start();
require_once '../db/conexao.php';

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nomeUsuario'] ?? '');
    $email = trim($_POST['emailUsuario'] ?? '');
    $senha = trim($_POST['senhaUsuario'] ?? '');
    if ($nome && $email && $senha) {
        $sql = "INSERT INTO usuario (nomeUsuario, emailUsuario, senhaUsuario) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('sss', $nome, $email, $senha);
        if ($stmt->execute()) {
            header('Location: login.php?cadastro=ok');
            exit;
        } else {
            $erro = 'Erro ao cadastrar usuário.';
        }
    } else {
        $erro = 'Todos os campos são obrigatórios.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Usuário</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
    <h1>Cadastro de Usuário</h1>
    <?php if ($erro) echo "<div class='error'>$erro</div>"; ?>
    <form method="post">
        <label>Nome:</label>
        <input type="text" name="nomeUsuario" required>
        <label>E-mail:</label>
        <input type="email" name="emailUsuario" required>
        <label>Senha:</label>
        <input type="password" name="senhaUsuario" required>
        <button type="submit">Cadastrar</button>
    </form>
    <a href="login.php">Já possui conta? Login</a>
</div>
</body>
</html>
