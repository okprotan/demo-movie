<?php
// process/comment.php
session_start();
require_once __DIR__ . '/../includes/comment.php';

$comment = new Comment();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'error' => 'Bạn cần đăng nhập để bình luận']);
        exit;
    }
    // Hỗ trợ nhận cả application/json và form-data
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    if (stripos($contentType, 'application/json') !== false) {
        $data = json_decode(file_get_contents('php://input'), true);
        $movie_id = intval($data['movie_id'] ?? 0);
        $content = trim($data['content'] ?? '');
        $parent_id = isset($data['parent_id']) ? intval($data['parent_id']) : null;
    } else {
        $movie_id = intval($_POST['movie_id'] ?? 0);
        $content = trim($_POST['content'] ?? '');
        $parent_id = isset($_POST['parent_id']) ? intval($_POST['parent_id']) : null;
    }
    if (!$movie_id || !$content) {
        echo json_encode(['success' => false, 'error' => 'Thiếu thông tin']);
        exit;
    }
    $user_id = $_SESSION['user_id'];
    $ok = $comment->add($movie_id, $user_id, $content, $parent_id);
    if ($ok) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Không gửi được bình luận']);
    }
    exit;
}

// GET: lấy danh sách bình luận
$movie_id = intval($_GET['movie_id'] ?? 0);
if ($movie_id) {
    $list = $comment->getList($movie_id, 20, 0);
    echo json_encode(['success' => true, 'html' => $list['html'], 'count' => $list['count']]);
    exit;
}
echo json_encode(['success' => false, 'error' => 'Thiếu thông tin phim']);
