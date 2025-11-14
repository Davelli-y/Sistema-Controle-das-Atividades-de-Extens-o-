<?php
require_once 'conexao.php';
require_once 'verificaSessao.php';

if(!eh_professor()){ 
    flash_set('Acesso negado','danger'); 
    header('Location: index.php'); 
    exit; 
}

$crud = $_POST['crud'] ?? '';
$id = $_POST['id'] ?? null;
$id_projeto = $_POST['id_projeto'] ?? null;
$titulo = trim($_POST['titulo'] ?? '');
$carga_horaria = $_POST['carga_horaria'] ?? 0;
$data_inicio_prev = $_POST['data_inicio_prev'] ?? null;
$data_fim_prev = $_POST['data_fim_prev'] ?? null;
$data_inicio_efet = $_POST['data_inicio_efet'] ?? null;
$data_fim_efet = $_POST['data_fim_efet'] ?? null;

try {
    if($crud==='I'){
        $stmt = $pdo->prepare("INSERT INTO iniciativas (id_projeto,titulo,carga_horaria,data_inicio_prev,data_fim_prev,data_inicio_efet,data_fim_efet)
                               VALUES (:p,:t,:ch,:di,:df,:di2,:df2)");
        $stmt->execute([
            'p'=>$id_projeto,
            't'=>$titulo,
            'ch'=>$carga_horaria,
            'di'=>$data_inicio_prev,
            'df'=>$data_fim_prev,
            'di2'=>$data_inicio_efet,
            'df2'=>$data_fim_efet
        ]);
        flash_set('Iniciativa incluída com sucesso','success');
    } elseif($crud==='A' && $id){
        $stmt = $pdo->prepare("UPDATE iniciativas SET id_projeto=:p, titulo=:t, carga_horaria=:ch,
                               data_inicio_prev=:di, data_fim_prev=:df, data_inicio_efet=:di2, data_fim_efet=:df2
                               WHERE id=:id");
        $stmt->execute([
            'p'=>$id_projeto,
            't'=>$titulo,
            'ch'=>$carga_horaria,
            'di'=>$data_inicio_prev,
            'df'=>$data_fim_prev,
            'di2'=>$data_inicio_efet,
            'df2'=>$data_fim_efet,
            'id'=>$id
        ]);
        flash_set('Iniciativa alterada com sucesso','success');
    } elseif($crud==='E' && $id){
        $stmt = $pdo->prepare("DELETE FROM iniciativas WHERE id=:id");
        $stmt->execute(['id'=>$id]);
        flash_set('Iniciativa excluída com sucesso','success');
    }
} catch(PDOException $e){
    flash_set('Erro: '.$e->getMessage(),'danger');
}

header('Location: 24_iniciativas.php');
exit;
