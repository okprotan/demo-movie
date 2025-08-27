<?php
session_start();
require_once 'includes/User.php';
$user = new User();
$currentUser = $user->getCurrentUser();

// Lấy ID hoặc slug phim từ URL parameter
$movie_id = isset($_GET['id']) ? $_GET['id'] : '';
$movie_slug = isset($_GET['slug']) ? $_GET['slug'] : '';

// Kết nối database để lưu/lấy thông tin phim
require_once 'config/config.php';
$db = new Database();
$query = new Query();

// Khởi tạo biến cho thông tin phim
$movie_data = null;
$episodes_data = [];

if ($movie_id || $movie_slug) {
    // Gọi API để lấy thông tin phim - sử dụng v1/api endpoint
    $identifier = $movie_slug ?: $movie_id;
    $api_url = "https://phimapi.com/v1/api/phim/{$identifier}";

    // Debug: log API call
    error_log("Calling API: " . $api_url);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $api_url);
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
    $curlError = curl_error($ch);
    curl_close($ch);

    // Debug: log response
    error_log("HTTP Code: " . $httpCode);
    if ($curlError) {
        error_log("CURL Error: " . $curlError);
    }
    error_log("API Response: " . substr($result, 0, 500));

    if ($httpCode === 200) {
        $api_response = json_decode($result, true);
        if ($api_response && isset($api_response['data']['item'])) {
            $movie_data = $api_response['data']['item'];
            $episodes_data = $api_response['data']['item']['episodes'] ?? [];
            // Đảm bảo có movie_id từ dữ liệu API
            if (empty($movie_id) && isset($movie_data['_id'])) {
                $movie_id = $movie_data['_id'];
            }
            error_log("✅ API call successful - Movie: " . $movie_data['name'] . " - ID: " . $movie_id);

            // Lưu thông tin phim vào CSDL
            try {
                $movieSlug = $movie_data['slug'] ?? $movie_id;
                $movieName = $movie_data['name'] ?? '';
                $originName = $movie_data['origin_name'] ?? '';
                $moviePoster = $movie_data['poster_url'] ?? '';
                $totalEpisodes = $movie_data['time'] ?? '';
                $status = $movie_data['status'] ?? '';
                $year = $movie_data['year'] ?? '';
                $content = $movie_data['content'] ?? '';
                $voteAverage = $movie_data['tmdb']['vote_average'] ?? null;
                $voteCount = $movie_data['tmdb']['vote_count'] ?? null;
                $category = json_encode($movie_data['category'] ?? []);

                // Kiểm tra xem phim đã có trong CSDL chưa
                $checkSql = "SELECT id, movie_name, movie_poster, total_episodes, status, year, content, vote_average, vote_count, category FROM movies WHERE movie_slug = ?";
                $existingMovie = $query->select($checkSql, [$movieSlug]);

                if (empty($existingMovie)) {
                    // Thêm phim mới vào CSDL
                    $insertSql = "INSERT INTO movies (movie_slug, movie_name, origin_name, movie_poster, total_episodes, status, year, content, vote_average, vote_count, category) 
                              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                    $insertResult = $query->insert($insertSql, [$movieSlug, $movieName, $originName, $moviePoster, $totalEpisodes, $status, $year, $content, $voteAverage, $voteCount, $category]);
                    if ($insertResult) {
                        error_log("✅ Movie saved to database: " . $movieName);
                    }
                } else {
                    // Kiểm tra xem thông tin có thay đổi không
                    $existing = $existingMovie[0];
                    $hasChanges = false;

                    if (
                        $existing['movie_name'] !== $movieName ||
                        $existing['movie_poster'] !== $moviePoster ||
                        $existing['total_episodes'] !== $totalEpisodes ||
                        $existing['status'] !== $status ||
                        $existing['year'] !== $year ||
                        $existing['content'] !== $content ||
                        $existing['vote_average'] != $voteAverage ||
                        $existing['vote_count'] != $voteCount ||
                        $existing['category'] !== $category
                    ) {

                        $hasChanges = true;
                    }

                    if ($hasChanges) {
                        // Cập nhật thông tin phim
                        $updateSql = "UPDATE movies SET 
                                  movie_name = ?, origin_name = ?, movie_poster = ?, total_episodes = ?, 
                                  status = ?, year = ?, content = ?, vote_average = ?, vote_count = ?, 
                                  category = ?, last_updated = CURRENT_TIMESTAMP 
                                  WHERE movie_slug = ?";
                        $updateResult = $query->update($updateSql, [$movieName, $originName, $moviePoster, $totalEpisodes, $status, $year, $content, $voteAverage, $voteCount, $category, $movieSlug]);
                        if ($updateResult) {
                            error_log("✅ Movie updated in database: " . $movieName);
                        }
                    } else {
                        error_log("✅ Movie already exists and no changes detected: " . $movieName);
                    }
                }
            } catch (Exception $e) {
                error_log("❌ Error saving movie to database: " . $e->getMessage());
            }
        } else {
            error_log("❌ API response invalid format");
        }
    } else {
        error_log("❌ API call failed - HTTP Code: " . $httpCode);
    }
}

