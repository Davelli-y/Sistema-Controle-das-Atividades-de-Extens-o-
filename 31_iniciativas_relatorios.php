<?php
require_once 'conexao.php';
require_once 'verificaSessao.php';

if(!eh_professor()){
    header('Location: index.php');
    exit;
}

$flash = flash_get();
$usuario = usuario_atual();

// Consulta iniciativas com projeto e quantidade de alunos inscritos
$sql = "
SELECT i.id, i.titulo AS iniciativa, p.titulo AS projeto, COUNT(ei.id_estudante) AS qtd_alunos
FROM iniciativas i
JOIN projetos p ON i.id_projeto = p.id
LEFT JOIN estudantes_iniciativas ei ON ei.id_iniciativa = i.id
GROUP BY i.id
ORDER BY p.titulo, i.titulo
";

$stmt = $pdo->query($sql);
$iniciativas = $stmt->fetchAll();
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Relatórios de Iniciativas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <?php if($flash): ?><div class="alert alert-<?=htmlspecialchars($flash['type'])?>"><?=htmlspecialchars($flash['msg'])?></div><?php endif; ?>
  <h4>Relatórios de Iniciativas</h4>
  <a href="projetos.php" class="btn btn-secondary mb-3">Voltar</a>
  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>Projeto</th>
        <th>Iniciativa</th>
        <th>Qtd Alunos</th>
        <th>Ações</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($iniciativas as $i): ?>
        <tr>
          <td><?=htmlspecialchars($i['projeto'])?></td>
          <td><?=htmlspecialchars($i['iniciativa'])?></td>
          <td><?=htmlspecialchars($i['qtd_alunos'])?></td>
          <td>
            <a href="32_comprovantes_relatorio.php?id_iniciativa=<?=htmlspecialchars($i['id'])?>" class="btn btn-sm btn-outline-primary">Ver Comprovantes</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>
