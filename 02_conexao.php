<?php
// 02_conexao.php
// Conexão PDO, controle de sessão, constantes de upload e funções de flash/usuário.
// Ajuste DB_USER / DB_PASS se necessário.

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'extencao');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

define('UPLOAD_DIR', __DIR__ . '/uploads/'); // pasta para arquivos enviados
define('MAX_UPLOAD_BYTES', 10 * 1024 * 1024); // 10 MB

// Tenta criar a pasta de uploads se não existir (permissões devem permitir)
if (!is_dir(UPLOAD_DIR)) {
    @mkdir(UPLOAD_DIR, 0755, true);
}

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    // Em ambiente de desenvolvimento podemos mostrar a mensagem; em produção logar e mostrar genérica
    http_response_code(500);
    echo "Erro na conexão com o banco: " . htmlspecialchars($e->getMessage());
    exit;
}

/**
 * Flash messages simples (usuário visualiza uma vez)
 */
function flash_set(string $msg, string $type = 'info'): void {
    $_SESSION['_flash'] = ['msg' => $msg, 'type' => $type];
}

function flash_get(): ?array {
    if (!empty($_SESSION['_flash'])) {
        $f = $_SESSION['_flash'];
        unset($_SESSION['_flash']);
        return $f;
    }
    return null;
}

/**
 * Funções utilitárias para segurança/sanitização
 */
function esc($v): string {
    return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Funções mínimas para trabalhar com o usuário em sessão
 * (preenchidas por verificaSessao.php)
 */
function usuario_atual_session(): ?array {
    return $_SESSION['usuario'] ?? null;
}
