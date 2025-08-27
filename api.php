<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// API base URL
const PHIMAPI_BASE = 'https://phimapi.com';

function apiRequestRaw($url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Accept: application/json',
        'Content-Type: application/json'
    ]);
    
    $result = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode !== 200) {
        return null;
    }
    
    return json_decode($result, true);
}

// Lấy danh sách phim mới cập nhật (hoạt hình)
function getNewEpisodes($page = 1) {
    try {
        $url = 'https://phimapi.com/v1/api/danh-sach/hoat-hinh?page=' . $page . '&limit=24';
        $data = apiRequestRaw($url);
        if (!$data || !isset($data['data']['items'])) {
            return [];
        }
        return $data['data']['items'];
    } catch (Exception $e) {
        error_log("API Error: " . $e->getMessage());
        return [];
    }
}

// Lấy chi tiết phim
function getMovieById($id) {
    try {
        $url = PHIMAPI_BASE . '/v1/api/phim/' . $id;
        error_log("Calling API: " . $url);
        
        $data = apiRequestRaw($url);
        error_log("API Response: " . json_encode($data));
        
        return $data;
    } catch (Exception $e) {
        error_log("API Error: " . $e->getMessage());
        return null;
    }
}

// Lấy chi tiết phim bằng slug
function getMovieBySlug($slug) {
    try {
        $url = PHIMAPI_BASE . '/v1/api/phim/' . $slug;
        error_log("Calling API by slug: " . $url);
        
        $data = apiRequestRaw($url);
        error_log("API Response by slug: " . json_encode($data));
        
        return $data;
    } catch (Exception $e) {
        error_log("API Error by slug: " . $e->getMessage());
        return null;
    }
}

// Lấy phim hoạt hình theo thể loại
function getMoviesByCategory($category, $page = 1, $sort_field = 'modified.time', $sort_type = 'desc', $sort_lang = '', $country = '', $year = '', $limit = 24, $episode = '', $status = '') {
    try {
        // Sử dụng API danh-sach/hoat-hinh với filter theo thể loại
        $url = PHIMAPI_BASE . '/v1/api/danh-sach/hoat-hinh?page=' . $page . '&sort_field=' . $sort_field . '&sort_type=' . $sort_type . '&limit=' . $limit . '&category=' . $category;
        
        // Thêm các tham số tùy chọn nếu có
        if ($sort_lang) {
            $url .= '&sort_lang=' . $sort_lang;
        }
        if ($country) {
            $url .= '&country=' . $country;
        }
        if ($year) {
            $url .= '&year=' . $year;
        }
        if ($episode) {
            $url .= '&episode=' . $episode;
        }
        if ($status) {
            $url .= '&status=' . $status;
        }
        
        error_log("Calling API by category (hoat-hinh): " . $url);
        
        $data = apiRequestRaw($url);
        error_log("API Response by category (hoat-hinh): " . json_encode($data));
        
        return $data;
    } catch (Exception $e) {
        error_log("API Error by category (hoat-hinh): " . $e->getMessage());
        return null;
    }
}

// Xử lý request
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'get_new_episodes':
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $data = getNewEpisodes($page);
        if (empty($data)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Không thể lấy dữ liệu từ API',
                'data' => []
            ]);
        } else {
            echo json_encode([
                'status' => 'success',
                'data' => $data,
                'count' => count($data)
            ]);
        }
        break;
        
    case 'get_movie_detail':
        $id = $_GET['id'] ?? '';
        $slug = $_GET['slug'] ?? '';
        
        if ($id) {
            $data = getMovieById($id);
        } elseif ($slug) {
            $data = getMovieBySlug($slug);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Missing movie ID or slug'
            ]);
            break;
        }
        
        if ($data && isset($data['data']['item'])) {
            echo json_encode([
                'status' => 'success',
                'data' => $data['data']['item'],
                'episodes' => $data['data']['item']['episodes'] ?? []
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Không tìm thấy phim'
            ]);
        }
        break;
        
    case 'get_movies_by_category':
        $category = $_GET['category'] ?? '';
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $sort_field = $_GET['sort_field'] ?? 'modified.time';
        $sort_type = $_GET['sort_type'] ?? 'desc';
        $sort_lang = $_GET['sort_lang'] ?? '';
        $country = $_GET['country'] ?? '';
        $year = $_GET['year'] ?? '';
        $episode = $_GET['episode'] ?? '';
        $status = $_GET['status'] ?? '';
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 24;
        
        if (!$category) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Missing category parameter'
            ]);
            break;
        }
        
        $data = getMoviesByCategory($category, $page, $sort_field, $sort_type, $sort_lang, $country, $year, $limit, $episode, $status);
        
        if ($data && isset($data['data']['items'])) {
            echo json_encode([
                'status' => 'success',
                'data' => $data['data']['items'],
                'total' => $data['data']['total'] ?? 0,
                'total_pages' => $data['data']['totalPages'] ?? 1,
                'current_page' => $page,
                'count' => count($data['data']['items'])
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Không thể lấy dữ liệu phim theo thể loại',
                'data' => []
            ]);
        }
        break;
        
    default:
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid action'
        ]);
}
?> 