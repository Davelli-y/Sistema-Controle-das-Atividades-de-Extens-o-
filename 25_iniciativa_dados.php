<?php
require_once 'conexao.php';
require_once 'verificaSessao.php';

if(!eh_professor()){ 
    flash_set('Acesso negado','danger'); 
    header('Location: index.php'); 
    exit; 
}

$flash = flash_get();
$crud = $_GET['crud'] ?? 'I'; // I = incluir, A = alterar, E = excluir
$id = $_GET['id'] ?? null;

$titulo = $carga_horaria = $id_projeto = '';
$data_inicio_prev = $data_fim_prev = $data_inicio_efet = $data_fim_efet = '';

if($crud !== 'I'){
    $stmt = $pdo->prepare("SELECT * FROM iniciativas WHERE id = :id");
    $stmt->execute(['id'=>$id]);
    $iniciativa = $stmt->fetch();
    if($iniciativa){
        $titulo = $iniciativa['titulo'];
        $carga_horaria = $iniciativa['carga_horaria'];
        $id_projeto = $iniciativa['id_projeto'];
        $data_inicio_prev = $iniciativa['data_inicio_prev'];
        $data_fim_prev = $iniciativa['data_fim_prev'];
        $data_inicio_efet = $iniciativa['data_inicio_efet'];
        $data_fim_efet = $iniciativa['data_fim_efet'];
    }
}

// Lista de projetos para selecionar
$projetos = $pdo->query("SELECT id, titulo FROM projetos ORDER BY titulo")->fetchAll();
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Dados da Iniciativa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <?php if($flash): ?>
        <div class="alert alert-<?=htmlspecialchars($flash['type'])?>">
            <?=htmlspecialchars($flash['msg'])?>
        </div>
    <?php endif; ?>

    <h4><?=($crud=='I')?'Nova Iniciativa':($crud=='A'?'Alterar Iniciativa':'Excluir Iniciativa')?></h4>
    <form action="26_iniciativa_crud.php?crud=<?=$crud?>" method="post">
        <input type="hidden" name="id" value="<?=htmlspecialchars($id)?>">

        <div class="mb-2">
            <label>Projeto</label>
            <select name="id_projeto" class="form-control" <?=($crud=='E')?'disabled':''?> required>
                <option value="">Selecione</option>
                <?php foreach($projetos as $p): ?>
                    <option value="<?=htmlspecialchars($p['id'])?>" <?=($id_projeto==$p['id'])?'selected':''?>><?=htmlspecialchars($p['titulo'])?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-2"><label>Título</label>
            <input name="titulo" class="form-control" value="<?=htmlspecialchars($titulo)?>" <?=($crud=='E')?'readonly':''?> required>
        </div>
        <div class="mb-2"><label>Carga Horária</label>
            <input name="carga_horaria" type="number" class="form-control" value="<?=htmlspecialchars($carga_horaria)?>" <?=($crud=='E')?'readonly':''?> required>
        </div>
        <div class="mb-2"><label>Data Início Prevista</label>
            <input name="data_inicio_prev" type="date" class="form-control" value="<?=htmlspecialchars($data_inicio_prev)?>" <?=($crud=='E')?'readonly':''?>>
        </div>
        <div class="mb-2"><label>Data Fim Prevista</label>
            <input name="data_fim_prev" type="date" class="form-control" value="<?=htmlspecialchars($data_fim_prev)?>" <?=($crud=='E')?'readonly':''?>>
        </div>
        <div class="mb-2"><label>Data Início Efetiva</label>
            <input name="data_inicio_efet" type="date" class="form-control" value="<?=htmlspecialchars($data_inicio_efet)?>" <?=($crud=='E')?'readonly':''?>>
        </div>
        <div class="mb-2"><label>Data Fim Efetiva</label>
            <input name="data_fim_efet" type="date" class="form-control" value="<?=htmlspecialchars($data_fim_efet)?>" <?=($crud=='E')?'readonly':''?>>
        </div>

        <button class="btn btn-<?=($crud=='I')?'success':($crud=='A'?'warning':'danger')?> w-100">
            <?=($crud=='I')?'Incluir':($crud=='A'?'Alterar':'Excluir')?>
        </button>
        <a href="24_iniciativas.php" class="btn btn-secondary mt-2 w-100">Voltar</a>
    </form>
</div>
</body>
</html>
