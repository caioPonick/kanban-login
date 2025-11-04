<?php
session_start();
require_once '../db/conexao.php';
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}
$erro = '';
$sucesso = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $descricao = trim($_POST['descricaoTarefa'] ?? '');
    $setor = trim($_POST['setor'] ?? '');
    $prioridade = $_POST['prioridade'] ?? '';
    $data = $_POST['data'] ?? '';
    if ($descricao && $setor && $prioridade && $data) {
        $sql = "INSERT INTO tarefa (usuario_idtarefa, descricaoTarefa, setor, prioridade, data, status) VALUES (?, ?, ?, ?, ?, 'a fazer')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('issss', $_SESSION['usuario_id'], $descricao, $setor, $prioridade, $data);
        if ($stmt->execute()) {
            $sucesso = 'Tarefa cadastrada com sucesso!';
        } else {
            $erro = 'Erro ao cadastrar tarefa.';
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
    <title>Cadastro de Tarefa</title>
    <link rel="stylesheet" href="../assets/style.css">
    <script>
    function sugerirDescricao() {
        fetch('https://www.boredapi.com/api/activity/random', {cache: 'no-store'})
            .then(response => {
                if (!response.ok) throw new Error('Erro na resposta');
                return response.json();
            })
            .then(data => {
                var atividade = data.activity || (data[0] && data[0].activity);
                if (atividade) {
                    document.getElementById('descricaoTarefa').value = atividade;
                    document.getElementById('sugestao').innerText = 'Sugestão: ' + atividade;
                } else {
                    document.getElementById('sugestao').innerText = 'Não foi possível obter sugestão.';
                }
            })
            .catch(() => {
                document.getElementById('sugestao').innerText = 'Não foi possível obter sugestão.';
            });
    }
    </script>
</head>
<body>
<div class="container">
    <h1>Cadastro de Tarefa</h1>
    <?php if ($erro) echo "<div class='error'>$erro</div>"; ?>
    <?php if ($sucesso) echo "<div class='success'>$sucesso</div>"; ?>
    <form method="post">
        <label>Descrição:</label>
        <div style="display: flex; gap: 10px; align-items: center;">
            <input type="text" name="descricaoTarefa" id="descricaoTarefa" required style="flex:1;">
            <button type="button" onclick="sugerirDescricao()" style="background: #ffc107; color: #333; border: none; padding: 8px 14px; border-radius: 4px; font-weight: bold; cursor: pointer;">Sugestão automática</button>
        </div>
        <div id="sugestao" style="margin: 8px 0; color: #007bff; font-style: italic;"></div>
        <label>Setor:</label>
        <input type="text" name="setor" id="setor" required>
        <label>Prioridade:</label>
        <select name="prioridade" required>
            <option value="">Selecione</option>
            <option value="baixa">Baixa</option>
            <option value="media">Média</option>
            <option value="alta">Alta</option>
        </select>
        <label>Data:</label>
        <input type="date" name="data" required>
        <button type="submit">Cadastrar Tarefa</button>
    </form>
    <a href="gerenciar_tarefas.php" style="display: inline-block; margin-top: 18px; background: #007bff; color: #fff; padding: 10px 18px; border-radius: 4px; text-decoration: none; font-weight: bold;">← Voltar ao Kanban</a>
</div>
</body>
</html>
