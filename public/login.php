<?php
session_start();
require_once '../db/conexao.php';

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['emailUsuario'] ?? '');
    $senha = trim($_POST['senhaUsuario'] ?? '');
    if ($email && $senha) {
        $sql = "SELECT * FROM usuario WHERE emailUsuario = ? AND senhaUsuario = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ss', $email, $senha);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows === 1) {
            $usuario = $result->fetch_assoc();
            $_SESSION['usuario_id'] = $usuario['idtarefa'];
            $_SESSION['usuario_nome'] = $usuario['nomeUsuario'];
            header('Location: gerenciar_tarefas.php');
            exit;
        } else {
            $erro = 'E-mail ou senha incorretos.';
        }
    } else {
        $erro = 'Preencha todos os campos.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
    <h1>Login</h1>
    <?php if ($erro) echo "<div class='error'>$erro</div>"; ?>
    <form method="post">
        <label>E-mail:</label>
        <input type="email" name="emailUsuario" required>
        <label>Senha:</label>
        <input type="password" name="senhaUsuario" required>
        <button type="submit">Entrar</button>
    </form>
    <a href="cadastro_usuario.php">Cadastrar novo usuário</a>
</div>
</body>
</html>
