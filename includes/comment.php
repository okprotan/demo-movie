<?php
// includes/comment.php
require_once __DIR__ . '/User.php';
require_once __DIR__ . '/../config/config.php';

class Comment {
    private $db;
    public function __construct() {
        $this->db = new Database();
    }

    // Thêm bình luận mới
    public function add($movie_id, $user_id, $content, $parent_id = null) {
        $sql = "INSERT INTO comments (movie_id, user_id, content, parent_id) VALUES (?, ?, ?, ?)";
        return $this->db->insert($sql, [$movie_id, $user_id, $content, $parent_id]);
    }

    // Lấy danh sách bình luận (theo phim, phân trang, trả về HTML)
    public function getList($movie_id, $limit = 20, $offset = 0) {
        $sql = "SELECT c.*, u.nickname, u.avatar FROM comments c LEFT JOIN users u ON c.user_id = u.id WHERE c.movie_id = ? AND c.status = 'active' AND c.parent_id IS NULL ORDER BY c.created_at DESC LIMIT ? OFFSET ?";
        $comments = $this->db->select($sql, [$movie_id, $limit, $offset]);
        $count = $this->db->selectOne("SELECT COUNT(*) as cnt FROM comments WHERE movie_id = ? AND status = 'active' AND parent_id IS NULL", [$movie_id]);
        $html = '';
        foreach ($comments as $c) {
            $html .= $this->renderComment($c);
            $html .= $this->renderReplies($c['id']);
        }
        return ['html' => $html, 'count' => $count['cnt'] ?? 0];
    }

    // Lấy danh sách trả lời cho 1 bình luận
    public function renderReplies($parent_id) {
        $sql = "SELECT c.*, u.nickname, u.avatar FROM comments c LEFT JOIN users u ON c.user_id = u.id WHERE c.parent_id = ? AND c.status = 'active' ORDER BY c.created_at ASC";
        $replies = $this->db->select($sql, [$parent_id]);
        $html = '';
        foreach ($replies as $r) {
            $html .= '<div class="user-comment relative reply"><div class="flex bg-comment">';
            $html .= '<div class="left"><div class="avatar"><img src="' . htmlspecialchars($r['avatar'] ?: '/themes/img/avt.png') . '"></div></div>';
            $html .= '<div class="right"><div class="flex flex-column">';
            $html .= '<div class="flex flex-space-auto"><div class="nickname">' . htmlspecialchars($r['nickname']) . '</div></div>';
            $html .= '<div class="content">' . nl2br(htmlspecialchars($r['content'])) . '</div>';
            $html .= '<div class="flex fs-12"><div>' . $this->timeAgo($r['created_at']) . '</div></div>';
            $html .= '</div></div></div></div>';
        }
        return $html ? '<div class="frame-reply-comments">' . $html . '</div>' : '';
    }

    // Render 1 bình luận
    public function renderComment($c) {
        $html = '<div id="comment_' . $c['id'] . '" class="user-comment relative"><div class="flex bg-comment">';
        $html .= '<div class="left"><div class="avatar"><img src="' . htmlspecialchars($c['avatar'] ?: '/themes/img/avt.png') . '"></div></div>';
        $html .= '<div class="right"><div class="flex flex-column">';
        $html .= '<div class="flex flex-space-auto"><div class="nickname">' . htmlspecialchars($c['nickname']) . '</div></div>';
        $html .= '<div class="content">' . nl2br(htmlspecialchars($c['content'])) . '</div>';
        $html .= '<div class="flex fs-12"><a href="javascript:void(0)" onclick="showReplyEditor(' . $c['id'] . ')">Trả lời</a><div>' . $this->timeAgo($c['created_at']) . '</div></div>';
        $html .= '</div></div></div></div>';
        return $html;
    }

    // Hiển thị thời gian dạng "x phút trước"
    public function timeAgo($datetime) {
        $time = strtotime($datetime);
        $diff = time() - $time;
        if ($diff < 60) return $diff . ' giây trước';
        if ($diff < 3600) return floor($diff/60) . ' phút trước';
        if ($diff < 86400) return floor($diff/3600) . ' giờ trước';
        return date('d/m/Y', $time);
    }
}
