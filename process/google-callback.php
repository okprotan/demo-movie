<?php
// process/google-callback.php
session_start();
@ini_set('display_errors', '0');
@error_reporting(0);
// Bật buffer để có thể làm sạch output trước khi trả JSON
if (!ob_get_level()) {
    ob_start();
}
require_once __DIR__ . '/../config/google.php';
require_once __DIR__ . '/../includes/User.php';
require_once __DIR__ . '/../config/google-api/vendor/autoload.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['idtoken'])) {
    header('Content-Type: application/json; charset=UTF-8');
    $config = require __DIR__ . '/../config/google.php';
    $client = new Google_Client(['client_id' => $config['client_id']]);
    $payload = $client->verifyIdToken($_POST['idtoken']);
    if ($payload) {
        $email = $payload['email'];
        $name = $payload['name'];
        $avatar = $payload['picture'];
        $user = new User();
        $userData = $user->findByEmail($email);
        if ($userData) {
            if (ob_get_length()) {
                ob_clean();
            }
            // Thiết lập session theo chuẩn của hệ thống
            $_SESSION['user_id'] = $userData['id'];
            $_SESSION['user_nickname'] = $userData['nickname'];
            $_SESSION['user_email'] = $userData['email'];
            $_SESSION['user_role'] = $userData['role'] ?? 'user';
            $_SESSION['user_avatar'] = $userData['avatar'] ?? null;
            $_SESSION['user_is_vip'] = $userData['is_vip'] ?? 0;
            $_SESSION['user_coins'] = $userData['coins'] ?? 0;
            $_SESSION['user_exp'] = $userData['exp'] ?? 0;
            $_SESSION['logged_in'] = true;
            echo json_encode(['status' => 'login_success']);
        } else {
            // Tạo tài khoản mới
            $randomPassword = bin2hex(random_bytes(8));
            $attemptNickname = $name;
            $newUser = $user->register($attemptNickname, $email, $randomPassword);
            if (!(isset($newUser['success']) && $newUser['success'])) {
                // Nếu nickname trùng, thử tạo nickname khác
                $attemptNickname = trim($name . ' ' . substr(bin2hex(random_bytes(2)), 0, 4));
                $newUser = $user->register($attemptNickname, $email, $randomPassword);
            }
            if (isset($newUser['success']) && $newUser['success']) {
                // Lấy lại thông tin user vừa tạo
                $createdUser = $user->findByEmail($email);
                if ($createdUser) {
                    if (ob_get_length()) {
                        ob_clean();
                    }
                    $_SESSION['user_id'] = $createdUser['id'];
                    $_SESSION['user_nickname'] = $createdUser['nickname'];
                    $_SESSION['user_email'] = $createdUser['email'];
                    $_SESSION['user_role'] = $createdUser['role'] ?? 'user';
                    $_SESSION['user_avatar'] = $createdUser['avatar'] ?? $avatar ?? null;
                    $_SESSION['user_is_vip'] = $createdUser['is_vip'] ?? 0;
                    $_SESSION['user_coins'] = $createdUser['coins'] ?? 0;
                    $_SESSION['user_exp'] = $createdUser['exp'] ?? 0;
                    $_SESSION['logged_in'] = true;
                    echo json_encode(['status' => 'login_success']);
                } else {
                    if (ob_get_length()) {
                        ob_clean();
                    }
                    echo json_encode(['status' => 'login_failed']);
                }
            } else {
                if (ob_get_length()) {
                    ob_clean();
                }
                echo json_encode(['status' => 'login_failed']);
            }
        }
    } else {
        if (ob_get_length()) {
            ob_clean();
        }
        echo json_encode(['status' => 'login_failed']);
    }
    exit;
}

// Nếu truy cập trực tiếp (GET) hoặc không hợp lệ, chuyển về trang chủ
header('Location: ../index.php');
exit;