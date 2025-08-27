<?php
/**
 * File cấu hình kết nối cơ sở dữ liệu
 * Database: animehay
 */

// Cấu hình cơ sở dữ liệu
define('DB_HOST', 'localhost');        // Host database
define('DB_NAME', 'animehay');         // Tên database
define('DB_USER', 'root');             // Username database
define('DB_PASS', '');                 // Password database (để trống nếu không có)
define('DB_CHARSET', 'utf8mb4');       // Charset

// Cấu hình khác
define('SITE_URL', 'http://localhost/animehay');  // thay bằng domain của bạn 
define('SITE_NAME', 'AnimeHay');       // Tên website
define('ADMIN_EMAIL', 'animehay.sbs@gmail.com'); // Email admin

// Timezone
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Error reporting (tắt trong production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

/**
 * Class Database để kết nối và thao tác với MySQL
 */
class Database {
    private $host = DB_HOST;
    private $db_name = DB_NAME;
    private $username = DB_USER;
    private $password = DB_PASS;
    private $charset = DB_CHARSET;
    private $conn;

    /**
     * Kết nối database
     */
    public function getConnection() {
        $this->conn = null;

        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=" . $this->charset;
            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
            
            return $this->conn;
        } catch(PDOException $e) {
            echo "Lỗi kết nối database: " . $e->getMessage();
            return null;
        }
    }

    /**
     * Kiểm tra kết nối
     */
    public function testConnection() {
        try {
            $conn = $this->getConnection();
            if ($conn) {
                echo "Kết nối database thành công!";
                return true;
            }
        } catch(Exception $e) {
            echo "Lỗi kết nối: " . $e->getMessage();
            return false;
        }
    }

    /**
     * Đóng kết nối
     */
    public function closeConnection() {
        $this->conn = null;
    }
}

/**
 * Class Query để thực hiện các truy vấn
 */
class Query {
    private $db;
    private $conn;

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }

    /**
     * Thực hiện truy vấn SELECT
     */
    public function select($sql, $params = []) {
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            echo "Lỗi truy vấn: " . $e->getMessage();
            return false;
        }
    }

    /**
     * Thực hiện truy vấn INSERT
     */
    public function insert($sql, $params = []) {
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);
            return $this->conn->lastInsertId();
        } catch(PDOException $e) {
            echo "Lỗi thêm dữ liệu: " . $e->getMessage();
            return false;
        }
    }

    /**
     * Thực hiện truy vấn UPDATE
     */
    public function update($sql, $params = []) {
        try {
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute($params);
        } catch(PDOException $e) {
            echo "Lỗi cập nhật: " . $e->getMessage();
            return false;
        }
    }

    /**
     * Thực hiện truy vấn DELETE
     */
    public function delete($sql, $params = []) {
        try {
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute($params);
        } catch(PDOException $e) {
            echo "Lỗi xóa: " . $e->getMessage();
            return false;
        }
    }

    /**
     * Thực hiện truy vấn tùy chỉnh
     */
    public function execute($sql, $params = []) {
        try {
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute($params);
        } catch(PDOException $e) {
            echo "Lỗi thực thi: " . $e->getMessage();
            return false;
        }
    }
}

/**
 * Hàm helper để lấy kết nối database
 */
function getDB() {
    static $db = null;
    if ($db === null) {
        $db = new Database();
    }
    return $db->getConnection();
}

/**
 * Hàm helper để tạo query object
 */
function getQuery() {
    return new Query();
}

/**
 * Hàm kiểm tra kết nối database
 */
function testDatabaseConnection() {
    $db = new Database();
    return $db->testConnection();
}

// Khởi tạo kết nối database khi load file
$database = new Database();
$query = new Query();

// Test kết nối (comment lại khi deploy production)
// testDatabaseConnection();
?>
