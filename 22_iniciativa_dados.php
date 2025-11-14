<?php
require_once 'conexao.php';
require_once 'verificaSessao.php';

if(!eh_professor()){ 
    flash_set('Acesso negado','danger'); 
    header('Location: index.php'); 
    exit; 
}

$crud = $_GET['crud'] ?? 'I';
$id = $_GET['id'] ?? null;
$id_projeto = $_GET['projeto'] ?? null;

if($crud !== 'I' && $id){
    $stmt = $pdo->prepare("SELECT * FROM iniciativas WHERE id=:id");
    $stmt->execute(['id'=>$id]);
    $ini = $stmt->fetch();
} else {
    $ini = [
        'titulo'=>'',
        'carga_horaria'=>0,
        'id_projeto'=>$id_projeto,
        'data_inicio_prev'=>'',
        'data_fim_prev'=>'',
        'data_inicio_efet'=>'',
        'data_fim_efet'=>''
    ];
}

$botao = $crud==='I' ? 'Incluir' : ($crud==='A' ? 'Alterar' : 'Excluir');
?>
<!doctype html>
<html lang="pt-br">
<head><meta charset="utf-8"><title>Dados da Iniciativa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">
<div class="container py-4">
    <h4><?=htmlspecialchars($botao)?> Iniciativa</h4>
    <form action="23_iniciativa_crud.php" method="post">
        <input type="hidden" name="crud" value="<?=$crud?>">
        <input type="hidden" name="id" value="<?=$id?>">
        <div class="mb-2">
            <label>Projeto</label>
            <select name="id_projeto" class="form-select" required <?=($crud==='E')?'disabled':''?>>
                <?php
                $stmt = $pdo->query("SELECT id, titulo FROM projetos ORDER BY titulo");
                foreach($stmt->fetchAll() as $p){
                    $sel = $p['id']==$ini['id_projeto']?'selected':'';
                    echo "<option value='{$p['id']}' $sel>".htmlspecialchars($p['titulo'])."</option>";
                }
                ?>
            </select>
        </div>
        <div class="mb-2"><label>Título</label><input name="titulo" class="form-control" value="<?=htmlspecialchars($ini['titulo'])?>" <?=($crud==='E')?'readonly':''?> required></div>
        <div class="mb-2"><label>Carga Horária</label><input type="number" name="carga_horaria" class="form-control" value="<?=htmlspecialchars($ini['carga_horaria'])?>" <?=($crud==='E')?'readonly':''?> required></div>
        <div class="mb-2"><label>Data Início Prevista</label><input type="date" name="data_inicio_prev" class="form-control" value="<?=$ini['data_inicio_prev']?>" <?=($crud==='E')?'readonly':''?>></div>
        <div class="mb-2"><label>Data Fim Prevista</label><input type="date" name="data_fim_prev" class="form-control" value="<?=$ini['data_fim_prev']?>" <?=($crud==='E')?'readonly':''?>></div>
        <div class="mb-2"><label>Data Início Efetiva</label><input type="date" name="data_inicio_efet" class="form-control" value="<?=$ini['data_inicio_efet']?>" <?=($crud==='E')?'readonly':''?>></div>
        <div class="mb-2"><label>Data Fim Efetiva</label><input type="date" name="data_fim_efet" class="form-control" value="<?=$ini['data_fim_efet']?>" <?=($crud==='E')?'readonly':''?>></div>
        <button class="btn btn-primary"><?=$botao?></button>
        <a href="24_iniciativas.php" class="btn btn-secondary">Voltar</a>
    </form>
</div>
</body>
</html>
