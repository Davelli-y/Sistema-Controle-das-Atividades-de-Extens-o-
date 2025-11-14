<?php
require_once 'conexao.php';
require_once 'verificaSessao.php';

if(!eh_professor()){
    header('Location: index.php');
    exit;
}

$flash = flash_get();
$usuario = usuario_atual();

// Consulta projetos com número de iniciativas e número de estudantes
$sql = "
SELECT p.id, p.titulo, COUNT(DISTINCT i.id) AS qtd_iniciativas, COUNT(DISTINCT ei.id_estudante) AS qtd_alunos
FROM projetos p
LEFT JOIN iniciativas i ON i.id_projeto = p.id
LEFT JOIN estudantes_iniciativas ei ON ei.id_iniciativa = i.id
GROUP BY p.id
ORDER BY p.titulo
";

$stmt = $pdo->query($sql);
$projetos = $stmt->fetchAll();
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Relatórios de Projetos</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <?php if($flash): ?><div class="alert alert-<?=htmlspecialchars($flash['type'])?>"><?=htmlspecialchars($flash['msg'])?></div><?php endif; ?>
  <h4>Relatórios de Projetos</h4>
  <a href="projetos.php" class="btn btn-secondary mb-3">Voltar</a>
  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>Projeto</th>
        <th>Qtd Iniciativas</th>
        <th>Qtd Alunos Participantes</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($projetos as $p): ?>
        <tr>
          <td><?=htmlspecialchars($p['titulo'])?></td>
          <td><?=htmlspecialchars($p['qtd_iniciativas'])?></td>
          <td><?=htmlspecialchars($p['qtd_alunos'])?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>
