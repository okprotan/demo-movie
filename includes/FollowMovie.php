<?php

class FollowMovie {
    private $db;
    private $query;
    
    public function __construct($db) {
        $this->db = $db;
        $this->query = new Query();
    }
    
    /**
     * Thêm phim vào danh sách theo dõi
     */
    public function addFollow($userId, $movieSlug, $movieName, $moviePoster = null, $totalEpisodes = null) {
        try {
            $sql = "INSERT INTO follow_movies (user_id, movie_slug, movie_name, movie_poster, total_episodes, status) 
                    VALUES (?, ?, ?, ?, ?, 'watching') 
                    ON DUPLICATE KEY UPDATE 
                    movie_name = VALUES(movie_name), 
                    movie_poster = VALUES(movie_poster), 
                    total_episodes = VALUES(total_episodes),
                    updated_at = CURRENT_TIMESTAMP";
            $result = $this->query->insert($sql, [$userId, $movieSlug, $movieName, $moviePoster, $totalEpisodes]);
            if ($result === false) {
                error_log('SQL Insert follow_movies failed: ' . $sql . ' | Params: ' . json_encode([$userId, $movieSlug, $movieName, $moviePoster, $totalEpisodes]));
            }
            return $result !== false;
        } catch (Exception $e) {
            error_log("Error adding follow: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Xóa phim khỏi danh sách theo dõi
     */
    public function removeFollow($userId, $movieSlug) {
        try {
            $sql = "DELETE FROM follow_movies WHERE user_id = ? AND movie_slug = ?";
            return $this->query->delete($sql, [$userId, $movieSlug]);
        } catch (Exception $e) {
            error_log("Error removing follow: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Kiểm tra xem người dùng có đang theo dõi phim không
     */
    public function isFollowing($userId, $movieSlug) {
        try {
            $sql = "SELECT id FROM follow_movies WHERE user_id = ? AND movie_slug = ?";
            $result = $this->query->select($sql, [$userId, $movieSlug]);
            return !empty($result);
        } catch (Exception $e) {
            error_log("Error checking follow: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Lấy danh sách phim đang theo dõi của người dùng
     */
    public function getFollowedMovies($userId, $status = null, $limit = 1000, $offset = 0, $orderBy = 'updated_at', $orderDir = 'DESC') {
        try {
            $allowedOrderBy = ['updated_at', 'created_at'];
            $allowedOrderDir = ['ASC', 'DESC'];
            $orderBy = in_array($orderBy, $allowedOrderBy, true) ? $orderBy : 'updated_at';
            $orderDir = in_array(strtoupper($orderDir), $allowedOrderDir, true) ? strtoupper($orderDir) : 'DESC';

            $sql = "SELECT * FROM follow_movies WHERE user_id = ?";
            $params = [$userId];
            
            if ($status) {
                $sql .= " AND status = ?";
                $params[] = $status;
            }
            
            $sql .= " ORDER BY $orderBy $orderDir LIMIT ? OFFSET ?";
            $params[] = (int)$limit;
            $params[] = (int)$offset;
            
            return $this->query->select($sql, $params);
        } catch (Exception $e) {
            error_log("Error getting followed movies: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Cập nhật trạng thái theo dõi
     */
    public function updateStatus($userId, $movieSlug, $status) {
        try {
            $sql = "UPDATE follow_movies SET status = ?, updated_at = CURRENT_TIMESTAMP 
                    WHERE user_id = ? AND movie_slug = ?";
            return $this->query->update($sql, [$status, $userId, $movieSlug]);
        } catch (Exception $e) {
            error_log("Error updating status: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Cập nhật tập cuối cùng đã xem
     */
    public function updateLastEpisode($userId, $movieSlug, $lastEpisode) {
        try {
            $sql = "UPDATE follow_movies SET last_episode = ?, updated_at = CURRENT_TIMESTAMP 
                    WHERE user_id = ? AND movie_slug = ?";
            return $this->query->update($sql, [$lastEpisode, $userId, $movieSlug]);
        } catch (Exception $e) {
            error_log("Error updating last episode: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Lấy số lượng phim đang theo dõi
     */
    public function getFollowCount($userId, $status = null) {
        try {
            $sql = "SELECT COUNT(*) as count FROM follow_movies WHERE user_id = ?";
            $params = [$userId];
            
            if ($status) {
                $sql .= " AND status = ?";
                $params[] = $status;
            }
            
            $result = $this->query->select($sql, $params);
            return $result[0]['count'] ?? 0;
        } catch (Exception $e) {
            error_log("Error getting follow count: " . $e->getMessage());
            return 0;
        }
    }
}
?> 