// Fallback data nếu không lấy được từ API
if (!$movie_data) {
    error_log("⚠️ Using fallback data - API call failed or no data returned");
    $movie_data = [
        'name' => 'Necronomico no Cosmic Horror Show',
        'origin_name' => 'Necronomico and the Cosmic Horror Show',
        'content' => 'Một cô gái tuổi teen nuôi ước mơ trở thành streamer, cùng cô bạn thân và đối thủ không đội trời chung, cùng nhau bước vào một tựa game thực tế ảo hoàn toàn mới! Bộ ba nữ sinh nhanh chóng bị cuốn vào một thế giới ảo đầy màu sắc – nơi mọi thứ vừa vui đến mức phát cuồng, vừa điên rồ đến mức khó lường!',
        'poster_url' => 'https://animehay.sbs//upload/poster/4395.jpg',
        'status' => 'Đang tiến hành',
        'year' => '2025',
        'time' => '?? Tập',
        'tmdb' => ['vote_average' => 4.3, 'vote_count' => 12],
        'category' => [['name' => 'Anime', 'slug' => 'anime-1']]
    ];
} else {
    error_log("✅ Using real API data - Movie: " . $movie_data['name']);
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <title>
        Phim <?php echo htmlspecialchars($movie_data['name'] ?? 'Unknown'); ?> || AnimeHay </title>
    <meta name="description"
        content="Phim <?php echo htmlspecialchars($movie_data['name'] ?? 'Unknown'); ?> vietsub, tiếng việt. <?php echo htmlspecialchars(substr($movie_data['content'] ?? '', 0, 150)); ?>..." />
    <link rel="canonical"
        href="https://animehay.sbs/thong-tin-phim/<?php echo $movie_data['slug'] ?? 'movie'; ?>-<?php echo $movie_id; ?>.html" />
    <link rel="icon" href="https://animehay.sbs/themes/img/favicon.ico" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta charset="utf-8">
    <meta property="og:type" content="website" />
    <meta property="og:title"
        content="Phim <?php echo htmlspecialchars($movie_data['name'] ?? 'Unknown'); ?> || AnimeHay" />
    <meta property="og:description"
        content="Phim <?php echo htmlspecialchars($movie_data['name'] ?? 'Unknown'); ?> vietsub, tiếng việt. <?php echo htmlspecialchars(substr($movie_data['content'] ?? '', 0, 150)); ?>..." />
    <meta property="og:image"
        content="<?php echo htmlspecialchars($movie_data['poster_url'] ?? 'https://animehay.sbs//upload/poster/4395.jpg'); ?>" />
    <meta property="og:site_name" content="animehay.in" />
    <meta property="og:url"
        content="https://animehay.sbs/thong-tin-phim/<?php echo $movie_data['slug'] ?? 'movie'; ?>-<?php echo $movie_id; ?>.html" />
    <meta property="og:locale" content="vi_VN" />
    <meta name="robots" content="index, follow, noodp">
    <link href="https://animehay.sbs/themes/styles/css.css?v=1.5.8" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/polyfill/v3/polyfill.js"></script>
    <script type="text/javascript" src="https://animehay.sbs/themes/js_ob/axios.min.js?v=1.7.9"></script>
    <link href="https://animehay.sbs/themes/styles/dark.css?v=1.5.8" rel="stylesheet" />
    <script type="text/javascript" src="https://animehay.sbs/themes/js_ob/sweetalert2.min.js?v=1.7.9"></script>
    <script type="text/javascript" src="https://animehay.sbs/themes/js_ob/object.js?v=1.7.9"></script>
    <script type="text/javascript" src="https://animehay.sbs/themes/js_ob/class.js?v=1.7.9"></script>
    <script type="text/javascript" src="https://animehay.sbs/themes/js_ob/function.js?v=1.7.9"></script>
</head>

<body class="scroll-bar">

    <div id="fb-root"></div>
    <div id="ah_wrapper">
        <?php include('header.php'); ?>
        <div class="ah_content">
            <?php if (isset($_GET['debug']) && $_GET['debug'] === '1'): ?>
                <div style="background: #f0f0f0; padding: 10px; margin: 10px; border: 1px solid #ccc;">
                    <h3>Debug Info:</h3>
                    <p>Movie ID: <?php echo $movie_id ?: 'N/A'; ?></p>
                    <p>Movie Slug: <?php echo $movie_slug ?: 'N/A'; ?></p>
                    <p>API URL: <?php echo $api_url ?? 'N/A'; ?></p>
                    <p>Movie Data: <?php echo $movie_data ? 'Loaded' : 'Not loaded'; ?></p>
                    <p>Episodes Count: <?php echo count($episodes_data); ?></p>
                    <?php if ($movie_data): ?>
                        <p>Movie Name: <?php echo $movie_data['name'] ?? 'N/A'; ?></p>
                        <p>Movie Slug: <?php echo $movie_data['slug'] ?? 'N/A'; ?></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <div class="bg-black padding-10">
                <p>Hãy luôn truy cập tên miền <a href="https://animehay.tv/"><span
                            class="color-red-2">AnimeHay.Tv</span></a> Hoặc <a href="https://ahay.in/"><span
                            class="color-red-2">Ahay.in</span></a> để được chuyển hướng tới tên miền mới nhất kể cả khi
                    bị chặn</p>
            </div>
            <!-- <div class="noti-info bg-red">Hiện tại đang đứt cáp, một số khung giờ cao điểm nhà mạng sẽ bóp băng thông và gần như khó thể xem, bạn có thể quay lại vào thời điểm khác để xem mượt hơn, server FBO sẽ trở lại sớm</div> -->
            <div id="top-banner" class="align-center">

            </div>
            <div class="info-movie">
                <div id="modal" class="modal" style="display:none">
                    <div>
                        <div>Đánh giá phim</div>
                        <a href="javascript:$modal.toggleModal()"><span class="material-icons-round margin-0-5">
                                close
                            </span></a>
                    </div>
                    <div>
                        <div class="rated-star flex flex-hozi-center flex-ver-center">
                            <span rate='1'><span class="material-icons-round">star</span></span><span rate='2'><span
                                    class="material-icons-round">star</span></span><span rate='3'><span
                                    class="material-icons-round">star</span></span><span rate='4'><span
                                    class="material-icons-round">star</span></span>
                            <span rate='5'><span class="material-icons-round">star</span></span><span rate='6'><span
                                    class="material-icons-round">star</span></span><span rate='7'><span
                                    class="material-icons-round">star</span></span><span rate='8'><span
                                    class="material-icons-round">star</span></span>
                            <span rate='9'><span class="material-icons-round">star</span></span><span rate='10'><span
                                    class="material-icons-round">star</span></span>
                        </div>

                    </div>
                </div>
                <h1 class="heading_movie"><?php echo htmlspecialchars($movie_data['name'] ?? 'Unknown'); ?></h1>
                <div class="head ah-frame-bg">
                    <div class="first">
                        <?php
                        // Sửa lại logic lấy poster ảnh bìa
                        $poster = '/themes/img/default-poster.jpg';
                        if (!empty($movie_data['poster_url'])) {
                            if (strpos($movie_data['poster_url'], 'http') === 0) {
                                // Nếu là link đầy đủ, dùng trực tiếp qua image.php
                                $poster = 'https://phimapi.com/image.php?url=' . $movie_data['poster_url'];
                            } else {
                                // Nếu là tên file, ghép với phimimg.com
                                $poster = 'https://phimapi.com/image.php?url=https://phimimg.com/' . $movie_data['poster_url'];
                            }
                        } else if (!empty($movie_data['poster'])) {
                            $poster = 'https://phimapi.com/image.php?url=' . $movie_data['poster'];
                        } else if (!empty($movie_data['thumb'])) {
                            $poster = 'https://phimapi.com/image.php?url=' . $movie_data['thumb'];
                        } else if (!empty($movie_data['image'])) {
                            $poster = 'https://phimapi.com/image.php?url=' . $movie_data['image'];
                        }
                        ?>
                        <img src="<?php echo htmlspecialchars($poster); ?>"
                            alt="<?php echo htmlspecialchars($movie_data['name'] ?? 'Unknown'); ?>"
                            onerror="this.src='/themes/img/default-poster.jpg'" />
                    </div>
                    <div class="last">
                        <div class="name_other">
                            <div>Tên khác</div>
                            <div><?php echo htmlspecialchars($movie_data['origin_name'] ?? 'Đang cập nhật'); ?></div>
                        </div>
                        <div class="list_cate">
                            <div>Thể loại</div>
                            <div>
                                <?php if (isset($movie_data['category']) && is_array($movie_data['category'])): ?>
                                    <?php foreach ($movie_data['category'] as $index => $category): ?>
                                        <a
                                            href="/the-loai/<?php echo htmlspecialchars($category['slug'] ?? 'anime-1'); ?>.html">
                                            <?php echo htmlspecialchars($category['name'] ?? 'Anime'); ?>
                                        </a><?php echo ($index < count($movie_data['category']) - 1) ? ', ' : ''; ?>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <a href="/the-loai/anime-1.html">Anime</a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="status">
                            <div>Trạng thái</div>
                            <div>
                                <?php
                                $status = $movie_data['status'] ?? 'Đang tiến hành';
                                if ($status === 'completed') {
                                    echo 'Hoàn thành';
                                } elseif ($status === 'ongoing') {
                                    echo 'Đang tiến hành';
                                } else {
                                    echo htmlspecialchars($status);
                                }
                                ?>
                            </div>
                        </div>
                        <div class="score">
                            <div>Điểm</div>
                            <div>
                                <?php
                                $vote_average = isset($movie_data['tmdb']['vote_average']) ? $movie_data['tmdb']['vote_average'] : '';
                                $vote_count = isset($movie_data['tmdb']['vote_count']) ? $movie_data['tmdb']['vote_count'] : '';
                                if ($vote_average !== '' && $vote_count !== '') {
                                    echo number_format($vote_average, 1) . ' || ' . $vote_count . ' đánh giá';
                                } else {
                                    echo 'Đang cập nhật';
                                }
                                ?>
                            </div>
                        </div>
                        <div class="update_time">
                            <div>Phát hành</div>
                            <div>
                                <?php echo htmlspecialchars($movie_data['year'] ?? 'Đang cập nhật'); ?>
                            </div>
                        </div>
                        <div class="duration">
                            <div>Thời lượng</div>
                            <div>
                                <?php echo htmlspecialchars($movie_data['time'] ?? '?? Tập'); ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex ah-frame-bg flex-wrap">
                    <div class="flex flex-wrap flex-1">
                        <?php
                        $first_episode_name = '1';
                        if (!empty($episodes_data)) {
                            $first_server = $episodes_data[0] ?? null;
                            if ($first_server && isset($first_server['server_data']) && !empty($first_server['server_data'])) {
                                $first_episode = $first_server['server_data'][0] ?? null;
                                if ($first_episode && isset($first_episode['name'])) {
                                    $first_episode_name = $first_episode['name'];
                                }
                            }
                        }
                        ?>
                        <a href="xem-phim.php?slug=<?php echo $movie_data['slug'] ?? $movie_id; ?>&episode=<?php echo urlencode($first_episode_name); ?>"
                            class="padding-5-15 fs-35 button-default fw-500 fs-15 flex flex-hozi-center bg-lochinvar"
                            title="Xem Ngay"><span class="material-icons-round">play_circle_outline</span></a>
                        <a href="javascript:void(0)" id="toggle_follow"
                            class="bg-green padding-5-15 fs-35 button-default fw-500 fs-15 flex flex-hozi-center"
                            title="Theo dõi phim này"><span class="material-icons-round">bookmark_add</span></a>
                    </div>
                    <div class="last">
                        <div id="rated"
                            class="bg-orange padding-5-15 fs-35 button-default fw-500 fs-15 flex flex-hozi-center"><span
                                class="material-icons-round">
                                stars
                            </span></div>
                    </div>
                </div>

                <div class="body">
                    <div class="list_episode ah-frame-bg">
                        <div class="heading flex flex-space-auto fw-700">
                            <span>Danh sách tập</span>
                            <span id="newest-ep-is-readed" class="fs-13"></span>
                        </div>
                        <div class="list-item-episode scroll-bar">
                            <?php
                            // Chỉ lấy tập từ server Vietsub
                            if (!empty($episodes_data)) {
                                foreach ($episodes_data as $server) {
                                    if (
                                        isset($server['server_name']) &&
                                        (stripos($server['server_name'], 'Vietsub') !== false)
                                        && isset($server['server_data']) && is_array($server['server_data'])
                                    ) {
                                        foreach ($server['server_data'] as $episode) {
                                            if (isset($episode['name'])) {
                                                $episode_number = preg_replace('/^Tập\s*0*/', '', $episode['name']);
                                                echo '<a href="xem-phim.php?slug=' . ($movie_data['slug'] ?? $movie_id) . '&episode=' . urlencode($episode['name']) . '" title="' . htmlspecialchars($episode['name']) . '"><span>' . htmlspecialchars($episode_number) . '</span></a>';
                                            }
                                        }
                                        // Chỉ lấy 1 server Vietsub đầu tiên
                                        break;
                                    }
                                }
                            } else {
                                echo '<a href="xem-phim.php?id=' . $movie_id . '" title="Tập 1"><span>1</span></a>';
                            }
                            ?>
                        </div>
                    </div>
                    <div class="desc ah-frame-bg">
                        <div>
                            <h2 class="heading">
                                Nội dung
                            </h2>
                        </div>
                        <div>
                            <?php echo htmlspecialchars($movie_data['content'] ?? 'Đang cập nhật nội dung...'); ?>
                        </div>
                    </div>
                </div>


                <div class="ah-frame-bg">
                    <div class="flex flex-space-auto">
                        <div class="fw-700 fs-16 color-yellow-2 flex flex-hozi-center"><span
                                class="material-icons-round margin-0-5">
                                comment
                            </span>Bình luận (0)</div>
                        <div id="refresh-comments" class="cursor-pointer"><span
                                class="material-icons-round fs-35">refresh</span></div>
                    </div>
                    <?php if ($currentUser): ?>
                        <div id="frame-comment">
                            <div class="comment-editor relative flex flex-column margin-t-10">
                                <textarea class="content-of-comment" placeholder="Nhập bình luận của bạn tại đây" rows="3"
                                    maxlength="5000"></textarea>
                                <div class="tool-bar flex flex-space-auto">
                                    <div>
                                        <div class="add-emoji button-default color-white">
                                            <span class="material-icons-round">emoji_emotions</span>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="add-comment button-default bg-red color-white">Gửi</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="flex flex-ver-center fw-500">
                            <a href="dang-nhap.php" class="button-default bg-red">Đăng nhập để bình luận</a>
                        </div>
                    <?php endif; ?>
                    <div id="comments" class="margin-t-10">
                    </div>

                </div>
                <div class="movie-recommend ah-frame-bg">
                    <div>
                        <h2 class="heading">Phim gợi ý</h2>
                    </div>
                    <div>
                        <div class="movies-list ah-frame-bg">
                            <?php
                            // Tối ưu: chỉ lấy phim từ 1 thể loại đầu tiên
                            $suggest_movies = [];
                            $cat_slug = '';
                            if (isset($movie_data['category']) && is_array($movie_data['category']) && !empty($movie_data['category'][0]['slug'])) {
                                $cat_slug = $movie_data['category'][0]['slug'];
                            }
                            if (!empty($cat_slug)) {
                                $api_suggest_url = "https://phimapi.com/v1/api/danh-sach/hoat-hinh?category={$cat_slug}&limit=20";
                                $ch2 = curl_init();
                                curl_setopt($ch2, CURLOPT_URL, $api_suggest_url);
                                curl_setopt($ch2, CURLOPT_RETURNTRANSFER, 1);
                                curl_setopt($ch2, CURLOPT_TIMEOUT, 10);
                                curl_setopt($ch2, CURLOPT_USERAGENT, 'Mozilla/5.0');
                                curl_setopt($ch2, CURLOPT_FOLLOWLOCATION, true);
                                curl_setopt($ch2, CURLOPT_SSL_VERIFYPEER, false);
                                curl_setopt($ch2, CURLOPT_HTTPHEADER, [
                                    'Accept: application/json',
                                    'Content-Type: application/json'
                                ]);
                                $result2 = curl_exec($ch2);
                                curl_close($ch2);
                                $api_suggest = json_decode($result2, true);
                                if ($api_suggest && isset($api_suggest['data']['items']) && is_array($api_suggest['data']['items'])) {
                                    foreach ($api_suggest['data']['items'] as $item) {
                                        // Loại bỏ phim hiện tại và phim trùng slug
                                        if ($item['slug'] !== $movie_data['slug'] && !empty($item['poster_url'])) {
                                            $suggest_movies[$item['slug']] = $item;
                                        }
                                    }
                                }
                            }
                            // Random 10 phim gợi ý có poster
                            $suggest_movies = array_values($suggest_movies);
                            if (!empty($suggest_movies)) {
                                shuffle($suggest_movies);
                                $suggest_movies = array_slice($suggest_movies, 0, 10);
                                foreach ($suggest_movies as $item) {
                                    $ep_latest = $item['episode_current'] ?? '';
                                    $score = isset($item['tmdb']['vote_average']) ? $item['tmdb']['vote_average'] : '';
                                    // Sử dụng image.php để chuyển đổi ảnh sang webp
                                    $poster = '/themes/img/default-poster.jpg';
                                    if (!empty($item['poster_url'])) {
                                        $poster = 'https://phimapi.com/image.php?url=https://phimimg.com/' . $item['poster_url'];
                                    } else if (!empty($item['poster'])) {
                                        $poster = 'https://phimapi.com/image.php?url=' . $item['poster'];
                                    } else if (!empty($item['thumb'])) {
                                        $poster = 'https://phimapi.com/image.php?url=' . $item['thumb'];
                                    } else if (!empty($item['image'])) {
                                        $poster = 'https://phimapi.com/image.php?url=' . $item['image'];
                                    }
                                    echo '<div class="movie-item" id="movie-id-' . htmlspecialchars($item['_id']) . '">';
                                    echo '<div class="episode-latest"><a href="/xem-phim.php?slug=' . htmlspecialchars($item['slug']) . '&episode=1"><span>' . htmlspecialchars($ep_latest) . '</span></a></div>';
                                    echo '<a href="/thong-tin-phim.php?slug=' . htmlspecialchars($item['slug']) . '" title="' . htmlspecialchars($item['name']) . '">';
                                    echo '<div><img src="' . htmlspecialchars($poster) . '" alt="Phim ' . htmlspecialchars($item['name']) . '" onerror="this.src=\'/themes/img/default-poster.jpg\'" /></div>';
                                    echo '<div class="score">' . htmlspecialchars($score) . '</div>';
                                    echo '<div class="name-movie">' . htmlspecialchars($item['name']) . '</div>';
                                    echo '</a></div>';
                                }
                            } else {
                                echo '<div>Không có phim gợi ý cùng thể loại.</div>';
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            <script type="text/javascript" src="https://animehay.sbs/themes/js_ob/info_movie.js?v=1.7.9"></script>
            <script type="text/javascript" src="https://animehay.sbs/themes/js_ob/comments.js?v=1.7.9"></script>



            <div id="ah_toast"></div>

            <!-- Script xử lý theo dõi phim -->
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const toggleFollowBtn = document.getElementById('toggle_follow');
                    if (toggleFollowBtn) {
                        toggleFollowBtn.addEventListener('click', function (e) {
                            e.preventDefault();

                            // Lấy thông tin phim từ trang
                            const movieSlug = '<?php echo $movie_slug ?: $movie_id; ?>';

                            // Gọi API để theo dõi phim
                            toggleFollow(movieSlug);
                        });
                    }
                });

                async function toggleFollow(movieSlug) {
                    try {
                        const response = await fetch('includes/follow_movie_toggle.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({
                                movie_slug: movieSlug
                            })
                        });

                        const data = await response.json();

                        if (data.success) {
                            // Cập nhật giao diện nút
                            const toggleBtn = document.getElementById('toggle_follow');
                            if (data.is_following) {
                                toggleBtn.className = 'padding-5-15 fs-35 button-default fw-500 fs-15 flex flex-hozi-center bg-red';
                                toggleBtn.title = 'Bỏ theo dõi';
                                toggleBtn.innerHTML = '<span class="material-icons-round">bookmark_remove</span>';
                            } else {
                                toggleBtn.className = 'padding-5-15 fs-35 button-default fw-500 fs-15 flex flex-hozi-center bg-green';
                                toggleBtn.title = 'Theo dõi phim này';
                                toggleBtn.innerHTML = '<span class="material-icons-round">bookmark_add</span>';
                            }
                            // Hiển thị thông báo
                            showToast(data.message, 'success');
                        } else {
                            let msg = data.message;
                            if (data.debug) {
                                msg += '<br><b>Debug:</b> ' + JSON.stringify(data.debug);
                            }
                            if (data.log) {
                                msg += '<br><b>Log:</b> <pre style="max-width:400px;max-height:200px;overflow:auto;white-space:pre-wrap;">' + data.log + '</pre>';
                            }
                            showToast(msg, 'error');
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        showToast('Có lỗi xảy ra khi theo dõi phim', 'error');
                    }
                }

                function showToast(message, type = 'info') {
                    // Tạo toast notification đơn giản
                    const toast = document.createElement('div');
                    toast.className = `toast toast-${type}`;
                    toast.textContent = message;
                    toast.style.cssText = `
                        position: fixed;
                        top: 20px;
                        right: 20px;
                        padding: 15px 20px;
                        border-radius: 5px;
                        color: white;
                        font-weight: 500;
                        z-index: 9999;
                        background: ${type === 'success' ? '#4caf50' : type === 'error' ? '#f44336' : '#2196f3'};
                        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
                    `;

                    document.body.appendChild(toast);

                    // Tự động ẩn sau 3 giây
                    setTimeout(() => {
                        toast.remove();
                    }, 3000);
                }
            </script>

        </div>
        <div class="ah_footer">
            <div class="flex flex-hozi-center flex-space-auto">
                <div class="logo-footer">
                    <img src="https://animehay.sbs/themes/img/logo-footer.png?v=1.1.9" />
                </div>
                <div>
                    <a href="https://www.youtube.com/@tophhai">
                        <img src="https://animehay.sbs/themes/img/ads_click.png?v=1.1.9">
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>