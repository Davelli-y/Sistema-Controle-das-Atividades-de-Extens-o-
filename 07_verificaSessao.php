<?php
session_start();

require_once 'conexao.php';

/**
 * Retorna o usuário logado ou null
 */
function usuario_atual() {
    return $_SESSION['usuario'] ?? null;
}

/**
 * Verifica se existe usuário logado.
 * Caso contrário, redireciona para login.
 */
function exige_login() {
    if (!isset($_SESSION['usuario'])) {
        header("Location: index.php");
        exit;
    }
}

/**
 * Verifica se o usuário logado é aluno.
 */
function eh_aluno() {
    return isset($_SESSION['usuario']) && $_SESSION['usuario']['tipo'] === 'aluno';
}

/**
 * Verifica se o usuário logado é professor.
 */
function eh_professor() {
    return isset($_SESSION['usuario']) && $_SESSION['usuario']['tipo'] === 'professor';
}

/**
 * Exige que seja aluno — se não for, bloqueia.
 */
function exige_aluno() {
    exige_login();
    if (!eh_aluno()) {
        header("Location: sem_permissao.php");
        exit;
    }
}

/**
 * Exige que seja professor — se não for, bloqueia.
 */
function exige_professor() {
    exige_login();
    if (!eh_professor()) {
        header("Location: sem_permissao.php");
        exit;
    }
}
