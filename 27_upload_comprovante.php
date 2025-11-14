<?php
require_once 'conexao.php';
require_once 'verificaSessao.php';

// Apenas alunos podem enviar comprovantes
if(!eh_aluno()){
    flash_set('Acesso negado','danger');
    header('Location: index.php');
    exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $inscricao_id = $_POST['inscricao_id'] ?? null;
    $arquivo = $_FILES['arquivo'] ?? null;

    if(!$inscricao_id || !$arquivo || $arquivo['error'] != 0){
        flash_set('Selecione um arquivo válido','warning');
        header('Location: minhas_iniciativas.php');
        exit;
    }

    // Criar pasta se não existir
    $dir = 'uploads/';
    if(!is_dir($dir)) mkdir($dir, 0777, true);

    // Nome único
    $nomeArquivo = time().'_'.basename($arquivo['name']);
    $path = $dir.$nomeArquivo;

    if(move_uploaded_file($arquivo['tmp_name'],$path)){
        $stmt = $pdo->prepare("INSERT INTO comprovantes (id_inscricao,nome_arquivo,path_arquivo,status) VALUES (:inscricao,:nome,:path,'pendente')");
        $stmt->execute(['inscricao'=>$inscricao_id,'nome'=>$arquivo['name'],'path'=>$path]);
        flash_set('Comprovante enviado com sucesso','success');
    } else {
        flash_set('Erro ao enviar arquivo','danger');
    }

    header('Location: minhas_iniciativas.php');
    exit;
}
?>
