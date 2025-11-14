<?php
require_once 'conexao.php';
require_once 'verificaSessao.php';

if(!eh_professor()){
    header('Location: index.php');
    exit;
}

$id = $_GET['id'] ?? null;
$acao = $_GET['acao'] ?? null;

if(!$id || !in_array($acao,['validar','rejeitar'])){
    flash_set('Ação inválida','warning');
    header('Location: index.php');
    exit;
}

// Define o status que será gravado
$status = $acao === 'validar' ? 'validado' : 'rejeitado';
$professor_id = usuario_atual()['id'];

// Atualiza no banco
$stmt = $pdo->prepare("UPDATE comprovantes SET status = :status, id_professor_validou = :prof WHERE id = :id");
$stmt->execute([
    'status'=>$status,
    'prof'=>$professor_id,
    'id'=>$id
]);

flash_set("Comprovante {$status} com sucesso","success");

// Redireciona de volta para a lista de comprovantes da inscrição
$stmt2 = $pdo->prepare("SELECT id_inscricao FROM comprovantes WHERE id=:id");
$stmt2->execute(['id'=>$id]);
$inscricao_id = $stmt2->fetchColumn();

header("Location: 28_lista_comprovantes.php?inscricao={$inscricao_id}");
exit;
