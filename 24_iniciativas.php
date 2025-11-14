<?php
require_once 'conexao.php';
require_once 'verificaSessao.php';

if(!eh_professor()){ 
    flash_set('Acesso negado','danger'); 
    header('Location: index.php'); 
    exit; 
}

$flash = flash_get();

// Buscar todas as iniciativas com info do projeto
$stmt = $pdo->query("SELECT i.*, p.titulo AS projeto_titulo FROM iniciativas i 
                     JOIN projetos p ON i.id_projeto = p.id ORDER BY p.titulo, i.titulo");
$iniciativas = $stmt->fetchAll();
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Iniciativas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <?php if($flash): ?>
        <div class="alert alert-<?=htmlspecialchars($flash['type'])?>">
            <?=htmlspecialchars($flash['msg'])?>
        </div>
    <?php endif; ?>

    <h4>Gerenciar Iniciativas</h4>
    <a href="23_iniciativa_dados.php?crud=I" class="btn btn-success mb-3">Nova Iniciativa</a>
    <a href="22_projetos.php" class="btn btn-secondary mb-3">Voltar aos Projetos</a>

    <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>ID</th>
                <th>Projeto</th>
                <th>Título</th>
                <th>Carga Horária</th>
                <th>Data Início Prevista</th>
                <th>Data Fim Prevista</th>
                <th>Data Início Efetiva</th>
                <th>Data Fim Efetiva</th>
                <th colspan="2">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!$iniciativas): ?>
                <tr><td colspan="10" class="text-center">Nenhuma iniciativa cadastrada.</td></tr>
            <?php else: foreach($iniciativas as $i): ?>
                <tr>
                    <td><?=htmlspecialchars($i['id'])?></td>
                    <td><?=htmlspecialchars($i['projeto_titulo'])?></td>
                    <td><?=htmlspecialchars($i['titulo'])?></td>
                    <td><?=htmlspecialchars($i['carga_horaria'])?>h</td>
                    <td><?=htmlspecialchars($i['data_inicio_prev'])?></td>
                    <td><?=htmlspecialchars($i['data_fim_prev'])?></td>
                    <td><?=htmlspecialchars($i['data_inicio_efet'])?></td>
                    <td><?=htmlspecialchars($i['data_fim_efet'])?></td>
                    <td><a href="23_iniciativa_dados.php?crud=A&id=<?=htmlspecialchars($i['id'])?>" class="btn btn-warning btn-sm">Alterar</a></td>
                    <td><a href="23_iniciativa_dados.php?crud=E&id=<?=htmlspecialchars($i['id'])?>" class="btn btn-danger btn-sm" onclick="return confirm('Confirma exclusão?')">Excluir</a></td>
                </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
