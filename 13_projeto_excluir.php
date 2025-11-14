<?php
require_once 'conexao.php';
require_once 'verificaSessao.php';

if (!eh_professor()) {
    flash_set("Apenas professores podem excluir projetos.", "danger");
    header("Location: 09_projetos.php");
    exit;
}

$id = intval($_GET['id'] ?? 0);

if (!$id) {
    flash_set("Projeto inválido.", "warning");
    header("Location: 09_projetos.php");
    exit;
}

// Exclui projeto
$stmt = $pdo->prepare("DELETE FROM projetos WHERE id = :id");
$excluido = $stmt->execute(['id' => $id]);

if ($excluido) {
    flash_set("Projeto excluído com sucesso.", "success");
} else {
    flash_set("Erro ao excluir projeto.", "danger");
}

header("Location: 09_projetos.php");
exit;
