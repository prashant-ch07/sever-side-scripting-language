<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';


function send_otp($email,$name,$message) {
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

    // Recipients
    $mail->setFrom('prasantchaudhary565@gmail.com', 'asur');
    $mail->addAddress($email,$name);

    // Content
    $mail->isHTML(true); // Plain text
    $mail->Subject = 'Your OTP Here';
    $mail->Body    = $message;

    $mail->send();
    echo 'Message has been sent';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}

    
}

?>