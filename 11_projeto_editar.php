<?php
require_once 'conexao.php';
require_once 'verificaSessao.php';

if (!eh_professor()) {
    flash_set("Apenas professores podem editar projetos.", "danger");
    header("Location: 09_projetos.php");
    exit;
}

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    flash_set("Projeto inválido.", "warning");
    header("Location: 09_projetos.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM projetos WHERE id = :id");
$stmt->execute(['id' => $id]);
$proj = $stmt->fetch();

if (!$proj) {
    flash_set("Projeto não encontrado.", "warning");
    header("Location: 09_projetos.php");
    exit;
}
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Editar Projeto</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container py-4">
    <h3>Editar Projeto</h3>
    <a href="09_projetos.php" class="btn btn-secondary mb-3">Voltar</a>

    <div class="card p-4 shadow">
        <form action="12_projeto_atualizar.php" method="post">
            <input type="hidden" name="id" value="<?= htmlspecialchars($proj['id']) ?>">

            <div class="mb-2">
                <label class="form-label">Título</label>
                <input name="titulo" class="form-control"
                       value="<?= htmlspecialchars($proj['titulo']) ?>" required>
            </div>

            <div class="mb-2">
                <label class="form-label">Temática</label>
                <input name="tematica" class="form-control"
                       value="<?= htmlspecialchars($proj['tematica']) ?>" required>
            </div>

            <div class="mb-2">
                <label class="form-label">Descrição</label>
                <textarea name="descricao" class="form-control" rows="3" required><?= htmlspecialchars($proj['descricao']) ?></textarea>
            </div>

            <div class="mb-2">
                <label class="form-label">Objetivos</label>
                <textarea name="objetivos" class="form-control" rows="3" required><?= htmlspecialchars($proj['objetivos']) ?></textarea>
            </div>

            <div class="mb-2">
                <label class="form-label">Público-alvo</label>
                <input name="publico" class="form-control"
                       value="<?= htmlspecialchars($proj['publico']) ?>" required>
            </div>

            <div class="mb-2">
                <label class="form-label">Carga horária total</label>
                <input name="carga_total" type="number" class="form-control"
                       value="<?= htmlspecialchars($proj['carga_total']) ?>" required>
            </div>

            <div class="mb-2">
                <label class="form-label">Etapas cadastradas</label>
                <textarea name="etapas" class="form-control" rows="2" required><?= htmlspecialchars($proj['etapas_cadastradas']) ?></textarea>
            </div>

            <button class="btn btn-primary w-100">Salvar alterações</button>
        </form>
    </div>
</div>
</body>
</html>
