<?php
require_once 'conexao.php';
require_once 'funcoes.php';

$flash = flash_get();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome  = trim($_POST['nome'] ?? '');
    $login = trim($_POST['login'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $tipo  = $_POST['tipo'] ?? '';
    $ra    = trim($_POST['ra'] ?? '');

    // validação básica
    if (!$nome || !$login || !$senha || !$tipo) {
        flash_set("Preencha todos os campos obrigatórios.", "warning");
        header("Location: registrar.php");
        exit;
    }

    // Se for aluno → RA obrigatório
    if ($tipo === 'aluno' && !$ra) {
        flash_set("RA é obrigatório para alunos.", "warning");
        header("Location: registrar.php");
        exit;
    }

    // hash seguro
    $hash = password_hash($senha, PASSWORD_DEFAULT);

    try {
        $sql = "INSERT INTO usuarios (nome, login, senha, tipo, ra)
                VALUES (:nome, :login, :senha, :tipo, :ra)";
        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'nome'  => $nome,
            'login' => $login,
            'senha' => $hash,
            'tipo'  => $tipo,
            'ra'    => $tipo === 'aluno' ? $ra : null
        ]);

        flash_set("Registro realizado! Faça login.", "success");
        header("Location: index.php");
        exit;

    } catch (PDOException $e) {

        if ($e->getCode() === "23000") {
            flash_set("Login ou RA já cadastrados.", "danger");
        } else {
            flash_set("Erro: " . $e->getMessage(), "danger");
        }

        header("Location: registrar.php");
        exit;
    }
}
?>
<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <title>Registrar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card p-4 shadow">

                    <h4>Registrar Usuário</h4>

                    <?php if ($flash): ?>
                        <div class="alert alert-<?= htmlspecialchars($flash['type']) ?>">
                            <?= htmlspecialchars($flash['msg']) ?>
                        </div>
                    <?php endif; ?>

                    <form method="post">

                        <div class="mb-2">
                            <label>Nome</label>
                            <input name="nome" class="form-control" required>
                        </div>

                        <div class="mb-2">
                            <label>Tipo de Usuário</label>
                            <select name="tipo" class="form-select" required onchange="toggleRA(this.value)">
                                <option value="">Selecione</option>
                                <option value="aluno">Aluno</option>
                                <option value="professor">Professor</option>
                            </select>
                        </div>

                        <div class="mb-2" id="campoRA" style="display: none;">
                            <label>RA (somente alunos)</label>
                            <input name="ra" class="form-control">
                        </div>

                        <div class="mb-2">
                            <label>Login</label>
                            <input name="login" class="form-control" required>
                        </div>

                        <div class="mb-2">
                            <label>Senha</label>
                            <input type="password" name="senha" class="form-control" required>
                        </div>

                        <button class="btn btn-success w-100">Registrar</button>
                    </form>

                    <script>
                        function toggleRA(tipo) {
                            document.getElementById('campoRA').style.display =
                                (tipo === 'aluno') ? 'block' : 'none';
                        }
                    </script>

                    <a href="index.php" class="btn btn-link mt-3">Voltar</a>

                </div>
            </div>
        </div>
    </div>
</body>

</html>
