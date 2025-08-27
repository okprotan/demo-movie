<!DOCTYPE html>
<html lang="vi">
<head>
    <title>
        Tủ phim bạn đang theo dõi || AnimeHay </title>
    <meta name="description" content="Tủ phim bạn đang theo dõi trên Wmovie.net" />
    <link rel="canonical" href="https://animehay.sbs//theo-doi" />
    <link rel="icon" href="https://animehay.sbs/themes/img/favicon.ico" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta charset="utf-8">
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Tủ phim bạn đang theo dõi || AnimeHay" />
    <meta property="og:description" content="Tủ phim bạn đang theo dõi trên Wmovie.net" />
    <meta property="og:image" content="" />
    <meta property="og:site_name" content="animehay.in" />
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
        <?php
        session_start();
        include('header.php');
        // Kết nối database và lấy danh sách phim theo dõi
        if (isset($_SESSION['user_id'])) {
            try {
                require_once 'config/config.php';
                require_once 'includes/FollowMovie.php';

                $database = new Database();
                $db = $database->getConnection();
                $followMovie = new FollowMovie($db);

                $userId = $_SESSION['user_id'];
                // Lấy tham số sort
                $sort = isset($_GET['sort']) ? $_GET['sort'] : 'time_update';
                $orderBy = ($sort === 'time_added') ? 'created_at' : 'updated_at';
                $followedMovies = $followMovie->getFollowedMovies($userId, null, 1000, 0, $orderBy, 'DESC');
                $totalFollows = $followMovie->getFollowCount($userId);
            } catch (Exception $e) {
                error_log("Error loading followed movies: " . $e->getMessage());
                $followedMovies = [];
                $totalFollows = 0;
            }
        } else {
            $followedMovies = [];
            $totalFollows = 0;
        }
        ?>
        <div class="ah_content">
            <div class="bg-black padding-10">
                <p>Hãy luôn truy cập tên miền <a href="https://animehay.tv/"><span
                            class="color-red-2">AnimeHay.Tv</span></a> Hoặc <a href="https://ahay.in/"><span
                            class="color-red-2">Ahay.in</span></a> để được chuyển hướng tới tên miền mới nhất kể cả khi
                    bị chặn</p>
            </div>
            <!-- <div class="noti-info bg-red">Hiện tại đang đứt cáp, một số khung giờ cao điểm nhà mạng sẽ bóp băng thông và gần như khó thể xem, bạn có thể quay lại vào thời điểm khác để xem mượt hơn, server FBO sẽ trở lại sớm</div> -->
            <div class="ah_follows">
                <div class="margin-10-0 bg-gray-2">
                    <div
                        class="fs-17 fw-700 padding-0-20 color-gray inline-flex height-40 flex-hozi-center bg-black border-l-t">
                        Phim bạn theo dõi
                    </div>
                </div>
                <div class="flex flex-ver-center margin-b-10">
                    <a href="?sort=time_added"
                        class="button-default <?php echo (isset($sort) && $sort === 'time_added') ? 'bg-red' : ''; ?>"
                        id="time_added">Thời gian thêm</a>
                    <a href="?sort=time_update"
                        class="button-default <?php echo (!isset($sort) || $sort !== 'time_added') ? 'bg-red' : ''; ?>"
                        id="time_update">Thời gian cập nhật</a>
                </div>
                <div class="display_axios ah-frame-bg">
                    <?php if (empty($followedMovies)): ?>
                        <div class="text-center padding-40">
                            <div class="fs-18 color-gray margin-b-20">Bạn chưa theo dõi phim nào</div>
                            <a href="index.php" class="button-default bg-red color-white">Khám phá phim mới</a>
                        </div>
                    <?php else: ?>
                        <div class="flex flex-space-auto flex-ver-center margin-b-20">
                            <div class="color-gray">Tổng cộng: <span
                                    class="color-yellow fw-700"><?php echo $totalFollows; ?></span> phim</div>
                        </div>
                        <div class="movies-list ah-frame-bg">
                            <?php foreach ($followedMovies as $movie): ?>
                                <div class="movie-item" id="movie-id-<?php echo $movie['id']; ?>">
                                    <?php
                                    // Lấy episode_current/episode_total từ API để đồng nhất cách hiển thị như index.php
                                    $episodeText = 'Đang cập nhật';
                                    $episodeCurrent = '';
                                    $episodeTotal = '';
                                    try {
                                        $slug = $movie['movie_slug'];
                                        $apiUrl = 'https://phimapi.com/v1/api/phim/' . urlencode($slug);
                                        $ch = curl_init();
                                        curl_setopt($ch, CURLOPT_URL, $apiUrl);
                                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                                        curl_setopt($ch, CURLOPT_TIMEOUT, 6);
                                        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0');
                                        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
                                        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                                        curl_setopt($ch, CURLOPT_HTTPHEADER, [
                                            'Accept: application/json',
                                            'Content-Type: application/json'
                                        ]);
                                        $res = curl_exec($ch);
                                        curl_close($ch);
                                        if ($res) {
                                            $api = json_decode($res, true);
                                            if ($api && isset($api['data']['item'])) {
                                                $episodeCurrent = $api['data']['item']['episode_current'] ?? '';
                                                $episodeTotal = $api['data']['item']['episode_total'] ?? '';
                                            }
                                        }
                                    } catch (Exception $e) {
                                    }

                                    // Fallback: chỉ lấy current từ DB nếu API không có; total giữ nguyên theo API để đồng nhất index (không dùng total từ DB)
                                    if ($episodeCurrent === '' && !empty($movie['last_episode'])) {
                                        $episodeCurrent = $movie['last_episode'];
                                    }
                                    // Chuẩn hóa total: nếu là '??' hoặc 'N/A' thì coi như không xác định
                                    if (is_string($episodeTotal)) {
                                        $et = trim($episodeTotal);
                                        if ($et === '??' || strcasecmp($et, 'N/A') === 0) {
                                            $episodeTotal = '';
                                        }
                                    }

                                    // Hiển thị giống index nhưng bỏ '/total' nếu chưa hoàn tất
                                    if (!empty($episodeCurrent)) {
                                        // Nếu API đã báo Hoàn Tất thì giữ nguyên
                                        if (stripos($episodeCurrent, 'Hoàn Tất') !== false || stripos($episodeCurrent, 'Hoan Tat') !== false) {
                                            $episodeText = $episodeCurrent;
                                        } else {
                                            // Kiểm tra hoàn tất theo số nếu có đủ dữ liệu
                                            $curNum = null;
                                            if (preg_match('/(\d+)/', $episodeCurrent, $m)) {
                                                $curNum = (int) $m[1];
                                            }
                                            $totNum = null;
                                            if (is_string($episodeTotal) && preg_match('/(\d+)/', $episodeTotal, $t)) {
                                                $totNum = (int) $t[1];
                                            }
                                            if ($totNum !== null && $totNum > 0 && $curNum !== null && $curNum >= $totNum) {
                                                $episodeText = 'Hoàn Tất (' . $totNum . '/' . $totNum . ')';
                                            } else {
                                                // Chỉ hiện "Tập X" (không kèm "/total")
                                                $episodeText = $episodeCurrent;
                                            }
                                        }
                                    } else if (!empty($episodeTotal)) {
                                        // Không có current -> không hiển thị "/total"
                                        $episodeText = 'Đang cập nhật';
                                    }
                                    ?>
                                    <div class="episode-latest">
                                        <span><?php echo htmlspecialchars($episodeText); ?></span>
                                    </div>
                                    <?php
                                    $poster = $movie['movie_poster'] ?? '';
                                    if (!empty($poster)) {
                                        if (strpos($poster, 'http') === 0) {
                                            // đã là URL đầy đủ
                                        } else {
                                            // giả định là path từ phimimg.com
                                            $poster = 'https://phimapi.com/image.php?url=https://phimimg.com/' . ltrim($poster, '/');
                                        }
                                    } else {
                                        $poster = 'themes/img/default-poster.jpg';
                                    }
                                    ?>
                                    <a href="thong-tin-phim.php?slug=<?php echo urlencode($movie['movie_slug']); ?>"
                                        title="<?php echo htmlspecialchars($movie['movie_name']); ?>">
                                        <div>
                                            <img src="<?php echo htmlspecialchars($poster); ?>"
                                                alt="<?php echo htmlspecialchars($movie['movie_name']); ?>"
                                                onerror="this.src='themes/img/default-poster.jpg'">
                                        </div>
                                        <div class="score">
                                            <?php
                                            switch ($movie['status']) {
                                                case 'watching':
                                                    echo 'Đang xem';
                                                    break;
                                                case 'completed':
                                                    echo 'Hoàn thành';
                                                    break;
                                                case 'plan_to_watch':
                                                    echo 'Dự định';
                                                    break;
                                                default:
                                                    echo 'Đang xem';
                                            }
                                            ?>
                                        </div>
                                        <div class="name-movie">
                                            <?php echo htmlspecialchars($movie['movie_name']); ?>
                                        </div>
                                    </a>
                                    <button class="btn-remove-follow"
                                        onclick="removeFollow(<?php echo $movie['id']; ?>, '<?php echo htmlspecialchars($movie['movie_slug']); ?>', '<?php echo htmlspecialchars($movie['movie_name']); ?>')"
                                        title="Bỏ theo dõi">
                                        <span class="material-icons-round">close</span>
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <script type="text/javascript">
                // Hàm bỏ theo dõi phim (toggle theo dõi, sẽ xoá nếu đang theo dõi)
                async function removeFollow(movieId, movieSlug, movieName) {
                    if (!confirm(`Bạn có chắc muốn bỏ theo dõi phim "${movieName}"?`)) {
                        return;
                    }

                    try {
                        const response = await fetch('includes/follow_movie_toggle.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({
                                movie_slug: movieSlug,
                                movie_name: movieName
                            })
                        });

                        const data = await response.json();

                        if (data.success && data.is_following === false) {
                            // Xóa phim khỏi giao diện
                            const movieItem = document.getElementById(`movie-id-${movieId}`);
                            if (movieItem) {
                                movieItem.remove();
                            }

                            // Cập nhật số lượng
                            const totalElement = document.querySelector('.color-yellow');
                            if (totalElement) {
                                const currentTotal = parseInt(totalElement.textContent);
                                totalElement.textContent = currentTotal - 1;
                            }

                            // Kiểm tra nếu không còn phim nào
                            const remainingMovies = document.querySelectorAll('.movie-item');
                            if (remainingMovies.length === 0) {
                                location.reload(); // Reload để hiển thị thông báo "chưa theo dõi phim nào"
                            }

                            // Hiển thị thông báo thành công
                            alert(data.message);
                        } else {
                            alert(data.message || 'Không thể cập nhật trạng thái theo dõi');
                        }
                    } catch (error) {
                        console.error('Error removing follow:', error);
                        alert('Có lỗi xảy ra khi bỏ theo dõi phim');
                    }
                }
            </script>
            <div id="ah_toast"></div>

            <style>
                .btn-remove-follow {
                    position: absolute;
                    top: 5px;
                    right: 5px;
                    background: #e74c3c;
                    color: white;
                    border: none;
                    border-radius: 50%;
                    width: 24px;
                    height: 24px;
                    cursor: pointer;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 14px;
                    opacity: 0;
                    transition: opacity 0.3s;
                }

                .movie-item:hover .btn-remove-follow {
                    opacity: 1;
                }

                .btn-remove-follow:hover {
                    background: #c0392b;
                }

                .movie-item {
                    position: relative;
                }
            </style>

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