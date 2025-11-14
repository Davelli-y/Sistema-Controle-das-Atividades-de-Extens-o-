<?php
require_once 'conexao.php';
require_once 'verificaSessao.php';

if(!eh_professor()){ 
    flash_set('Acesso negado','danger'); 
    header('Location: index.php'); 
    exit; 
}

$usuario = usuario_atual();
$flash = flash_get();

$crud = $_GET['crud'] ?? 'I'; // I=Incluir, A=Alterar, E=Excluir
$id = $_GET['id'] ?? '';

$titulo = $tematica = $descricao = $objetivos = $publico_alvo = $carga_horaria_total = '';

if($crud !== 'I' && $id){
    // Buscar dados do projeto
    $stmt = $pdo->prepare("SELECT * FROM projetos WHERE id=:id");
    $stmt->execute(['id'=>$id]);
    $projeto = $stmt->fetch();
    if(!$projeto){
        flash_set('Projeto não encontrado','danger');
        header('Location: 19_projetos.php'); exit;
    }
    $titulo = $projeto['titulo'];
    $tematica = $projeto['tematica'];
    $descricao = $projeto['descricao'];
    $objetivos = $projeto['objetivos'];
    $publico_alvo = $projeto['publico_alvo'];
    $carga_horaria_total = $projeto['carga_horaria_total'];
}

$botao = match($crud){
    'I' => 'Incluir',
    'A' => 'Alterar',
    'E' => 'Excluir',
    default => 'Salvar'
};
?>
<!doctype html>
<html lang="pt-br">
<head><meta charset="utf-8"><title>Dados do Projeto</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">
<div class="container py-4">
  <?php if($flash): ?><div class="alert alert-<?=htmlspecialchars($flash['type'])?>"><?=htmlspecialchars($flash['msg'])?></div><?php endif; ?>
  <h4>Dados do Projeto (<?=htmlspecialchars($usuario['nome'])?>)</h4>
  <form action="21_projeto_crud.php" method="post">
    <input type="hidden" name="crud" value="<?=htmlspecialchars($crud)?>">
    <input type="hidden" name="id" value="<?=htmlspecialchars($id)?>">
    <div class="mb-2"><label>Título</label><input type="text" name="titulo" class="form-control" value="<?=htmlspecialchars($titulo)?>" <?=($crud=='E')?'readonly':''?> required></div>
    <div class="mb-2"><label>Temática</label><textarea name="tematica" class="form-control" <?=($crud=='E')?'readonly':''?> required><?=htmlspecialchars($tematica)?></textarea></div>
    <div class="mb-2"><label>Descrição</label><textarea name="descricao" class="form-control" <?=($crud=='E')?'readonly':''?> required><?=htmlspecialchars($descricao)?></textarea></div>
    <div class="mb-2"><label>Objetivos</label><textarea name="objetivos" class="form-control" <?=($crud=='E')?'readonly':''?> required><?=htmlspecialchars($objetivos)?></textarea></div>
    <div class="mb-2"><label>Público Alvo</label><input type="text" name="publico_alvo" class="form-control" value="<?=htmlspecialchars($publico_alvo)?>" <?=($crud=='E')?'readonly':''?> required></div>
    <div class="mb-2"><label>Carga Horária Total</label><input type="number" name="carga_horaria_total" class="form-control" value="<?=htmlspecialchars($carga_horaria_total)?>" <?=($crud=='E')?'readonly':''?> required></div>
    <button class="btn btn-primary"><?=$botao?></button>
    <a href="19_projetos.php" class="btn btn-secondary">Voltar</a>
  </form>
</div>
</body>
</html>
