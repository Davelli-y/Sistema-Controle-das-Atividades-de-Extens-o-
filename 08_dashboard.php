<?php
// 08_dashboard.php
require_once 'conexao.php';
require_once 'verificaSessao.php';
require_once 'funcoes.php';

exige_login(); // garante sessão ativa
$usuario = usuario_atual(); // array com id, nome, tipo
$flash = flash_get();
?>

<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Dashboard — Sistema de Extensão</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">

  <?php if($flash): ?>
    <div class="alert alert-<?=esc($flash['type'])?>"><?=esc($flash['msg'])?></div>
  <?php endif; ?>

  <div class="d-flex align-items-center mb-3">
    <h4 class="me-auto">Olá, <?=esc($usuario['nome'])?> <small class="text-muted">(<?=esc($usuario['tipo'])?>)</small></h4>
    <a href="logout.php" class="btn btn-danger">Sair</a>
  </div>

  <?php if ($usuario['tipo'] === 'aluno'): ?>

    <!-- ÁREA DO ALUNO -->
    <div class="card mb-3">
      <div class="card-body">
        <h5>Minhas inscrições</h5>
        <?php
        // inscrições do aluno
        $stmt = $pdo->prepare("
          SELECT ai.id AS inscricao_id, i.id AS iniciativa_id, i.titulo AS iniciativa, p.titulo AS projeto, c.status AS ultimo_status
          FROM estudantes_iniciativas ai
          JOIN iniciativas i ON ai.id_iniciativa = i.id
          JOIN projetos p ON i.id_projeto = p.id
          LEFT JOIN comprovantes c ON c.id_inscricao = ai.id
          WHERE ai.id_estudante = :aluno
          GROUP BY ai.id
          ORDER BY ai.inscrito_em DESC
        ");
        $stmt->execute(['aluno' => $usuario['id']]);
        $inscricoes = $stmt->fetchAll();
        ?>

        <?php if (empty($inscricoes)): ?>
          <p class="text-muted">Você ainda não se inscreveu em nenhuma iniciativa.</p>
        <?php else: ?>
          <div class="list-group">
            <?php foreach($inscricoes as $ins): ?>
              <div class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                  <strong><?=esc($ins['iniciativa'])?></strong>
                  <div class="small text-muted">Projeto: <?=esc($ins['projeto'])?></div>
                </div>
                <div>
                  <a class="btn btn-sm btn-outline-secondary" href="lista_comprovantes.php?inscricao=<?=urlencode($ins['inscricao_id'])?>">Ver comprovantes</a>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Iniciativas disponíveis para inscrição -->
    <div class="card">
      <div class="card-body">
        <h5>Iniciativas disponíveis</h5>
        <?php
        $stmt = $pdo->query("
          SELECT i.id, i.titulo, p.titulo AS projeto, i.carga_horaria, i.data_inicio_prev, i.data_fim_prev
          FROM iniciativas i
          JOIN projetos p ON i.id_projeto = p.id
          ORDER BY p.titulo, i.titulo
        ");
        $lista = $stmt->fetchAll();
        ?>
        <div class="row">
          <?php foreach($lista as $it): ?>
            <div class="col-md-6 mb-3">
              <div class="card h-100">
                <div class="card-body">
                  <h6><?=esc($it['titulo'])?></h6>
                  <div class="small text-muted">Projeto: <?=esc($it['projeto'])?></div>
                  <p class="mb-1">Carga: <?=esc($it['carga_horaria'])?>h</p>
                  <p class="mb-1 small text-muted">
                    Período previsto: <?=esc($it['data_inicio_prev'] ?? '—')?> → <?=esc($it['data_fim_prev'] ?? '—')?>
                  </p>
                  <a href="inscrever.php?id=<?=urlencode($it['id'])?>" class="btn btn-sm btn-primary">Quero participar</a>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

  <?php elseif ($usuario['tipo'] === 'professor'): ?>

    <!-- ÁREA DO PROFESSOR -->
    <div class="row g-3">

      <div class="col-md-4">
        <div class="card p-3">
          <h6>Gerenciar Projetos</h6>
          <p class="small text-muted">Criar / Editar / Excluir projetos</p>
          <a href="projetos.php" class="btn btn-primary btn-sm">Ir</a>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card p-3">
          <h6>Gerenciar Iniciativas</h6>
          <p class="small text-muted">Cadastrar iniciativas vinculadas a projetos</p>
          <a href="projetos.php" class="btn btn-primary btn-sm">Ir</a>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card p-3">
          <h6>Avaliar Comprovantes</h6>
          <p class="small text-muted">Visualizar e validar evidências enviadas pelos alunos</p>
          <a href="inscricoes_professor.php" class="btn btn-primary btn-sm">Ir</a>
        </div>
      </div>

    </div>

    <hr>

    <!-- resumo rápido: contagens -->
    <div class="row mt-3">
      <?php
      $totProj = $pdo->query("SELECT COUNT(*) FROM projetos")->fetchColumn();
      $totIni  = $pdo->query("SELECT COUNT(*) FROM iniciativas")->fetchColumn();
      $totPend = $pdo->query("SELECT COUNT(*) FROM comprovantes WHERE status = 'pendente'")->fetchColumn();
      ?>
      <div class="col-md-4">
        <div class="card p-3 text-center">
          <h5><?=esc($totProj)?></h5>
          <div class="small text-muted">Projetos</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-3 text-center">
          <h5><?=esc($totIni)?></h5>
          <div class="small text-muted">Iniciativas</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-3 text-center">
          <h5><?=esc($totPend)?></h5>
          <div class="small text-muted">Comprovantes pendentes</div>
        </div>
      </div>
    </div>

  <?php else: ?>

    <div class="alert alert-warning">Perfil desconhecido. Contate o administrador.</div>

  <?php endif; ?>

</div>
</body>
</html>
