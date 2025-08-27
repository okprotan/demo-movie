<?php
header('Content-Type: application/json');
session_start();
require_once '../config/config.php';
require_once '../includes/FollowMovie.php';

$db = new Database();
$query = new Query();
$followMovie = new FollowMovie($db);

$data = json_decode(file_get_contents('php://input'), true);
$movieSlug = $data['movie_slug'] ?? '';
$userId = $_SESSION['user_id'] ?? null;

if (!$userId) {
    echo json_encode(['success' => false, 'message' => 'Bạn cần đăng nhập để theo dõi phim']);
    exit;
}

// Lấy thông tin phim từ bảng movies
$movieSql = "SELECT movie_name, movie_poster, total_episodes FROM movies WHERE movie_slug = ?";
$movieData = $query->select($movieSql, [$movieSlug]);
if (empty($movieData)) {
    echo json_encode(['success' => false, 'message' => 'Phim không tồn tại']);
    exit;
}

$movie = $movieData[0];
$movieName = $movie['movie_name'];
$moviePoster = $movie['movie_poster'];
// Chuyển đổi total_episodes sang số nguyên
$totalEpisodesRaw = $movie['total_episodes'];
if (is_numeric($totalEpisodesRaw)) {
    $totalEpisodes = intval($totalEpisodesRaw);
} else {
    // Nếu là chuỗi kiểu "12 Tập" hoặc "?? Tập" thì lấy số đầu tiên, nếu không có thì gán 0
    if (preg_match('/(\d+)/', $totalEpisodesRaw, $matches)) {
        $totalEpisodes = intval($matches[1]);
    } else {
        $totalEpisodes = 0;
    }
}

// Kiểm tra trạng thái theo dõi
$isFollowing = $followMovie->isFollowing($userId, $movieSlug);

if ($isFollowing) {
    // Nếu đang theo dõi thì bỏ theo dõi
    $result = $followMovie->removeFollow($userId, $movieSlug);
    $isFollowing = false;
    $message = 'Đã bỏ theo dõi';
} else {
    // Nếu chưa theo dõi thì thêm vào
    $result = $followMovie->addFollow($userId, $movieSlug, $movieName, $moviePoster, $totalEpisodes);
    $isFollowing = true;
    $message = 'Đã thêm vào danh sách theo dõi';
}

if ($result) {
    $followCount = $followMovie->getFollowCount($userId);
    echo json_encode([
        'success' => true,
        'is_following' => $isFollowing,
        'follow_count' => $followCount,
        'message' => $message
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Không thể cập nhật trạng thái theo dõi'
    ]);
}
exit;
