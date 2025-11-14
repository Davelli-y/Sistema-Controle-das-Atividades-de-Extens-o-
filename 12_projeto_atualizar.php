<?php
require_once 'conexao.php';
require_once 'verificaSessao.php';

if (!eh_professor()) {
    flash_set("Apenas professores podem atualizar projetos.", "danger");
    header("Location: 09_projetos.php");
    exit;
}

// Recebe dados do formulário
$id = intval($_POST['id'] ?? 0);
$titulo = trim($_POST['titulo'] ?? '');
$tematica = trim($_POST['tematica'] ?? '');
$descricao = trim($_POST['descricao'] ?? '');
$objetivos = trim($_POST['objetivos'] ?? '');
$publico = trim($_POST['publico'] ?? '');
$carga_total = intval($_POST['carga_total'] ?? 0);
$etapas = trim($_POST['etapas'] ?? '');

// Validação básica
if (!$id || !$titulo || !$tematica || !$descricao || !$objetivos || !$publico || !$carga_total || !$etapas) {
    flash_set("Todos os campos são obrigatórios.", "warning");
    header("Location: 11_projeto_editar.php?id=$id");
    exit;
}

// Atualiza no banco
$stmt = $pdo->prepare("
    UPDATE projetos SET
        titulo = :titulo,
        tematica = :tematica,
        descricao = :descricao,
        objetivos = :objetivos,
        publico_alvo = :publico,
        carga_horaria_total = :carga_total,
        etapas_cadastradas = :etapas
    WHERE id = :id
");

$atualizado = $stmt->execute([
    'titulo' => $titulo,
    'tematica' => $tematica,
    'descricao' => $descricao,
    'objetivos' => $objetivos,
    'publico' => $publico,
    'carga_total' => $carga_total,
    'etapas' => $etapas,
    'id' => $id
]);

if ($atualizado) {
    flash_set("Projeto atualizado com sucesso.", "success");
} else {
    flash_set("Erro ao atualizar projeto.", "danger");
}

header("Location: 09_projetos.php");
exit;
