<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'C:\xampp\htdocs\project\php mail\PHPMailer.php';
require 'C:\xampp\htdocs\project\php mail\SMTP.php';
require 'C:\xampp\htdocs\project\php mail\Exception.php';

$mail = new PHPMailer(true);

try {
    $mail->SMTPDebug = 2;                                   // Debugging
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';                  // SMTP server
    $mail->SMTPAuth   = true;
    $mail->Username   = 'krunalrathod1234567@gmail.com';    // SMTP username
    $mail->Password   = 'loap pcjc ikew miof';             // App password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;    // Encryption (TLS/SSL)
    $mail->Port       = 587;

    $mail->setFrom('krunalrathod1234567@gmail.com', 'Your Name');
    $mail->addAddress('krunalrathod2114@gmail.com', 'Name');

    $mail->isHTML(true);
    $mail->Subject = 'Subject of the email';
    $mail->Body    = 'This is the HTML message body';

    $mail->send();
    echo 'Message has been sent';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
?>
