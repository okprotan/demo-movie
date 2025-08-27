<?php
/**
 * Class User - Xử lý các thao tác với bảng users
 */
class User {
    private $db;
    private $query;

    public function __construct() {
        require_once dirname(__DIR__) . '/config/config.php';
        $this->db = new Database();
        $this->query = new Query();
    }

    /**
     * Đăng ký tài khoản mới
     */
    public function register($nickname, $email, $password) {
        try {
            // Kiểm tra email đã tồn tại chưa
            if ($this->emailExists($email)) {
                return ['success' => false, 'message' => 'Email đã được sử dụng'];
            }

            // Kiểm tra nickname đã tồn tại chưa
            if ($this->nicknameExists($nickname)) {
                return ['success' => false, 'message' => 'Biệt danh đã được sử dụng'];
            }

            // Hash mật khẩu
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Tạo token xác thực email
            $emailVerifyToken = bin2hex(random_bytes(32));

            // Thêm user mới
            $sql = "INSERT INTO users (nickname, email, password, email_verify_token, role, coins, exp, is_vip, is_active, banned, email_verified) 
                    VALUES (?, ?, ?, ?, 'user', 0, 0, 0, 1, 0, 0)";
            
            $userId = $this->query->insert($sql, [$nickname, $email, $hashedPassword, $emailVerifyToken]);

            if ($userId) {
                return [
                    'success' => true, 
                    'message' => 'Đăng ký thành công! Vui lòng kiểm tra email để xác thực tài khoản.',
                    'user_id' => $userId,
                    'email_verify_token' => $emailVerifyToken
                ];
            } else {
                return ['success' => false, 'message' => 'Có lỗi xảy ra khi đăng ký'];
            }

        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()];
        }
    }

    /**
     * Đăng nhập
     */
    public function login($email, $password) {
        try {
            // Lấy thông tin user theo email
            $sql = "SELECT * FROM users WHERE email = ? AND is_active = 1 AND banned = 0";
            $user = $this->query->select($sql, [$email]);

            if (empty($user)) {
                return ['success' => false, 'message' => 'Email hoặc mật khẩu không đúng'];
            }

            $user = $user[0];

            // Kiểm tra mật khẩu
            if (!password_verify($password, $user['password'])) {
                return ['success' => false, 'message' => 'Email hoặc mật khẩu không đúng'];
            }

            // Cập nhật thời gian đăng nhập cuối
            $this->updateLastLogin($user['id']);

            // Tạo session
            $this->createSession($user);

            return [
                'success' => true, 
                'message' => 'Đăng nhập thành công',
                'user' => $user
            ];

        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()];
        }
    }

    /**
     * Kiểm tra email đã tồn tại chưa
     */
    public function emailExists($email) {
        $sql = "SELECT COUNT(*) as count FROM users WHERE email = ?";
        $result = $this->query->select($sql, [$email]);
        return $result[0]['count'] > 0;
    }

    /**
     * Kiểm tra nickname đã tồn tại chưa
     */
    public function nicknameExists($nickname) {
        $sql = "SELECT COUNT(*) as count FROM users WHERE nickname = ?";
        $result = $this->query->select($sql, [$nickname]);
        return $result[0]['count'] > 0;
    }

    /**
     * Cập nhật thời gian đăng nhập cuối
     */
    private function updateLastLogin($userId) {
        $sql = "UPDATE users SET last_login = NOW() WHERE id = ?";
        $this->query->update($sql, [$userId]);
    }

    /**
     * Tạo session cho user
     */
    private function createSession($user) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nickname'] = $user['nickname'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_avatar'] = $user['avatar'];
        $_SESSION['user_is_vip'] = $user['is_vip'];
        $_SESSION['user_coins'] = $user['coins'];
        $_SESSION['user_exp'] = $user['exp'];
        $_SESSION['logged_in'] = true;
    }

    /**
     * Đăng xuất
     */
    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
        return ['success' => true, 'message' => 'Đăng xuất thành công'];
    }

    /**
     * Kiểm tra user đã đăng nhập chưa
     */
    public function isLoggedIn() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    /**
     * Lấy thông tin user hiện tại
     */
    public function getCurrentUser() {
        if (!$this->isLoggedIn()) {
            return null;
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return [
            'id' => $_SESSION['user_id'],
            'nickname' => $_SESSION['user_nickname'],
            'email' => $_SESSION['user_email'],
            'role' => $_SESSION['user_role'],
            'avatar' => $_SESSION['user_avatar'],
            'is_vip' => $_SESSION['user_is_vip'],
            'coins' => $_SESSION['user_coins'],
            'exp' => $_SESSION['user_exp']
        ];
    }

    /**
     * Kiểm tra user có phải admin không
     */
    public function isAdmin() {
        $user = $this->getCurrentUser();
        return $user && $user['role'] === 'admin';
    }

    /**
     * Lấy user theo ID
     */
    public function getUserById($id) {
        $sql = "SELECT * FROM users WHERE id = ?";
        $result = $this->query->select($sql, [$id]);
        return $result ? $result[0] : null;
    }

    /**
     * Cập nhật thông tin user
     */
    public function updateUser($userId, $data) {
        $allowedFields = ['nickname', 'avatar', 'coins', 'exp', 'is_vip', 'vip_expired', 'is_active', 'banned'];
        $updateFields = [];
        $params = [];

        foreach ($data as $field => $value) {
            if (in_array($field, $allowedFields)) {
                $updateFields[] = "$field = ?";
                $params[] = $value;
            }
        }

        if (empty($updateFields)) {
            return false;
        }

        $params[] = $userId;
        $sql = "UPDATE users SET " . implode(', ', $updateFields) . " WHERE id = ?";
        return $this->query->update($sql, $params);
    }

    /**
     * Cập nhật avatar người dùng đồng thời cập nhật session
     */
    public function updateAvatar($userId, $avatarUrl) {
        $sql = "UPDATE users SET avatar = ? WHERE id = ?";
        $ok = $this->query->update($sql, [$avatarUrl, $userId]);
        if ($ok) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $_SESSION['user_avatar'] = $avatarUrl;
        }
        $avatar = $_SESSION['user_avatar'] ?? '';
        if (empty($avatar)) {
            $base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'] . "/";
            $avatar = $base_url . 'themes/img/avt.png';
        }
        return [
            'id' => $_SESSION['user_id'],
            'nickname' => $_SESSION['nickname'],
            'email' => $_SESSION['email'],
            'avatar' => $avatar,
            'coins' => $_SESSION['coins'] ?? 0,
            'exp' => $_SESSION['exp'] ?? 0,
            'is_vip' => $_SESSION['is_vip'] ?? 0,
            'vip_expired' => $_SESSION['vip_expired'] ?? null,
            'is_active' => $_SESSION['is_active'] ?? 1,
            'banned' => $_SESSION['banned'] ?? 0,
            'created_at' => $_SESSION['created_at'] ?? null,
        ];

        $userId = $user[0]['id'];
        $updateSql = "UPDATE users SET email_verified = 1, email_verify_token = NULL WHERE id = ?";
        
        if ($this->query->update($updateSql, [$userId])) {
            return ['success' => true, 'message' => 'Xác thực email thành công!'];
        } else {
            return ['success' => false, 'message' => 'Có lỗi xảy ra khi xác thực email'];
        }
    }

    /**
     * Tạo token reset mật khẩu
     */
    public function createResetPasswordToken($email) {
        $sql = "SELECT id FROM users WHERE email = ? AND is_active = 1";
        $user = $this->query->select($sql, [$email]);

        if (empty($user)) {
            return ['success' => false, 'message' => 'Email không tồn tại hoặc tài khoản bị khóa'];
        }

        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $updateSql = "UPDATE users SET reset_password_token = ?, reset_password_expires = ? WHERE id = ?";
        
        if ($this->query->update($updateSql, [$token, $expires, $user[0]['id']])) {
            return ['success' => true, 'token' => $token, 'expires' => $expires];
        } else {
            return ['success' => false, 'message' => 'Có lỗi xảy ra'];
        }
    }

    /**
     * Reset mật khẩu
     */
    public function resetPassword($token, $newPassword) {
        $sql = "SELECT id FROM users WHERE reset_password_token = ? AND reset_password_expires > NOW()";
        $user = $this->query->select($sql, [$token]);

        if (empty($user)) {
            return ['success' => false, 'message' => 'Token không hợp lệ hoặc đã hết hạn'];
        }

        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $updateSql = "UPDATE users SET password = ?, reset_password_token = NULL, reset_password_expires = NULL WHERE id = ?";
        
        if ($this->query->update($updateSql, [$hashedPassword, $user[0]['id']])) {
            return ['success' => true, 'message' => 'Đặt lại mật khẩu thành công!'];
        } else {
            return ['success' => false, 'message' => 'Có lỗi xảy ra khi đặt lại mật khẩu'];
        }
    }

    /**
     * Tìm user theo email
     */
    public function findByEmail($email) {
        $sql = "SELECT * FROM users WHERE email = ? LIMIT 1";
        $result = $this->query->select($sql, [$email]);
        return !empty($result) ? $result[0] : null;
    }
}
?>