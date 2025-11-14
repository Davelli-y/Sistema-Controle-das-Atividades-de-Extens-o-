<?php
require_once 'conexao.php';
require_once 'verificaSessao.php';

// Apenas alunos podem enviar comprovantes
if(!eh_aluno()){ 
    flash_set('Acesso negado','danger'); 
    header('Location: index.php'); 
    exit; 
}

$usuario = usuario_atual();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $inscricao_id = $_POST['inscricao_id'] ?? null;
    if(!$inscricao_id || !isset($_FILES['arquivo'])){
        flash_set('Dados incompletos','warning');
        header('Location: 16_minhas_iniciativas.php'); 
        exit;
    }

    // Buscar iniciativa para validar período
    $stmt = $pdo->prepare("
        SELECT i.*, p.titulo AS projeto 
        FROM estudantes_iniciativas ei
        JOIN iniciativas i ON ei.id_iniciativa = i.id
        JOIN projetos p ON i.id_projeto = p.id
        WHERE ei.id = :id AND ei.id_estudante = :aluno
    ");
    $stmt->execute(['id'=>$inscricao_id,'aluno'=>$usuario['id']]);
    $iniciativa = $stmt->fetch();
    if(!$iniciativa){
        flash_set('Inscrição inválida','danger');
        header('Location: 16_minhas_iniciativas.php'); 
        exit;
    }

    // Opcional: validar datas de submissão
    $hoje = date('Y-m-d');
    if(isset($iniciativa['data_inicio_prev']) && $hoje < $iniciativa['data_inicio_prev']){
        flash_set('A submissão ainda não abriu','warning');
        header('Location: 16_minhas_iniciativas.php'); 
        exit;
    }
    if(isset($iniciativa['data_fim_prev']) && $hoje > $iniciativa['data_fim_prev']){
        flash_set('O prazo de submissão já terminou','warning');
        header('Location: 16_minhas_iniciativas.php'); 
        exit;
    }

    // Upload do arquivo
    $arquivo = $_FILES['arquivo'];
    $ext = pathinfo($arquivo['name'], PATHINFO_EXTENSION);
    $nome_arquivo = uniqid().'.'.$ext;
    $pasta = 'uploads/';
    if(!is_dir($pasta)) mkdir($pasta, 0777, true);

    if(move_uploaded_file($arquivo['tmp_name'], $pasta.$nome_arquivo)){
        // Inserir registro no banco
        $stmt2 = $pdo->prepare("
            INSERT INTO comprovantes (id_inscricao, nome_arquivo, path_arquivo, status) 
            VALUES (:inscricao, :nome, :path, 'pendente')
        ");
        $stmt2->execute([
            'inscricao'=>$inscricao_id,
            'nome'=>$arquivo['name'],
            'path'=>$pasta.$nome_arquivo
        ]);
        flash_set('Comprovante enviado com sucesso','success');
    } else {
        flash_set('Falha ao enviar arquivo','danger');
    }
    header('Location: 16_minhas_iniciativas.php'); 
    exit;
}
?>
