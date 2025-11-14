<?php
require_once 'conexao.php';
require_once 'verificaSessao.php';

$flash = flash_get();
$usuario = usuario_atual();

// Verifica perfil
$ehAluno = eh_aluno();
$ehProfessor = eh_professor();

// ======================
// ALUNO
// ======================
if ($ehAluno) {
    $stmt = $pdo->prepare("
        SELECT ai.id AS inscricao_id, i.*, p.titulo AS projeto 
        FROM estudantes_iniciativas ai
        JOIN iniciativas i ON ai.id_iniciativa = i.id
        JOIN projetos p ON i.id_projeto = p.id
        WHERE ai.id_estudante = :id
        ORDER BY ai.inscrito_em DESC
    ");
    $stmt->execute(['id' => $usuario['id']]);
    $inscricoes = $stmt->fetchAll();

    // Iniciativas disponíveis
    $stmt2 = $pdo->query("
        SELECT i.*, p.titulo AS projeto 
        FROM iniciativas i
        JOIN projetos p ON i.id_projeto = p.id
        ORDER BY p.titulo, i.titulo
    ");
    $disponiveis = $stmt2->fetchAll();
}

// ======================
// PROFESSOR
// ======================
if ($ehProfessor) {
    // Todas as iniciativas vinculadas aos projetos do professor
    $stmt = $pdo->prepare("
        SELECT i.*, p.titulo AS projeto 
        FROM iniciativas i
        JOIN projetos p ON i.id_projeto = p.id
        JOIN projetos_responsaveis pr ON pr.id_projeto = p.id
        WHERE pr.id_professor = :id
        ORDER BY p.titulo, i.titulo
    ");
    $stmt->execute(['id' => $usuario['id']]);
    $iniciativas = $stmt->fetchAll();
}
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Minhas Iniciativas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <?php if($flash): ?>
    <div class="alert alert-<?=htmlspecialchars($flash['type'])?>">
        <?=htmlspecialchars($flash['msg'])?>
    </div>
  <?php endif; ?>

  <h4>Bem-vindo, <?=htmlspecialchars($usuario['nome'])?></h4>
  <a href="logout.php" class="btn btn-danger mb-3">Sair</a>

  <?php if($ehAluno): ?>
    <h5>Minhas Inscrições</h5>
    <div class="row mb-4">
        <?php foreach($inscricoes as $ins): ?>
            <div class="col-md-6 mb-3">
                <div class="card p-3">
                    <h6><?=htmlspecialchars($ins['titulo'])?></h6>
                    <p>Projeto: <?=htmlspecialchars($ins['projeto'])?></p>
                    <form action="upload_comprovante.php" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="inscricao_id" value="<?=htmlspecialchars($ins['inscricao_id'])?>">
                        <div class="mb-2"><input type="file" name="arquivo" class="form-control" required></div>
                        <button class="btn btn-primary btn-sm">Enviar comprovante</button>
                    </form>
                    <a href="lista_comprovantes.php?inscricao=<?=htmlspecialchars($ins['inscricao_id'])?>" class="btn btn-outline-secondary btn-sm mt-2">Ver comprovantes</a>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if(empty($inscricoes)) echo '<p>Você ainda não se inscreveu em nenhuma iniciativa.</p>'; ?>
    </div>

    <h5>Iniciativas Disponíveis</h5>
    <div class="row">
        <?php foreach($disponiveis as $dis): ?>
            <div class="col-md-6 mb-3">
                <div class="card p-3">
                    <h6><?=htmlspecialchars($dis['titulo'])?></h6>
                    <p>Projeto: <?=htmlspecialchars($dis['projeto'])?></p>
                    <p>Carga horária: <?=htmlspecialchars($dis['carga_horaria'])?>h</p>
                    <a href="inscrever.php?id_iniciativa=<?=htmlspecialchars($dis['id'])?>" class="btn btn-success btn-sm">Inscrever-se</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <?php if($ehProfessor): ?>
    <h5>Minhas Iniciativas como Professor</h5>
    <div class="row">
        <?php foreach($iniciativas as $ini): ?>
            <div class="col-md-6 mb-3">
                <div class="card p-3">
                    <h6><?=htmlspecialchars($ini['titulo'])?></h6>
                    <p>Projeto: <?=htmlspecialchars($ini['projeto'])?></p>
                    <p>Carga horária: <?=htmlspecialchars($ini['carga_horaria'])?>h</p>
                    <a href="15_iniciativa_editar.php?id=<?=htmlspecialchars($ini['id'])?>&acao=editar" class="btn btn-primary btn-sm">Editar</a>
                    <a href="15_iniciativa_editar.php?id=<?=htmlspecialchars($ini['id'])?>&acao=excluir" class="btn btn-danger btn-sm">Excluir</a>
                    <a href="lista_comprovantes.php?iniciativa=<?=htmlspecialchars($ini['id'])?>" class="btn btn-outline-secondary btn-sm mt-2">Ver comprovantes</a>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if(empty($iniciativas)) echo '<p>Você ainda não gerencia nenhuma iniciativa.</p>'; ?>
    </div>
  <?php endif; ?>
</div>
</body>
</html>
