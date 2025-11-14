<?php
require_once 'conexao.php';
require_once 'verificaSessao.php';

if(!eh_professor()){
    header('Location: index.php');
    exit;
}

$flash = flash_get();
$usuario = usuario_atual();

$id_iniciativa = $_GET['id_iniciativa'] ?? 0;
if(!$id_iniciativa){
    flash_set('Iniciativa inválida','danger');
    header('Location: 31_iniciativas_relatorios.php');
    exit;
}

// Consulta todos os comprovantes da iniciativa
$sql = "
SELECT c.id, c.nome_arquivo, c.status, u.nome AS aluno, u.ra
FROM comprovantes c
JOIN estudantes_iniciativas ei ON ei.id = c.id_inscricao
JOIN usuarios u ON u.id = ei.id_estudante
WHERE ei.id_iniciativa = :id
ORDER BY c.data_submissao DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute(['id'=>$id_iniciativa]);
$comprovantes = $stmt->fetchAll();
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Comprovantes da Iniciativa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <?php if($flash): ?><div class="alert alert-<?=htmlspecialchars($flash['type'])?>"><?=htmlspecialchars($flash['msg'])?></div><?php endif; ?>
  <h4>Comprovantes da Iniciativa</h4>
  <a href="31_iniciativas_relatorios.php" class="btn btn-secondary mb-3">Voltar</a>
  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>Aluno</th>
        <th>RA</th>
        <th>Arquivo</th>
        <th>Status</th>
        <th>Ações</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($comprovantes as $c): ?>
        <tr>
          <td><?=htmlspecialchars($c['aluno'])?></td>
          <td><?=htmlspecialchars($c['ra'])?></td>
          <td><a href="<?=htmlspecialchars($c['nome_arquivo'])?>" target="_blank"><?=htmlspecialchars($c['nome_arquivo'])?></a></td>
          <td><?=htmlspecialchars($c['status'])?></td>
          <td>
            <?php if($c['status'] === 'pendente'): ?>
              <a href="33_validar_comprovante.php?id=<?=htmlspecialchars($c['id'])?>&acao=validar" class="btn btn-sm btn-success">Validar</a>
              <a href="33_validar_comprovante.php?id=<?=htmlspecialchars($c['id'])?>&acao=rejeitar" class="btn btn-sm btn-danger">Rejeitar</a>
            <?php else: ?>
              <span class="text-muted">Já <?=htmlspecialchars($c['status'])?></span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>
