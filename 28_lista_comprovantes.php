<?php
require_once 'conexao.php';
require_once 'verificaSessao.php';

$usuario = usuario_atual();
if(!eh_professor()){
    header('Location: index.php');
    exit;
}

$inscricao_id = $_GET['inscricao'] ?? null;
if(!$inscricao_id){
    flash_set('Inscrição inválida','warning');
    header('Location: index.php');
    exit;
}

// Busca comprovantes dessa inscrição
$stmt = $pdo->prepare("
    SELECT c.*, u.nome as aluno
    FROM comprovantes c
    JOIN estudantes_iniciativas ei ON c.id_inscricao = ei.id
    JOIN usuarios u ON ei.id_estudante = u.id
    WHERE c.id_inscricao = :id
    ORDER BY c.data_submissao DESC
");
$stmt->execute(['id'=>$inscricao_id]);
$comprovantes = $stmt->fetchAll();
?>
<!doctype html>
<html lang="pt-br">
<head><meta charset="utf-8"><title>Comprovantes</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">
<div class="container py-4">
    <h4>Comprovantes enviados</h4>
    <a href="minhas_iniciativas.php" class="btn btn-secondary mb-3">Voltar</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Aluno</th>
                <th>Arquivo</th>
                <th>Data Submissão</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach($comprovantes as $c): ?>
            <tr>
                <td><?=htmlspecialchars($c['aluno'])?></td>
                <td><a href="<?=htmlspecialchars($c['path_arquivo'])?>" target="_blank"><?=htmlspecialchars($c['nome_arquivo'])?></a></td>
                <td><?=htmlspecialchars($c['data_submissao'])?></td>
                <td><?=htmlspecialchars($c['status'])?></td>
                <td>
                    <?php if($c['status'] === 'pendente'): ?>
                        <a href="validar_comprovante.php?id=<?=$c['id']?>&acao=validar" class="btn btn-success btn-sm">Validar</a>
                        <a href="validar_comprovante.php?id=<?=$c['id']?>&acao=rejeitar" class="btn btn-danger btn-sm">Rejeitar</a>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
