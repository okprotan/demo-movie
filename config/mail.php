<?php
// mail.php - cấu hình gửi mail bằng PHPMailer cho animehay
// Đường dẫn PHPMailer
require_once __DIR__ . '/google-api/htdocs/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/google-api/htdocs/PHPMailer/src/SMTP.php';
require_once __DIR__ . '/google-api/htdocs/PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function getMailer() {
    $mail = new PHPMailer(true);
    try {
        //Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'animehay.sbs@gmail.com'; // Tài khoản Gmail của bạn
        $mail->Password   = 'aaaabbbbccccdddd'; // Mật khẩu ứng dụng
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';
        $mail->setFrom('animehay.sbs@gmail.com', 'AnimeHay');
        $mail->addReplyTo('animehay.sbs@gmail.com', 'AnimeHay');
        $mail->isHTML(true);
        $mail->XMailer = 'AnimeHay Mailer';
        $mail->addCustomHeader('Precedence', 'bulk');
        $mail->addCustomHeader('List-Unsubscribe', '<mailto:animehay.sbs@gmail.com>');
    } catch (Exception $e) {
        // Xử lý lỗi cấu hình mail
    }
    return $mail;
}
