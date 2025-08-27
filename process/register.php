<?php
/**
 * File xử lý đăng ký tài khoản
 */

// Include các file cần thiết
require_once '../includes/User.php';

// Khởi tạo class User
$user = new User();

// Kiểm tra method POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../dang-nhap.php');
    exit;
}

// Lấy dữ liệu từ form
$nickname = trim($_POST['nickname'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$rePassword = $_POST['re_password'] ?? '';
$captcha = $_POST['capcha_hidden'] ?? '';

// Validate dữ liệu
$errors = [];

// Kiểm tra nickname
if (empty($nickname)) {
    $errors[] = 'Vui lòng nhập biệt danh';
} elseif (strlen($nickname) < 3 || strlen($nickname) > 50) {
    $errors[] = 'Biệt danh phải từ 3-50 ký tự';
} elseif (!preg_match('/^[a-zA-Z0-9_\-\u00C0-\u024F\s]+$/', $nickname)) {
    $errors[] = 'Biệt danh chỉ được chứa chữ cái, số, dấu gạch dưới và dấu gạch ngang';
}

// Kiểm tra email
if (empty($email)) {
    $errors[] = 'Vui lòng nhập email';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Email không hợp lệ';
}

// Kiểm tra mật khẩu
if (empty($password)) {
    $errors[] = 'Vui lòng nhập mật khẩu';
} elseif (strlen($password) < 6) {
    $errors[] = 'Mật khẩu phải có ít nhất 6 ký tự';
}

// Kiểm tra nhập lại mật khẩu
if (empty($rePassword)) {
    $errors[] = 'Vui lòng nhập lại mật khẩu';
} elseif ($password !== $rePassword) {
    $errors[] = 'Mật khẩu nhập lại không khớp';
}

// Kiểm tra captcha
if (empty($captcha)) {
    $errors[] = 'Vui lòng xác minh captcha';
} else {
    // Verify reCAPTCHA
    $secretKey = '6LdMRIwqAAAAAACZCDqKm0LlTYnQjz2OsUaNCh95';
    $verifyUrl = 'https://www.google.com/recaptcha/api/siteverify';
    
    $data = [
        'secret' => $secretKey,
        'response' => $captcha,
        'remoteip' => $_SERVER['REMOTE_ADDR']
    ];
    
    $options = [
        'http' => [
            'header' => "Content-type: application/x-www-form-urlencoded\r\n",
            'method' => 'POST',
            'content' => http_build_query($data)
        ]
    ];
    
    $context = stream_context_create($options);
    $result = file_get_contents($verifyUrl, false, $context);
    $response = json_decode($result, true);
    
    if (!$response['success']) {
        $errors[] = 'Xác minh captcha thất bại, vui lòng thử lại';
    }
}

// Nếu có lỗi, redirect về trang đăng ký với thông báo
if (!empty($errors)) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['register_errors'] = $errors;
    $_SESSION['register_data'] = [
        'nickname' => $nickname,
        'email' => $email
    ];
    header('Location: ../dang-ky.php');
    exit;
}

// Thực hiện đăng ký
$result = $user->register($nickname, $email, $password);

if ($result['success']) {
    // Đăng ký thành công
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['register_success'] = $result['message'];
    
    // Gửi email xác thực (sẽ implement sau)
    // sendVerificationEmail($email, $result['email_verify_token']);
    
    header('Location: ../dang-nhap.php');
    exit;
} else {
    // Đăng ký thất bại
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['register_errors'] = [$result['message']];
    $_SESSION['register_data'] = [
        'nickname' => $nickname,
        'email' => $email
    ];
    header('Location: ../dang-ky.php');
    exit;
}

/**
 * Hàm gửi email xác thực (sẽ implement sau)
 */
function sendVerificationEmail($email, $token) {
    // TODO: Implement email sending
    // Có thể sử dụng PHPMailer hoặc mail() function
    $verificationLink = SITE_URL . '/verify-email?token=' . $token;
    
    $subject = 'Xác thực tài khoản AnimeHay';
    $message = "
    <html>
    <head>
        <title>Xác thực tài khoản</title>
    </head>
    <body>
        <h2>Chào mừng bạn đến với AnimeHay!</h2>
        <p>Vui lòng click vào link bên dưới để xác thực tài khoản:</p>
        <p><a href='$verificationLink'>Xác thực tài khoản</a></p>
        <p>Hoặc copy link này vào trình duyệt: $verificationLink</p>
        <p>Link này sẽ hết hạn sau 24 giờ.</p>
        <p>Trân trọng,<br>Đội ngũ AnimeHay</p>
    </body>
    </html>
    ";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= 'From: AnimeHay <noreply@animehay.com>' . "\r\n";
    
    mail($email, $subject, $message, $headers);
}
?> 