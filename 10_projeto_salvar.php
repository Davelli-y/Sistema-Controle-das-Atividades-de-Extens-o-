<?php
require_once 'conexao.php';
require_once 'verificaSessao.php';

if (!eh_professor()) {
    flash_set("Apenas professores podem criar projetos.", "danger");
    header("Location: 09_projetos.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: 09_projetos.php");
    exit;
}

$titulo       = trim($_POST['titulo'] ?? '');
$tematica     = trim($_POST['tematica'] ?? '');
$descricao    = trim($_POST['descricao'] ?? '');
$objetivos    = trim($_POST['objetivos'] ?? '');
$publico      = trim($_POST['publico'] ?? '');
$carga_total  = trim($_POST['carga_total'] ?? '');
$etapas       = trim($_POST['etapas'] ?? '');

if (!$titulo || !$tematica || !$descricao || !$objetivos || !$publico || !$carga_total || !$etapas) {
    flash_set("Preencha todos os campos obrigatórios.", "warning");
    header("Location: 09_projetos.php");
    exit;
}

try {
    $stmt = $pdo->prepare("
        INSERT INTO projetos (titulo, tematica, descricao, objetivos, publico, carga_total, etapas_cadastradas, criado_por)
        VALUES (:titulo, :tematica, :descricao, :objetivos, :publico, :carga_total, :etapas, :prof)
    ");

    $stmt->execute([
        'titulo' => $titulo,
        'tematica' => $tematica,
        'descricao' => $descricao,
        'objetivos' => $objetivos,
        'publico' => $publico,
        'carga_total' => $carga_total,
        'etapas' => $etapas,
        'prof' => usuario_atual()['id']
    ]);

    flash_set("Projeto criado com sucesso!", "success");
    header("Location: 09_projetos.php");
    exit;

} catch (PDOException $e) {
    flash_set("Erro ao salvar projeto: " . $e->getMessage(), "danger");
    header("Location: 09_projetos.php");
    exit;
}
