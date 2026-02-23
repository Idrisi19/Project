<?php

require_once __DIR__ . '/../src/Exception.php';
require_once __DIR__ . '/../src/PHPMailer.php';
require_once __DIR__ . '/../src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Mailer
{
    public static function sendOtp($email, $otp)
    {
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'saniyaidrisi1@gmail.com';
            $mail->Password   = 'xtdolgnhkpjklpui';
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            $mail->setFrom('saniyaidrisi1@gmail.com', 'Test App');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Email Verification OTP';
            $mail->Body    = "<h2>Your OTP is: $otp</h2>";

            $mail->send();
            return true;

        } catch (Exception $e) {
            echo "Mailer Error: " . $mail->ErrorInfo;
            return false;
        }
    }
}
?>