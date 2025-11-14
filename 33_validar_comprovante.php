<?php
require_once 'conexao.php';
require_once 'verificaSessao.php';

if(!eh_professor()){
    header('Location: index.php');
    exit;
}

$id = $_GET['id'] ?? 0;
$acao = $_GET['acao'] ?? '';

if(!$id || !in_array($acao,['validar','rejeitar'])){
    flash_set('Ação inválida','danger');
    header('Location: 32_comprovantes_relatorio.php');
    exit;
}

$status = $acao === 'validar' ? 'validado' : 'rejeitado';
$stmt = $pdo->prepare("UPDATE comprovantes SET status = :status, id_professor_validou = :prof WHERE id = :id");
$stmt->execute(['status'=>$status,'prof'=>usuario_atual()['id'],'id'=>$id]);

flash_set("Comprovante $status com sucesso",'success');
header('Location: 32_comprovantes_relatorio.php?id_iniciativa='.$_GET['id_iniciativa']);
exit;
