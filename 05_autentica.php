<?php
require_once 'conexao.php';
require_once 'funcoes.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$login = trim($_POST['login'] ?? '');
$senha = $_POST['senha'] ?? '';

if (!$login || !$senha) {
    flash_set("Preencha login e senha!", "warning");
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE login = :login LIMIT 1");
$stmt->execute(['login' => $login]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {
    flash_set("Usuário não encontrado.", "danger");
    header("Location: index.php");
    exit;
}

if (!password_verify($senha, $usuario['senha'])) {
    flash_set("Senha incorreta.", "danger");
    header("Location: index.php");
    exit;
}

// Login OK → iniciar sessão
session_start();
$_SESSION['user'] = [
    'id'   => $usuario['id'],
    'nome' => $usuario['nome'],
    'tipo' => $usuario['tipo'], // aluno ou professor
];

flash_set("Login realizado com sucesso!", "success");

// Roteamento por papel
if ($usuario['tipo'] === 'professor') {
    header("Location: 10_dashboard_professor.php");
} else {
    header("Location: 20_dashboard_aluno.php");
}
exit;
