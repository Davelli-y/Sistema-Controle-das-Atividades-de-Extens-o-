<?php
require_once 'conexao.php';
require_once 'verificaSessao.php';

// Apenas professores podem acessar
if(!eh_professor()){ 
    flash_set('Acesso negado','danger'); 
    header('Location: index.php'); 
    exit; 
}

$usuario = usuario_atual();
$inscricao_id = $_GET['inscricao'] ?? null;
if(!$inscricao_id){
    flash_set('Inscrição inválida','warning');
    header('Location: 15_minhas_iniciativas.php');
    exit;
}

// Buscar comprovantes
$stmt = $pdo->prepare("
    SELECT c.*, ei.id_estudante, u.nome AS aluno, i.titulo AS iniciativa, p.titulo AS projeto
    FROM comprovantes c
    JOIN estudantes_iniciativas ei ON c.id_inscricao = ei.id
    JOIN usuarios u ON ei.id_estudante = u.id
    JOIN iniciativas i ON ei.id_iniciativa = i.id
    JOIN projetos p ON i.id_projeto = p.id
    WHERE c.id_inscricao = :inscricao
    ORDER BY c.data_submissao DESC
");
$stmt->execute(['inscricao'=>$inscricao_id]);
$comprovantes = $stmt->fetchAll();

// Processar validação
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $id = $_POST['id'];
    $acao = $_POST['acao']; // 'validar' ou 'rejeitar'
    if(in_array($acao,['validar','rejeitar'])){
        $novo_status = $acao === 'validar' ? 'validado' : 'rejeitado';
        $stmt2 = $pdo->prepare("UPDATE comprovantes SET status=:status, id_professor_validou=:prof WHERE id=:id");
        $stmt2->execute([
            'status'=>$novo_status,
            'prof'=>$usuario['id'],
            'id'=>$id
        ]);
        flash_set('Comprovante atualizado','success');
        header("Location: 18_lista_comprovantes.php?inscricao=$inscricao_id");
        exit;
    }
}
?>
<!doctype html>
<html lang="pt-br">
<head><meta charset="utf-8"><title>Comprovantes</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">
<div class="container py-4">
  <h4>Comprovantes da inscrição #<?=htmlspecialchars($inscricao_id)?></h4>
  <a href="16_minhas_iniciativas.php" class="btn btn-secondary mb-3">Voltar</a>
  <?php if($comprovantes): ?>
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>Aluno</th>
          <th>Projeto</th>
          <th>Iniciativa</th>
          <th>Arquivo</th>
          <th>Status</th>
          <th>Ação</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach($comprovantes as $c): ?>
        <tr>
          <td><?=htmlspecialchars($c['aluno'])?></td>
          <td><?=htmlspecialchars($c['projeto'])?></td>
          <td><?=htmlspecialchars($c['iniciativa'])?></td>
          <td><a href="<?=htmlspecialchars($c['path_arquivo'])?>" target="_blank"><?=htmlspecialchars($c['nome_arquivo'])?></a></td>
          <td><?=htmlspecialchars($c['status'])?></td>
          <td>
            <?php if($c['status']=='pendente'): ?>
            <form method="post" class="d-flex gap-1">
              <input type="hidden" name="id" value="<?=htmlspecialchars($c['id'])?>">
              <button name="acao" value="validar" class="btn btn-success btn-sm">Validar</button>
              <button name="acao" value="rejeitar" class="btn btn-danger btn-sm">Rejeitar</button>
            </form>
            <?php else: ?>
              <em>Ação concluída</em>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  <?php else: ?>
    <div class="alert alert-info">Nenhum comprovante enviado ainda.</div>
  <?php endif; ?>
</div>
</body>
</html>
