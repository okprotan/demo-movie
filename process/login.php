<?php
/**
 * File xử lý đăng nhập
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
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Validate dữ liệu
$errors = [];

// Kiểm tra email
if (empty($email)) {
    $errors[] = 'Vui lòng nhập email';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Email không hợp lệ';
}

// Kiểm tra mật khẩu
if (empty($password)) {
    $errors[] = 'Vui lòng nhập mật khẩu';
}

// Nếu có lỗi, redirect về trang đăng nhập với thông báo
if (!empty($errors)) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['login_errors'] = $errors;
    $_SESSION['login_data'] = [
        'email' => $email
    ];
    header('Location: ../dang-nhap.php');
    exit;
}

// Thực hiện đăng nhập
$result = $user->login($email, $password);

if ($result['success']) {
    // Đăng nhập thành công
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['login_success'] = $result['message'];

    // Redirect về trang chủ hoặc trang trước đó
    $redirect = $_SESSION['redirect_after_login'] ?? '../index.php';
    unset($_SESSION['redirect_after_login']); // Xóa redirect sau khi sử dụng

    header('Location: ' . $redirect);
    exit;
} else {
    // Đăng nhập thất bại
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['login_errors'] = [$result['message']];
    $_SESSION['login_data'] = [
        'email' => $email
    ];
    header('Location: ../dang-nhap.php');
    exit;
}
?>