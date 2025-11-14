<?php
require_once 'funcoes.php';
$flash = flash_get();
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Sistema de Extensão – Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-4">
      <div class="card p-4 shadow">
        <h4 class="mb-3 text-center">Acesso ao Sistema</h4>

        <?php if($flash): ?>
          <div class="alert alert-<?=htmlspecialchars($flash['type'])?>">
            <?=htmlspecialchars($flash['msg'])?>
          </div>
        <?php endif; ?>

        <form method="post" action="05_autentica.php">
          <div class="mb-3">
            <label class="form-label">Login</label>
            <input type="text" name="login" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Senha</label>
            <input type="password" name="senha" class="form-control" required>
          </div>

          <button class="btn btn-primary w-100">Entrar</button>
        </form>

        <a href="06_registrar.php" class="btn btn-link w-100 mt-3">
          Criar conta (Aluno ou Professor)
        </a>

      </div>
    </div>
  </div>
</div>
</body>
</html>
