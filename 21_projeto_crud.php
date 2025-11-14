<?php
require_once 'conexao.php';
require_once 'verificaSessao.php';

if(!eh_professor()){ 
    flash_set('Acesso negado','danger'); 
    header('Location: index.php'); 
    exit; 
}

$crud = $_POST['crud'] ?? 'I';
$id = $_POST['id'] ?? null;
$titulo = trim($_POST['titulo'] ?? '');
$tematica = trim($_POST['tematica'] ?? '');
$descricao = trim($_POST['descricao'] ?? '');
$objetivos = trim($_POST['objetivos'] ?? '');
$publico_alvo = trim($_POST['publico_alvo'] ?? '');
$carga_horaria_total = intval($_POST['carga_horaria_total'] ?? 0);

try {
    if($crud === 'I'){
        $stmt = $pdo->prepare("INSERT INTO projetos (titulo, tematica, descricao, objetivos, publico_alvo, carga_horaria_total) VALUES (:titulo,:tematica,:descricao,:objetivos,:publico_alvo,:carga)");
        $stmt->execute([
            'titulo'=>$titulo,
            'tematica'=>$tematica,
            'descricao'=>$descricao,
            'objetivos'=>$objetivos,
            'publico_alvo'=>$publico_alvo,
            'carga'=>$carga_horaria_total
        ]);
        flash_set('Projeto incluído com sucesso','success');
    } elseif($crud === 'A' && $id){
        $stmt = $pdo->prepare("UPDATE projetos SET titulo=:titulo, tematica=:tematica, descricao=:descricao, objetivos=:objetivos, publico_alvo=:publico_alvo, carga_horaria_total=:carga WHERE id=:id");
        $stmt->execute([
            'titulo'=>$titulo,
            'tematica'=>$tematica,
            'descricao'=>$descricao,
            'objetivos'=>$objetivos,
            'publico_alvo'=>$publico_alvo,
            'carga'=>$carga_horaria_total,
            'id'=>$id
        ]);
        flash_set('Projeto alterado com sucesso','success');
    } elseif($crud === 'E' && $id){
        // Primeiro remover relacionamentos (ex: iniciativas)
        $pdo->prepare("DELETE FROM iniciativas WHERE id_projeto=:id")->execute(['id'=>$id]);
        $pdo->prepare("DELETE FROM projetos_responsaveis WHERE id_projeto=:id")->execute(['id'=>$id]);
        $stmt = $pdo->prepare("DELETE FROM projetos WHERE id=:id");
        $stmt->execute(['id'=>$id]);
        flash_set('Projeto excluído com sucesso','success');
    } else {
        flash_set('Ação inválida','danger');
    }
} catch(PDOException $e){
    flash_set('Erro: '.$e->getMessage(),'danger');
}

header('Location: 19_projetos.php');
exit;
