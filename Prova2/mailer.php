<?php
// src/mailer.php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP; 

require __DIR__ . '/vendor/autoload.php';

function enviarEmail($para, $assunto, $mensagemHtml)
{
    $mail = new PHPMailer(true);

    try {
        // Config SMTP
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';     
        $mail->SMTPAuth   = true;
        $mail->Username   = 'giovannifbertocco@gmail.com';     
        $mail->Password   = 'fge qln mcx rps';                
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->setFrom('giovannifbertocco@gmail.com', 'Sistema de Login');
        $mail->addAddress($para);
        $mail->isHTML(true);
        $mail->Subject = $assunto;
        $mail->Body    = $mensagemHtml;

        $mail->send();
        return true;
    } catch (Exception $e) {
        echo '<pre>Erro ao enviar: ' . $mail->ErrorInfo . '</pre>';
    return false;
        error_log("Erro ao enviar e-mail: {$mail->ErrorInfo}");
        return false;
    }
}
