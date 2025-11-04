<?php
session_start();
require_once '../db/conexao.php';
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}
// Atualização, exclusão e edição de tarefas
if (isset($_POST['editar'])) {
    $id = $_POST['idtarefa'];
    $prioridade = $_POST['prioridade'];
    $status = $_POST['status'];
    $sql = "UPDATE tarefa SET prioridade=?, status=? WHERE idtarefa=? AND usuario_idtarefa=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ssii', $prioridade, $status, $id, $_SESSION['usuario_id']);
    $stmt->execute();
}
if (isset($_POST['excluir'])) {
    $id = $_POST['idtarefa'];
    $sql = "DELETE FROM tarefa WHERE idtarefa=? AND usuario_idtarefa=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ii', $id, $_SESSION['usuario_id']);
    $stmt->execute();
}
// Buscar tarefas do usuário
$sql = "SELECT * FROM tarefa WHERE usuario_idtarefa=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $_SESSION['usuario_id']);
$stmt->execute();
$result = $stmt->get_result();
$tarefas = ['a fazer'=>[], 'fazendo'=>[], 'feito'=>[]];
while ($row = $result->fetch_assoc()) {
    $tarefas[$row['status']][] = $row;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Tarefas</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1>Kanban de Tarefas</h1>
        <div style="display: flex; align-items: center;">
            <a class="logout" href="logout.php" style="background: #dc3545; color: #fff; padding: 10px 18px; border-radius: 4px; text-decoration: none; margin-top=10px; margin-right: 10px; font-weight: bold;">Logout</a>
            <a href="cadastro_tarefa.php" style="background: #28a745; color: #fff; padding: 10px 18px; border-radius: 4px; text-decoration: none; font-weight: bold;">Cadastrar Nova Tarefa</a>
        </div>
    </div>
    <div class="kanban">
        <?php foreach(['a fazer','fazendo','feito'] as $status): ?>
        <div class="kanban-column">
            <h2><?= ucfirst($status) ?></h2>
            <?php foreach($tarefas[$status] as $tarefa): ?>
            <div class="task">
                <strong><?= htmlspecialchars($tarefa['descricaoTarefa']) ?></strong><br>
                Setor: <?= htmlspecialchars($tarefa['setor']) ?><br>
                Prioridade: <?= htmlspecialchars($tarefa['prioridade']) ?><br>
                Data: <?= htmlspecialchars($tarefa['data']) ?><br>
                <form method="post" style="margin-top:8px;">
                    <input type="hidden" name="idtarefa" value="<?= $tarefa['idtarefa'] ?>">
                    <select name="prioridade">
                        <option value="baixa" <?= $tarefa['prioridade']=='baixa'?'selected':'' ?>>Baixa</option>
                        <option value="media" <?= $tarefa['prioridade']=='media'?'selected':'' ?>>Média</option>
                        <option value="alta" <?= $tarefa['prioridade']=='alta'?'selected':'' ?>>Alta</option>
                    </select>
                    <select name="status">
                        <option value="a fazer" <?= $tarefa['status']=='a fazer'?'selected':'' ?>>A fazer</option>
                        <option value="fazendo" <?= $tarefa['status']=='fazendo'?'selected':'' ?>>Fazendo</option>
                        <option value="feito" <?= $tarefa['status']=='feito'?'selected':'' ?>>Feito</option>
                    </select>
                    <button type="submit" name="editar">Atualizar</button>
                    <button type="submit" name="excluir" onclick="return confirm('Excluir tarefa?')">Excluir</button>
                </form>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>
