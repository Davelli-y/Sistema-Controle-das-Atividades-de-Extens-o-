<?php
require_once '02_conexao.php';
require_once '03_sessao.php';
require_once '03_funcoes.php';

if (!eh_professor()) {
    flash("Acesso negado.", "danger");
    header("Location: 05_dashboard.php");
    exit;
}

$flash = flash_get();

//
// PROCESSA AÇÕES: adicionar, editar, deletar
//
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // INCLUIR / EDITAR
    if (isset($_POST['acao']) && ($_POST['acao'] === 'add' || $_POST['acao'] === 'edit')) {

        $titulo = trim($_POST['titulo']);
        $tematica = trim($_POST['tematica']);
        $descricao = trim($_POST['descricao']);
        $objetivos = trim($_POST['objetivos']);
        $publico_alvo = trim($_POST['publico_alvo']);
        $carga_horaria = intval($_POST['carga_horaria']);

        if ($titulo === "" || $tematica === "" || $descricao === "" || 
            $objetivos === "" || $publico_alvo === "" || $carga_horaria <= 0) {

            flash("Preencha todos os campos corretamente.", "warning");
            header("Location: 09_projetos.php");
            exit;
        }

        if ($_POST['acao'] === 'add') {
            $stmt = $pdo->prepare("INSERT INTO projetos 
                (titulo, tematica, descricao, objetivos, publico_alvo, carga_horaria)
                VALUES (:t, :tm, :d, :o, :p, :c)");
            $stmt->execute([
                't' => $titulo,
                'tm' => $tematica,
                'd' => $descricao,
                'o' => $objetivos,
                'p' => $publico_alvo,
                'c' => $carga_horaria
            ]);
            flash("Projeto cadastrado com sucesso!", "success");
        }

        if ($_POST['acao'] === 'edit') {
            $id = intval($_POST['id']);
            $stmt = $pdo->prepare("UPDATE projetos SET 
                titulo=:t, tematica=:tm, descricao=:d, objetivos=:o, publico_alvo=:p, carga_horaria=:c
                WHERE id=:id");
            $stmt->execute([
                't' => $titulo,
                'tm' => $tematica,
                'd' => $descricao,
                'o' => $objetivos,
                'p' => $publico_alvo,
                'c' => $carga_horaria,
                'id' => $id
            ]);
            flash("Projeto atualizado com sucesso!", "success");
        }

        header("Location: 09_projetos.php");
        exit;
    }

    // EXCLUIR
    if (isset($_POST['acao']) && $_POST['acao'] === 'del') {
        $id = intval($_POST['id']);

        // Verifica se o projeto não tem iniciativas vinculadas
        $check = $pdo->prepare("SELECT COUNT(*) FROM iniciativas WHERE id_projeto = :id");
        $check->execute(['id' => $id]);

        if ($check->fetchColumn() > 0) {
            flash("Projeto não pode ser excluído: possui iniciativas vinculadas.", "danger");
        } else {
            $stmt = $pdo->prepare("DELETE FROM projetos WHERE id = :id");
            $stmt->execute(['id' => $id]);
            flash("Projeto excluído com sucesso!", "success");
        }

        header("Location: 09_projetos.php");
        exit;
    }
}

//
// CARREGA LISTA DE PROJETOS
//
$stmt = $pdo->query("SELECT * FROM projetos ORDER BY id DESC");
$projetos = $stmt->fetchAll();
?>

<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<title>Projetos</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">

    <?php if ($flash): ?>
        <div class="alert alert-<?=esc($flash['type'])?>"><?=esc($flash['msg'])?></div>
    <?php endif; ?>

    <h3>Projetos de Extensão</h3>
    <a href="05_dashboard.php" class="btn btn-secondary mb-3">Voltar</a>

    <!-- Botão para abrir o modal de cadastro -->
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalAdd">Novo Projeto</button>

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Título</th>
                    <th>Temática</th>
                    <th>Carga Horária</th>
                    <th width="160">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($projetos as $p): ?>
                <tr>
                    <td><?=esc($p['titulo'])?></td>
                    <td><?=esc($p['tematica'])?></td>
                    <td><?=esc($p['carga_horaria'])?>h</td>
                    <td>
                        <!-- EDITAR -->
                        <button class="btn btn-sm btn-warning"
                            data-bs-toggle="modal"
                            data-bs-target="#modalEdit<?=$p['id']?>">
                            Editar
                        </button>

                        <!-- EXCLUIR -->
                        <form method="post" action="09_projetos.php" class="d-inline">
                            <input type="hidden" name="acao" value="del">
                            <input type="hidden" name="id" value="<?=$p['id']?>">
                            <button onclick="return confirm('Excluir este projeto?')" 
                                class="btn btn-sm btn-danger">
                                Excluir
                            </button>
                        </form>
                    </td>
                </tr>

                <!-- MODAL EDITAR -->
                <div class="modal fade" id="modalEdit<?=$p['id']?>">
                  <div class="modal-dialog modal-lg">
                    <div class="modal-content p-3">
                      <form method="post">
                        <input type="hidden" name="acao" value="edit">
                        <input type="hidden" name="id" value="<?=$p['id']?>">

                        <h5>Editar Projeto</h5>
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label>Título</label>
                                <input type="text" name="titulo" class="form-control" value="<?=esc($p['titulo'])?>" required>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label>Temática</label>
                                <input type="text" name="tematica" class="form-control" value="<?=esc($p['tematica'])?>" required>
                            </div>
                            <div class="col-md-12 mb-2">
                                <label>Descrição</label>
                                <textarea name="descricao" class="form-control" required><?=esc($p['descricao'])?></textarea>
                            </div>
                            <div class="col-md-12 mb-2">
                                <label>Objetivos</label>
                                <textarea name="objetivos" class="form-control" required><?=esc($p['objetivos'])?></textarea>
                            </div>
                            <div class="col-md-12 mb-2">
                                <label>Público-alvo</label>
                                <input type="text" name="publico_alvo" class="form-control" value="<?=esc($p['publico_alvo'])?>" required>
                            </div>
                            <div class="col-md-3 mb-2">
                                <label>Carga Horária</label>
                                <input type="number" name="carga_horaria" class="form-control" value="<?=esc($p['carga_horaria'])?>" required>
                            </div>
                        </div>
                        <button class="btn btn-primary mt-2">Salvar</button>
                      </form>
                    </div>
                  </div>
                </div>

                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL ADICIONAR -->
<div class="modal fade" id="modalAdd">
    <div class="modal-dialog modal-lg">
        <div class="modal-content p-3">
            <form method="post">
                <input type="hidden" name="acao" value="add">

                <h5>Novo Projeto</h5>
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <label>Título</label>
                        <input type="text" name="titulo" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label>Temática</label>
                        <input type="text" name="tematica" class="form-control" required>
                    </div>
                    <div class="col-md-12 mb-2">
                        <label>Descrição</label>
                        <textarea name="descricao" class="form-control" required></textarea>
                    </div>
                    <div class="col-md-12 mb-2">
                        <label>Objetivos</label>
                        <textarea name="objetivos" class="form-control" required></textarea>
                    </div>
                    <div class="col-md-12 mb-2">
                        <label>Público-alvo</label>
                        <input type="text" name="publico_alvo" class="form-control" required>
                    </div>
                    <div class="col-md-3 mb-2">
                        <label>Carga Horária Total</label>
                        <input type="number" name="carga_horaria" class="form-control" required>
                    </div>
                </div>
                <button class="btn btn-primary mt-2">Salvar</button>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
