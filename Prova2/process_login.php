<?php


require __DIR__ . '/mailer.php';


$usuario = $_POST['usuario'] ?? '';
$senha   = $_POST['senha'] ?? '';


$usuarioValido = 'giovannibertocco95@gmail.com';
$senhaValida   = '123456';

// Validação simples
if ($usuario === $usuarioValido && $senha === $senhaValida) {
    
    $emailProfessor = 'marcos.sousa12@fatec.sp.gov.br';
    $assunto        = 'Acesso bem-sucedido ao Sistema';

    date_default_timezone_set('America/Sao_Paulo');
    $dataHora = date('d/m/Y H:i:s');

    $mensagem = "
        <h3>Acesso bem-sucedido ao Sistema</h3>
        <p>Um login foi realizado com sucesso.</p>
        <p>Usuario: {$usuario}</p>
        <p>Data e hora: {$dataHora}</p>
    ";

    enviarEmail($emailProfessor, $assunto, $mensagem);

   
    header('Location: restricted.php');
    exit;
} else {

    header('Location: login.php?erro=1');
    exit;
}
