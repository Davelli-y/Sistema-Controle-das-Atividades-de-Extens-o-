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
$flash = flash_get();

// Listar todos os projetos
$stmt = $pdo->query("SELECT * FROM projetos ORDER BY id DESC");
$projetos = $stmt->fetchAll();
?>
<!doctype html>
<html lang="pt-br">
<head><meta charset="utf-8"><title>Projetos de Extensão</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">
<div class="container py-4">
  <?php if($flash): ?><div class="alert alert-<?=htmlspecialchars($flash['type'])?>"><?=htmlspecialchars($flash['msg'])?></div><?php endif; ?>
  <h4>Projetos de Extensão (Professor: <?=htmlspecialchars($usuario['nome'])?>)</h4>
  <a href="20_projeto_dados.php?crud=I" class="btn btn-success mb-3">Incluir Novo Projeto</a>
  <?php if($projetos): ?>
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>ID</th>
          <th>Título</th>
          <th>Temática</th>
          <th>Carga Horária Total</th>
          <th colspan="2">Ações</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach($projetos as $p): ?>
        <tr>
          <td><?=htmlspecialchars($p['id'])?></td>
          <td><?=htmlspecialchars($p['titulo'])?></td>
          <td><?=htmlspecialchars($p['tematica'])?></td>
          <td><?=htmlspecialchars($p['carga_horaria_total'])?>h</td>
          <td>
            <a href="20_projeto_dados.php?crud=A&id=<?=htmlspecialchars($p['id'])?>" class="btn btn-primary btn-sm">Alterar</a>
          </td>
          <td>
            <a href="20_projeto_dados.php?crud=E&id=<?=htmlspecialchars($p['id'])?>" class="btn btn-danger btn-sm">Excluir</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  <?php else: ?>
    <div class="alert alert-info">Nenhum projeto cadastrado ainda.</div>
  <?php endif; ?>
  <a href="index.php" class="btn btn-secondary mt-3">Voltar ao Painel</a>
</div>
</body>
</html>
