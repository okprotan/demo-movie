<?php
/**
 * File xử lý đăng xuất
 */

// Include các file cần thiết
require_once '../includes/User.php';

// Khởi tạo class User
$user = new User();

// Thực hiện đăng xuất
$result = $user->logout();

// Redirect về trang chủ
header('Location: ../index.php');
exit;
?> 