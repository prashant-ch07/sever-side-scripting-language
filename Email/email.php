<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'includes/PHPMailer/Exception.php';
require 'includes/PHPMailer/PHPMailer.php';
require 'includes/PHPMailer/SMTP.php';

$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';       // Gmail SMTP server
    $mail->SMTPAuth   = true;
    $mail->Username   = 'prasantchaudhary565@gmail.com'; // Your Gmail address
    $mail->Password   = 'fpynvzmcephnwwdx';       // Your Gmail App Password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // TLS encryption
    $mail->Port       = 587;

    // fix for ssl certificate issues
    $mail -> SMTPOption = array(
        'ssl' => array(
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_singed' => true
        ) 
        );

    // Recipients
    $mail->setFrom('prasantchaudhary565@gmail.com', 'prashant');
    $mail->addAddress('asmitatajpuriya517@gmail.com', 'asmita');

    // Content
    $mail->isHTML(false); // Plain text
    $mail->Subject = 'Invitation';
    $mail->Body    = 'janakpur bolts take 1 wicket';

    $mail->send();
    echo 'Message has been sent';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
?>