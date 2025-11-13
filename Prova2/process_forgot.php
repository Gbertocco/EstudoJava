<?php

require __DIR__ . '/mailer.php';

$email = $_POST['email'] ?? '';


$emailCadastrado = 'giovannibertocco95@gmail.com';


$senhaTemporaria = 'Faec2025SI';

if ($email === $emailCadastrado) {
    $assunto  = 'Recuperacao de Senha - Sistema';
    $mensagem = "
        <h3>Recuperação de Senha</h3>
        <p>Sua senha foi resetada.</p>
        <p>Sua nova senha temporária é: <strong>{$senhaTemporaria}</strong></p>
        <p>Recomendamos que você altere essa senha após o próximo login.</p>
    ";

    if (enviarEmail($email, $assunto, $mensagem)) {
        header('Location: forgot_password.php?msg=E-mail de recuperação enviado com sucesso.');
        exit;
    } else {
        header('Location: forgot_password.php?erro=Falha ao enviar o e-mail. Verifique a configuração SMTP.');
        exit;
    }
} else {
    header('Location: forgot_password.php?erro=E-mail não encontrado em nosso sistema.');
    exit;
}
