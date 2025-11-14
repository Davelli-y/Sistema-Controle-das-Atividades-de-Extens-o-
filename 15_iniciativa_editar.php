<?php
require_once 'conexao.php';
require_once 'verificaSessao.php';

if (!eh_professor()) {
    flash_set("Apenas professores podem gerenciar iniciativas.", "danger");
    header("Location: 09_projetos.php");
    exit;
}

$flash = flash_get();
$id = intval($_GET['id'] ?? 0);
$acao = $_GET['acao'] ?? 'editar';

if (!$id) {
    flash_set("Iniciativa inválida.", "danger");
    header("Location: 09_projetos.php");
    exit;
}

// Buscar dados da iniciativa
$stmt = $pdo->prepare("SELECT * FROM iniciativas WHERE id = :id");
$stmt->execute(['id' => $id]);
$ini = $stmt->fetch();

if (!$ini) {
    flash_set("Iniciativa não encontrada.", "danger");
    header("Location: 09_projetos.php");
    exit;
}

// Processar POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($acao === 'editar') {
        $titulo = trim($_POST['titulo'] ?? '');
        $carga_horaria = intval($_POST['carga_horaria'] ?? 0);
        $data_inicio_prev = $_POST['data_inicio_prev'] ?? null;
        $data_fim_prev = $_POST['data_fim_prev'] ?? null;

        if (!$titulo || !$carga_horaria) {
            flash_set("Preencha todos os campos obrigatórios.", "warning");
            header("Location: 15_iniciativa_editar.php?id=$id&acao=editar");
            exit;
        }

        $stmt = $pdo->prepare("UPDATE iniciativas SET titulo=:titulo, carga_horaria=:carga_horaria, data_inicio_prev=:data_inicio_prev, data_fim_prev=:data_fim_prev WHERE id=:id");
        $stmt->execute([
            'titulo' => $titulo,
            'carga_horaria' => $carga_horaria,
            'data_inicio_prev' => $data_inicio_prev,
            'data_fim_prev' => $data_fim_prev,
            'id' => $id
        ]);

        flash_set("Iniciativa atualizada com sucesso.", "success");
        header("Location: 09_projetos.php");
        exit;
    } elseif ($acao === 'excluir') {
        $stmt = $pdo->prepare("DELETE FROM iniciativas WHERE id=:id");
        $stmt->execute(['id'=>$id]);
        flash_set("Iniciativa excluída.", "success");
        header("Location: 09_projetos.php");
        exit;
    }
}

// Buscar projetos para o select
$projetos = $pdo->query("SELECT id, titulo FROM projetos ORDER BY titulo")->fetchAll();
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title><?=($acao==='editar')?'Editar':'Excluir'?> Iniciativa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <?php if($flash): ?>
    <div class="alert alert-<?=htmlspecialchars($flash['type'])?>"><?=htmlspecialchars($flash['msg'])?></div>
  <?php endif; ?>
  <h4><?=($acao==='editar')?'Editar':'Excluir'?> Iniciativa</h4>
  <form method="post">
    <div class="mb-2">
      <label>Projeto</label>
      <select name="id_projeto" class="form-control" disabled>
        <?php foreach($projetos as $p): ?>
          <option value="<?=htmlspecialchars($p['id'])?>" <?=($p['id']==$ini['id_projeto']?'selected':'')?>>
            <?=htmlspecialchars($p['titulo'])?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-2"><label>Título da Iniciativa</label>
        <input name="titulo" class="form-control" value="<?=htmlspecialchars($ini['titulo'])?>" <?=($acao==='excluir'?'readonly':'')?> required></div>
    <div class="mb-2"><label>Carga Horária (h)</label>
        <input name="carga_horaria" type="number" class="form-control" value="<?=htmlspecialchars($ini['carga_horaria'])?>" <?=($acao==='excluir'?'readonly':'')?> required></div>
    <div class="mb-2 row">
      <div class="col"><label>Data Início Prevista</label>
          <input type="date" name="data_inicio_prev" class="form-control" value="<?=htmlspecialchars($ini['data_inicio_prev'])?>" <?=($acao==='excluir'?'readonly':'')?>></div>
      <div class="col"><label>Data Fim Prevista</label>
          <input type="date" name="data_fim_prev" class="form-control" value="<?=htmlspecialchars($ini['data_fim_prev'])?>" <?=($acao==='excluir'?'readonly':'')?>></div>
    </div>
    <button class="btn btn-<?=($acao==='editar')?'success':'danger'?> w-100"><?=($acao==='editar')?'Atualizar':'Excluir'?></button>
  </form>
  <a href="09_projetos.php" class="btn btn-link mt-3">Voltar</a>
</div>
</body>
</html>
