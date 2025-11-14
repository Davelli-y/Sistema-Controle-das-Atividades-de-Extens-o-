<?php
// ----------------------------
// Funções de sessão
// ----------------------------
function iniciar_sessao(){
    if(session_status() !== PHP_SESSION_ACTIVE){
        session_start();
    }
}

function login($usuario){
    iniciar_sessao();
    $_SESSION['usuario'] = $usuario;
}

function logout(){
    iniciar_sessao();
    session_destroy();
}

// Obtém usuário atual (ou null)
function usuario_atual(){
    iniciar_sessao();
    return $_SESSION['usuario'] ?? null;
}

// ----------------------------
// Permissões
// ----------------------------
function eh_professor(){
    $u = usuario_atual();
    return $u && $u['tipo'] === 'professor';
}

function eh_aluno(){
    $u = usuario_atual();
    return $u && $u['tipo'] === 'aluno';
}

function exige_login(){
    if(!usuario_atual()){
        header("Location: index.php");
        exit;
    }
}

function exige_professor(){
    if(!eh_professor()){
        header("Location: dashboard.php");
        exit;
    }
}

function exige_aluno(){
    if(!eh_aluno()){
        header("Location: dashboard.php");
        exit;
    }
}

// ----------------------------
// Flash messages
// ----------------------------
function flash_set($msg, $type='info'){
    iniciar_sessao();
    $_SESSION['flash'] = ['msg'=>$msg,'type'=>$type];
}

function flash_get(){
    iniciar_sessao();
    if(!isset($_SESSION['flash'])) return null;
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $f;
}
