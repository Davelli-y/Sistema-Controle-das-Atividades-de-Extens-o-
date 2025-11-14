<?php
require_once 'conexao.php';
require_once 'verificaSessao.php';

if (!eh_professor()) {
    flash_set("Apenas professores podem cadastrar iniciativas.", "danger");
    header("Location: 09_projetos.php");
    exit;
}

$flash = flash_get();

// Captura POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $id_projeto = intval($_POST['id_projeto'] ?? 0);
    $carga_horaria = intval($_POST['carga_horaria'] ?? 0);
    $data_inicio_prev = $_POST['data_inicio_prev'] ?? null;
    $data_fim_prev = $_POST['data_fim_prev'] ?? null;

    if (!$titulo || !$id_projeto || !$carga_horaria) {
        flash_set("Preencha todos os campos obrigatórios.", "warning");
        header("Location: 14_iniciativa_cadastrar.php");
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO iniciativas (id_projeto, titulo, carga_horaria, data_inicio_prev, data_fim_prev) VALUES (:id_projeto, :titulo, :carga_horaria, :data_inicio_prev, :data_fim_prev)");
    $stmt->execute([
        'id_projeto' => $id_projeto,
        'titulo' => $titulo,
        'carga_horaria' => $carga_horaria,
        'data_inicio_prev' => $data_inicio_prev,
        'data_fim_prev' => $data_fim_prev
    ]);

    flash_set("Iniciativa cadastrada com sucesso.", "success");
    header("Location: 09_projetos.php");
    exit;
}

// Buscar projetos para o select
$projetos = $pdo->query("SELECT id, titulo FROM projetos ORDER BY titulo")->fetchAll();
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Cadastrar Iniciativa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <?php if($flash): ?>
    <div class="alert alert-<?=htmlspecialchars($flash['type'])?>"><?=htmlspecialchars($flash['msg'])?></div>
  <?php endif; ?>
  <h4>Cadastrar Nova Iniciativa</h4>
  <form method="post">
    <div class="mb-2">
      <label>Projeto</label>
      <select name="id_projeto" class="form-control" required>
        <option value="">Selecione...</option>
        <?php foreach($projetos as $p): ?>
          <option value="<?=htmlspecialchars($p['id'])?>"><?=htmlspecialchars($p['titulo'])?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-2"><label>Título da Iniciativa</label><input name="titulo" class="form-control" required></div>
    <div class="mb-2"><label>Carga Horária (h)</label><input name="carga_horaria" type="number" class="form-control" required></div>
    <div class="mb-2 row">
      <div class="col"><label>Data Início Prevista</label><input type="date" name="data_inicio_prev" class="form-control"></div>
      <div class="col"><label>Data Fim Prevista</label><input type="date" name="data_fim_prev" class="form-control"></div>
    </div>
    <button class="btn btn-success w-100">Cadastrar</button>
  </form>
  <a href="09_projetos.php" class="btn btn-link mt-3">Voltar</a>
</div>
</body>
</html>
