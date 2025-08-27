<?php
session_start();
include_once __DIR__ . '/includes/comment.php';
require_once __DIR__ . '/includes/User.php';
$user = new User();
$currentUser = $user->getCurrentUser();
// Lấy thông tin phim từ URL parameter (có thể từ routing hoặc trực tiếp)
$movie_slug = isset($_GET['slug']) ? $_GET['slug'] : '';
$movie_id = isset($_GET['id']) ? $_GET['id'] : '';
$episode = isset($_GET['episode']) ? urldecode($_GET['episode']) : '';

// Ưu tiên slug nếu có
$identifier = $movie_slug ?: $movie_id;
error_log("Raw episode from URL: " . ($_GET['episode'] ?? 'N/A'));
error_log("Decoded episode: " . $episode);

// Khởi tạo biến cho thông tin phim
$movie_data = null;
$episodes_data = [];
$current_episode = null;

if ($identifier) {
    // Gọi API để lấy thông tin phim - sử dụng v1/api endpoint với slug
    $api_url = "https://phimapi.com/v1/api/phim/{$identifier}";
    error_log("Trying API with v1/api: " . $api_url);
    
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
    curl_close($ch);
    
    if ($httpCode === 200) {
        $api_response = json_decode($result, true);
                    error_log("API Response: " . json_encode($api_response));
            error_log("API Response status: " . ($api_response['status'] ?? 'unknown'));
            error_log("API Response has movie: " . (isset($api_response['movie']) ? 'yes' : 'no'));
            error_log("API Response has episodes: " . (isset($api_response['episodes']) ? 'yes' : 'no'));
        if ($api_response && isset($api_response['data']['item'])) {
            $movie_data = $api_response['data']['item'];
            $episodes_data = $api_response['data']['item']['episodes'] ?? [];
            error_log("Episodes Data: " . json_encode($episodes_data));
            
            // Xử lý trường hợp episodes_data có cấu trúc khác
            if (!is_array($episodes_data)) {
                error_log("Episodes data is not array, trying to convert");
                if (is_string($episodes_data)) {
                    $episodes_data = json_decode($episodes_data, true);
                } elseif (is_object($episodes_data)) {
                    $episodes_data = (array)$episodes_data;
                }
            }
            
            // Nếu vẫn không phải array, thử tìm episodes trong movie data
            if (!is_array($episodes_data) && isset($movie_data['episodes'])) {
                error_log("Getting episodes from movie data");
                $episodes_data = $movie_data['episodes'];
            }
            
            // Tìm tập hiện tại (theo cách của vuighe-movie)
            $link_embed = '';
            $ep_name = '';
            $active_ep_slug = '';
            
            if ($episode && !empty($episodes_data) && is_array($episodes_data)) {
                foreach ($episodes_data as $server) {
                    if (isset($server['server_data']) && is_array($server['server_data'])) {
                        foreach ($server['server_data'] as $ep) {
                            if ($ep['name'] === $episode || $ep['slug'] === $episode) {
                                $link_embed = $ep['link_embed'];
                                $ep_name = $ep['name'];
                                $active_ep_slug = $ep['slug'];
                                $current_episode = $ep;
                                error_log("Found episode: " . json_encode($ep));
                                break 2;
                            }
                        }
                    }
                }
            }
            
            // Nếu không tìm thấy tập cụ thể, lấy tập đầu tiên
            if (!$link_embed && !empty($episodes_data) && is_array($episodes_data)) {
                if (!empty($episodes_data[0]['server_data'][0]['link_embed'])) {
                    $link_embed = $episodes_data[0]['server_data'][0]['link_embed'];
                    $ep_name = $episodes_data[0]['server_data'][0]['name'];
                    $active_ep_slug = $episodes_data[0]['server_data'][0]['slug'];
                    $current_episode = $episodes_data[0]['server_data'][0];
                    error_log("Using first episode: " . json_encode($current_episode));
                }
            }
        }
    }
    
    // Nếu không có episodes, thử với slug từ movie data
    if (empty($episodes_data) && isset($movie_data['slug'])) {
        error_log("No episodes found with ID, trying with slug: " . $movie_data['slug']);
        $slug_api_url = "https://phimapi.com/v1/api/phim/{$movie_data['slug']}";
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $slug_api_url);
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
        
        if ($httpCode === 200) {
            $slug_api_response = json_decode($result, true);
            error_log("Slug API Response: " . json_encode($slug_api_response));
            if ($slug_api_response && isset($slug_api_response['data']['item']['episodes'])) {
                $episodes_data = $slug_api_response['data']['item']['episodes'];
                error_log("Found episodes with slug API: " . json_encode($episodes_data));
                
                // Tìm lại episode với dữ liệu mới
                if ($episode && !empty($episodes_data) && is_array($episodes_data)) {
                    foreach ($episodes_data as $server) {
                        if (isset($server['server_data']) && is_array($server['server_data'])) {
                            foreach ($server['server_data'] as $ep) {
                                if ($ep['name'] === $episode || $ep['slug'] === $episode) {
                                    $link_embed = $ep['link_embed'];
                                    $ep_name = $ep['name'];
                                    $active_ep_slug = $ep['slug'];
                                    $current_episode = $ep;
                                    error_log("Found episode with slug API: " . json_encode($ep));
                                    break 2;
                                }
                            }
                        }
                    }
                }
                
                // Nếu không tìm thấy tập cụ thể, lấy tập đầu tiên
                if (!$link_embed && !empty($episodes_data) && is_array($episodes_data)) {
                    if (!empty($episodes_data[0]['server_data'][0]['link_embed'])) {
                        $link_embed = $episodes_data[0]['server_data'][0]['link_embed'];
                        $ep_name = $episodes_data[0]['server_data'][0]['name'];
                        $active_ep_slug = $episodes_data[0]['server_data'][0]['slug'];
                        $current_episode = $episodes_data[0]['server_data'][0];
                        error_log("Using first episode from slug API: " . json_encode($current_episode));
                    }
                }
            }
        }
    }
}

// Fallback episode nếu không tìm thấy
if (!$current_episode) {
    error_log("No episode found, creating fallback episode");
    $current_episode = [
        'name' => $episode ?: 'Tập 1',
        'link_m3u8' => 'https://vip.rapovideo.xyz/playlist/68647fa60382e0cf1441dfdf/master.m3u8',
        'link_embed' => 'https://player.phimapi.com/player/?url=https://vip.rapovideo.xyz/playlist/68647fa60382e0cf1441dfdf/master.m3u8'
    ];
    $link_embed = $current_episode['link_embed'];
}

// Fallback data nếu không lấy được từ API
if (!$movie_data) {
    $movie_data = [
        'name' => 'Necronomico no Cosmic Horror Show',
        'origin_name' => 'Necronomico and the Cosmic Horror Show',
        'content' => 'Một cô gái tuổi teen nuôi ước mơ trở thành streamer, cùng cô bạn thân và đối thủ không đội trời chung, cùng nhau bước vào một tựa game thực tế ảo hoàn toàn mới!',
        'poster_url' => 'https://animehay.sbs//upload/poster/4395.jpg',
        'status' => 'Đang tiến hành',
        'year' => '2025',
        'time' => '?? Tập',
        'tmdb' => ['vote_average' => 4.3, 'vote_count' => 12],
        'category' => [['name' => 'Anime', 'slug' => 'anime-1']]
    ];
}

// Kiểm tra nếu không có movie_id
if (empty($movie_slug) && empty($movie_id)) {
    error_log("❌ No movie slug or ID provided");
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <title>
        Phim <?php echo htmlspecialchars($movie_data['name'] ?? 'Unknown'); ?> <?php echo htmlspecialchars($current_episode['name'] ?? 'Tập 1'); ?> Vietsub || AnimeHay </title>
    <meta name="description" content="Xem phim <?php echo htmlspecialchars($movie_data['name'] ?? 'Unknown'); ?> <?php echo htmlspecialchars($current_episode['name'] ?? 'Tập 1'); ?> việt sub. <?php echo htmlspecialchars(substr($movie_data['content'] ?? '', 0, 150)); ?>..." />
    <link rel="canonical" href="https://animehay.sbs/xem-phim/<?php echo $movie_data['slug'] ?? 'movie'; ?>-<?php echo $current_episode['name'] ?? 'tap-1'; ?>.html" />
    <link rel="icon" href="https://animehay.sbs/themes/img/favicon.ico" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta charset="utf-8">
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Phim <?php echo htmlspecialchars($movie_data['name'] ?? 'Unknown'); ?> <?php echo htmlspecialchars($current_episode['name'] ?? 'Tập 1'); ?> Vietsub || AnimeHay" />
    <meta property="og:description" content="Xem phim <?php echo htmlspecialchars($movie_data['name'] ?? 'Unknown'); ?> <?php echo htmlspecialchars($current_episode['name'] ?? 'Tập 1'); ?> việt sub. <?php echo htmlspecialchars(substr($movie_data['content'] ?? '', 0, 150)); ?>..." />
    <meta property="og:image" content="<?php echo htmlspecialchars($movie_data['poster_url'] ?? 'https://animehay.sbs//upload/poster/4395.jpg'); ?>" />
    <meta property="og:site_name" content="animehay.in" />
    <meta property="og:url" content="https://animehay.sbs/xem-phim/<?php echo $movie_data['slug'] ?? 'movie'; ?>-<?php echo $current_episode['name'] ?? 'tap-1'; ?>.html" />
    <meta property="og:locale" content="vi_VN" />
    <meta name="robots" content="index, follow, noodp">
    <link href="https://animehay.sbs/themes/styles/css.css?v=1.5.8" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/polyfill/v3/polyfill.js"></script>
    <script type="text/javascript" src="https://animehay.sbs/themes/js_ob/axios.min.js?v=1.7.9"></script>
    <link href="https://animehay.sbs/themes/styles/dark.css?v=1.5.8" rel="stylesheet" />
    <script type="text/javascript" src="https://animehay.sbs/themes/js_ob/sweetalert2.min.js?v=1.7.9"></script>
    <script type="text/javascript" src="https://animehay.sbs/themes/js/jwplayer.js?v=1.0.8"></script>
    <script type="text/javascript" src="https://animehay.sbs/themes/js_ob/object.js?v=1.7.9"></script>
    <script type="text/javascript" src="https://animehay.sbs/themes/js_ob/class.js?v=1.7.9"></script>
    <script type="text/javascript" src="https://animehay.sbs/themes/js_ob/function.js?v=1.7.9"></script>
</head>

<body class="scroll-bar">

    <div id="fb-root"></div>
    <div id="ah_wrapper">
        <?php include 'header.php'; ?>
        <script>
            var live_search = new liveSearch;
            live_search.action();
            var isLoadNoti = false;

            function clickEventDropDown(this_dropdown, icon_default = "Null") {
                var _name = this_dropdown.getAttribute("bind");
                var _dropdown_menu = document.getElementById(_name);
                if (!_dropdown_menu.style.display || _dropdown_menu.style.display === "none") {
                    this_dropdown.innerHTML = `<span class="material-icons-round">highlight_off</span>`;
                    if (icon_default !== "expand_more") {
                        this_dropdown.style.backgroundColor = "#ab3e3e";
                    }
                    _dropdown_menu.style.display = "flex";
                    setTimeout(function() {
                        _dropdown_menu.style.transform = "scale(1)";
                    }, 50)
                } else {
                    _dropdown_menu.style = null;
                    this_dropdown.style = null;
                    this_dropdown.innerHTML = `<span class="material-icons-round">${icon_default}</span>`;
                }
            }
        </script>

        <div class="ah_content">
        <div id="comments" class="margin-t-10"></div>
    </div>
            <?php if (empty($movie_slug) && empty($movie_id)): ?>
                <div style="background: #ffebee; color: #c62828; padding: 20px; margin: 20px; border: 1px solid #ef5350; border-radius: 4px;">
                    <h3>❌ Lỗi: Không tìm thấy phim</h3>
                    <p>URL không hợp lệ hoặc thiếu thông tin phim. Vui lòng quay lại trang thông tin phim và thử lại.</p>
                    <a href="javascript:history.back()" style="color: #1976d2; text-decoration: underline;">← Quay lại</a>
                </div>
            <?php else: ?>
            <!-- Debug Panel đã xóa theo yêu cầu -->
            <div class="bg-black padding-10">
                <p>Hãy luôn truy cập tên miền <a href="https://animehay.tv/"><span class="color-red-2">AnimeHay.Tv</span></a> Hoặc <a href="https://ahay.in/"><span class="color-red-2">Ahay.in</span></a> để được chuyển hướng tới tên miền mới nhất kể cả khi
                    bị chặn</p>
            </div>
            <!-- <div class="noti-info bg-red">Hiện tại đang đứt cáp, một số khung giờ cao điểm nhà mạng sẽ bóp băng thông và gần như khó thể xem, bạn có thể quay lại vào thời điểm khác để xem mượt hơn, server FBO sẽ trở lại sớm</div> -->
            <div id="top-banner" class="align-center">

            </div>
            <div class="noti-info bg-red">Nếu bị mất âm thanh ở server TOK(Vietsub) hãy chuyển sang server GUN(Thuyết minh)</div>
            <div class="watching-movie">

                <div id="intro-vip" class="display-none">
                    <div>
                        - Quảng cáo có thể làm bạn khó chịu nhưng tiền thu được từ quảng cáo chúng tôi duy trì trả lương cho nhóm dịch, đội ngũ, chi phí vận hành vậy nên không có cách nào khác.
                    </div>
                    <div>
                        - Vì vậy nếu bạn muốn những lợi ích ưu tiên và xoá quảng cáo được cài đặt trên website (trừ quảng cáo ở server hydrax, chủ server đó cài nên không thể xoá) Vậy thì hãy mở chức năng VIP giá học sinh.
                    </div>
                    <div class="flex flex-ver-center flex-hozi-center flex-column">
                        <div class="color-yellow fw-500 margin-5-0 fs-15">Giá chỉ 30.000 VNĐ / Tháng</div>

                        <a href="/tai-khoan/cua-hang" class="button-default flex flex-hozi-center fw-700 bg-blue fs-15">
                <span class="material-icons-round ">
    lock_open
</span>Mở ngay
            </a>
                    </div>
                </div>
                <div id="settings-while-watching" class="display-none">
                    <div class="flex flex-ver-center flex-hozi-center flex-column align-center">
                        <div class="fs-17 fw-500 color-yellow">
                            Chỉ áp dụng cho server FBO và AHS
                        </div>
                        <div class="padding-5 fw-500">Tự động chuyển tập mới ở mốc thời gian :</div>
                        <label class="switch">
                <input type="checkbox" class="auto-open-next-ep" onchange="aoneEvent(event)" ><span class="slider round"></span></label>
                        <div class="padding-5">
                            <div class="aone-on display-none flex-hozi-center">
                                <input name="aone-min" class="bg-black color-white align-center w-50 padding-5" value="0" onchange="aoneMin(event)" type="number" />
                                <b class="fs-19 margin-0-5">:</b>
                                <input name="aone-sec" class="bg-black color-white align-center w-50 padding-5" value="0" onchange="aoneSec(event)" type="number" />
                            </div>
                        </div>
                        <!-- Tự động tua OP -->
                        <div class="padding-5 fw-500">Tự động Bỏ Qua Openning :</div>
                        <label class="switch">
                <input type="checkbox" class="skip-op" onchange="skipOpEvent(event)" ><span class="slider round"></span></label>
                        <div class="padding-5">
                            <div class="turn-on-skip-op display-none flex-hozi-center">
                                <input name="skip-op-min" class="bg-black color-white align-center w-50 padding-5" value="0" onchange="skipOpMin(event)" type="number" />
                                <b class="fs-19 margin-0-5">:</b>
                                <input name="skip-op-sec" class="bg-black color-white align-center w-50 padding-5" value="0" onchange="skipOpSec(event)" type="number" />
                            </div>
                        </div>
                        <!-- Tự động bật night mode -->
                        <div class="padding-5 fw-500">Tự động bật chế độ Night(<b class="color-red-2">VIP</b>)</div>
                        <div>
                            <label class="switch"><input type="checkbox" class="auto-turn-on-night-mode"
                        onchange="atonmEvent(event)" ><span
                            class="slider round"></span></label>
                        </div>
                        <div class="padding-5 fw-500">Tự động phóng to khi ấn nút Play</div>
                        <div>
                            <label class="switch"><input type="checkbox" class="auto-full-screen" onchange="afsEvent(event)" ><span class="slider round"></span></label>
                        </div>

                    </div>
                </div>
                <div class="ah-frame-bg fw-700 margin-10-0 bg-black">
                    <a href="thong-tin-phim.php?slug=<?php echo htmlspecialchars($movie_data['slug'] ?? 'movie'); ?>" class="fs-16 flex flex-hozi-center color-yellow border-style-1">
                        <span class="material-icons-round margin-0-5">
                            movie
                        </span><?php echo htmlspecialchars($movie_data['name'] ?? 'Unknown'); ?>
                    </a>
                    <div class="flex flex-space-auto">
                        <span>Đang xem
                            <?php echo htmlspecialchars($current_episode['name'] ?? 'Tập 1'); ?>
                        </span>
                        <span>Đăng
                            <?php echo date('d/m/Y'); ?>
                        </span>
                    </div>
                </div>
                <!--<div class="noti-success">-->
                <!--    <p>Nên dùng trình duyệt Chrome để tránh bị lỗi phát video</p>-->
                <!--</div>-->
                <div class="control-bar flex flex-space-between bg-cod-gray">
                    <div class="bg-black flex flex-hozi-center fw-500 fs-17 padding-0-10 height-50 border-l-b-t">
                        <div class="margin-10-0 bg-gray-2">
                            <div class="fs-17 fw-700 padding-0-20 color-gray inline-flex height-40 flex-hozi-center bg-black border-l-t">
                                <?php echo htmlspecialchars($current_episode['name'] ?? 'Tập 1'); ?>
                            </div>
                        </div>
                    </div>
                    <div class="bg-black flex flex-hozi-center fs-17 padding-0-10 height-50 border-r-b-t">
                        <a href="thong-tin-phim.php?slug=<?php echo htmlspecialchars($movie_data['slug'] ?? 'movie'); ?>" class="button-default padding-5 bg-brown fs-21" title="Thông tin phim"><span class="material-icons-round">
                            info
                        </span></a>
                        <button id="report_error" class="button-default padding-5 bg-red fs-21 color-white"><span
                    class="material-icons-round">
                    report_problem
                </span></button>
                    </div>
                </div>

                <form action="https://animehay.sbs/xem-phim/necronomico-no-cosmic-horror-show-tap-1-69536.html" method="POST" name="episode_error" id="episode_error">
                    <input type="text" name="note" placeholder="Điền Lí do lỗi">
                    <input type="submit" name="send_error" value="Gửi">
                </form>
                <div id="list_sv" class="flex flex-ver-center margin-10">
                    <?php
                    // Hiển thị danh sách server động từ $episodes_data
                    $server_map = [];
                    if (!empty($episodes_data)) {
                        foreach ($episodes_data as $idx => $server) {
                            $server_name = $server['server_name'] ?? '';
                            $server_label = '';
                            $server_id = '';
                            $server_action = '';
                            if (stripos($server_name, 'vietsub') !== false) {
                                $server_label = 'TOK';
                                $server_id = 'sv_TOK';
                                $server_map['TOK'] = $idx;
                            } elseif (stripos($server_name, 'thuyết minh') !== false) {
                                $server_label = 'GUN';
                                $server_id = 'sv_GUN';
                                $server_map['GUN'] = $idx;
                            } else {
                                $server_label = 'HY';
                                $server_id = 'sv_HY';
                                $server_map['HY'] = $idx;
                            }
                            echo '<a href="javascript:void(0)" class="button-default server-btn" id="'.$server_id.'" data-server="'.$server_label.'">'.$server_label.'</a>';
                        }
                    } else {
                        echo '<a href="javascript:void(0)" class="button-default server-btn" id="sv_TOK" data-server="TOK">TOK</a>';
                        echo '<a href="javascript:void(0)" class="button-default server-btn" id="sv_GUN" data-server="GUN">GUN</a>';
                        echo '<a href="javascript:void(0)" class="button-default server-btn" id="sv_HY" data-server="HY">HY</a>';
                    }
                    ?>
                </div>
                <script>
                // Server switching logic
                var episodesData = <?php echo json_encode($episodes_data); ?>;
                var currentServer = null;
                // Detect current server index
                <?php
                // Tìm index server hiện tại
                $current_server_idx = 0;
                if (!empty($episodes_data) && isset($active_ep_slug)) {
                    foreach ($episodes_data as $idx => $server) {
                        if (isset($server['server_data'])) {
                            foreach ($server['server_data'] as $ep) {
                                if (($ep['slug'] ?? '') === ($active_ep_slug ?? '')) {
                                    $current_server_idx = $idx;
                                    break 2;
                                }
                            }
                        }
                    }
                }
                ?>
                var currentServerIdx = <?php echo (int)($current_server_idx ?? 0); ?>;
                function switchServer(serverLabel) {
                    if (!episodesData || !Array.isArray(episodesData)) return;
                    let idx = 0;
                    if (serverLabel === 'TOK') idx = <?php echo isset($server_map['TOK']) ? $server_map['TOK'] : 0; ?>;
                    else if (serverLabel === 'GUN') idx = <?php echo isset($server_map['GUN']) ? $server_map['GUN'] : 0; ?>;
                    else { location.reload(); return; }
                    // Lấy tập hiện tại theo tên hoặc slug
                    var epName = '<?php echo addslashes($ep_name ?? ($current_episode['name'] ?? '')); ?>';
                    var epSlug = '<?php echo addslashes($active_ep_slug ?? ($current_episode['slug'] ?? '')); ?>';
                    var foundEp = null;
                    if (episodesData[idx] && Array.isArray(episodesData[idx].server_data)) {
                        for (var i = 0; i < episodesData[idx].server_data.length; i++) {
                            var ep = episodesData[idx].server_data[i];
                            if (ep.name === epName || ep.slug === epSlug) {
                                foundEp = ep;
                                break;
                            }
                        }
                        // Nếu không tìm thấy thì lấy tập đầu tiên của server đó
                        if (!foundEp && episodesData[idx].server_data.length > 0) {
                            foundEp = episodesData[idx].server_data[0];
                        }
                    }
                    if (foundEp && foundEp.link_embed) {
                        // Đổi link player bằng JS
                        var iframe = document.querySelector('#video-player iframe');
                        if (iframe) {
                            iframe.src = foundEp.link_embed;
                        } else {
                            // fallback reload trang với server mới
                            window.location.href = window.location.pathname + window.location.search;
                        }
                    } else {
                        // fallback reload trang
                        window.location.href = window.location.pathname + window.location.search;
                    }
                }
                document.querySelectorAll('.server-btn').forEach(function(btn) {
                    btn.addEventListener('click', function() {
                        var label = this.getAttribute('data-server');
                        switchServer(label);
                    });
                });
                </script>
                <!-- <div class="noti-info bg-brown">Nếu xem bị lag hãy ấn đổi qua các server khác - <span class="color-red-2"
            onclick="middleBoxScreen({title:'Hướng dẫn đổi server',elem:getElem('how-to-change-server')})">Hướng
            dẫn(click)</span></div> -->
                <!-- <div class="noti-info bg-brown">SERVER TIK giữ nguyên chất lượng đồ hoạ, còn server VPRO sẽ bị nén</div> -->
                <div id="video-player">
                    <?php if ($link_embed): ?>
                        <div style="position: relative;padding-bottom: 56.25%">
                            <iframe style="position: absolute;top: 0;left: 0;width: 100%;height: 100%;border-radius: 8px;" 
                                    src="<?php echo htmlspecialchars($link_embed); ?>" 
                                    frameborder="0" 
                                    allowfullscreen 
                                    webkitallowfullscreen="true" 
                                    mozallowfullscreen="true">
                            </iframe>
                                <div id="blocker" style="position:absolute;top:0;left:0;width:100%;height:100%;z-index:10;pointer-events:none;"></div>
                        </div>
                    <?php else: ?>
                        <div style="background: #f0f0f0; padding: 40px; text-align: center; border-radius: 8px;">
                            <p>Không tìm thấy video cho tập này</p>
                        </div>
                    <?php endif; ?>
                </div>
                <script>
                (function(){
                    try {
                        var movie = <?php echo json_encode($movie_data ?? []); ?>;
                        var epName = <?php echo json_encode($current_episode['name'] ?? ($ep_name ?? '')); ?>;
                        if (!movie || !movie.slug || !movie.name) return;
                        // Build poster like other pages
                        var poster = '/themes/img/default-poster.jpg';
                        var p = movie.poster_url || movie.poster || movie.thumb || movie.image || '';
                        if (p) {
                            if (String(p).startsWith('http')) {
                                poster = 'https://phimapi.com/image.php?url=' + p;
                            } else {
                                poster = 'https://phimapi.com/image.php?url=https://phimimg.com/' + p;
                            }
                        }
                        var item = {
                            slug: movie.slug,
                            name: movie.name,
                            origin_name: movie.origin_name || '',
                            poster: poster,
                            episode_name: epName || 'Tập 1',
                            updated_at: Date.now()
                        };
                        var raw = localStorage.getItem('watch_history');
                        var list = [];
                        if (raw) { try { list = JSON.parse(raw) || []; } catch(e) { list = []; } }
                        // Remove existing with same slug
                        list = list.filter(function(it){ return it && it.slug !== item.slug; });
                        list.unshift(item);
                        // Limit size
                        if (list.length > 200) list = list.slice(0, 200);
                        localStorage.setItem('watch_history', JSON.stringify(list));
                    } catch(e) {}
                })();
                </script>
                <!-- <div id="video-snapshot" class="display-none">
        <canvas></canvas>
    </div> -->
                <script type="text/javascript">
// Bình luận phim
var movieId = <?php echo json_encode($movie_data['id'] ?? 0); ?>;
function loadComments() {
    fetch('process/comment.php?movie_id=' + encodeURIComponent(movieId))
    .then(r => r.json())
    .then(r => {
        if (r.success) {
            document.getElementById('comments').innerHTML = r.html;
            document.getElementById('comment-count').textContent = r.count;
        }
    });
}
document.getElementById('refresh-comments').onclick = loadComments;
document.addEventListener('DOMContentLoaded', loadComments);
document.querySelector('.add-comment').onclick = function() {
    var content = document.querySelector('.content-of-comment').value.trim();
    if (!content) return Swal.fire('Lỗi', 'Bạn chưa nhập nội dung!', 'error');
    fetch('process/comment.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'movie_id=' + encodeURIComponent(movieId) +
              '&content=' + encodeURIComponent(content)
    })
    .then(r => r.json())
    .then(r => {
        if (r.success) {
            document.querySelector('.content-of-comment').value = '';
            loadComments();
        } else {
            Swal.fire('Lỗi', r.error || 'Không gửi được bình luận!', 'error');
        }
    });
};
document.addEventListener('DOMContentLoaded', function() {
    var blocker = document.getElementById('blocker');
    if (blocker) {
        blocker.style.pointerEvents = 'none'; 
        blocker.oncontextmenu = function(e) {
            e.preventDefault();
            return false;
        };
    }
});
document.addEventListener('DOMContentLoaded', function() {
    var player = document.querySelector('video, iframe');
    if (player) {
        player.oncontextmenu = function() { return false; };
        player.onmousedown = function(e) { e.preventDefault(); return false; };
        player.ondragstart = function(e) { e.preventDefault(); return false; };
        player.onselectstart = function(e) { e.preventDefault(); return false; };
        player.ondblclick = function(e) { e.preventDefault(); return false; };
    }
});
                    // Simple video player - no complex logic needed
                    var currentEpisode = <?php echo json_encode($current_episode ?? null); ?>;
                    var linkEmbed = '<?php echo htmlspecialchars($link_embed ?? ''); ?>';
                    var epName = '<?php echo htmlspecialchars($ep_name ?? ''); ?>';
                    
                    console.log('Video player loaded:', {currentEpisode, linkEmbed, epName});

                    function nextEpisode() {
                        // Tìm tập tiếp theo
                        var currentEpName = '<?php echo htmlspecialchars($ep_name ?? 'Tập 1'); ?>';
                        var nextEp = null;
                        
                        <?php if (!empty($episodes_data)): ?>
                        var episodes = <?php echo json_encode($episodes_data); ?>;
                        var foundCurrent = false;
                        
                        for (var i = 0; i < episodes.length; i++) {
                            var server = episodes[i];
                            if (server.server_data) {
                                for (var j = 0; j < server.server_data.length; j++) {
                                    var ep = server.server_data[j];
                                    if (foundCurrent && ep) {
                                        nextEp = ep;
                                        break;
                                    }
                                    if (ep.name === currentEpName) {
                                        foundCurrent = true;
                                    }
                                }
                                if (nextEp) break;
                            }
                        }
                        <?php endif; ?>
                        
                    if (nextEp) {
                        window.location.href = "xem-phim.php?slug=<?php echo htmlspecialchars($movie_data['slug'] ?? $movie_slug); ?>&episode=" + encodeURIComponent(nextEp.name);
                    } else {
                        // Nếu không có tập tiếp theo, quay về trang thông tin phim
                        window.location.href = "thong-tin-phim.php?slug=<?php echo htmlspecialchars($movie_data['slug'] ?? $movie_slug); ?>";
                    }
                    }
                </script>
                <div class="flex flex-ver-center margin-10">
                    <div class="button-default flex flex-hozi-center fw-700 bg-lochinvar" onclick="middleBoxScreen({title:'Cài đặt tính năng xem phim',elem:getElem('settings-while-watching')})">
                        <span class="material-icons-round ">
    settings
</span> </div>
                    <div class="button-default flex flex-hozi-center fw-700 bg-blue" id="toggle-light">
                        <span class="material-icons-round ">
    nightlight
</span>Night
                    </div>
                    <div class="button-default flex flex-hozi-center fw-700 bg-red" onclick="middleBoxScreen({title:'Giới thiệu tính năng VIP',elem:getElem('intro-vip')})">
                        <span class="material-icons-round ">
    block
</span>Ads
                    </div>

                    <div>
                        <a href="javascript:void(0)" onclick="nextEpisode()" class="button-default padding-10-20 flex flex-hozi-center fw-700">Tiếp
                            <span class="material-icons-round ">
                                arrow_forward_ios
                            </span>
                        </a>
                    </div>
                </div>
                <div id="banner-shopee" class="flex align-center"></div>
                <div class="list_episode ah-frame-bg" id="list-episode">
                    <div class="heading flex flex-space-auto fw-700">
                        <span>Danh sách tập</span>
                        <span id="newest-ep-is-readed" class="fs-13"></span>
                    </div>
                    <div class="list-item-episode scroll-bar">
                        <?php if (!empty($episodes_data)): ?>
                            <?php foreach ($episodes_data as $server): ?>
                                <?php if (isset($server['server_data']) && is_array($server['server_data'])): ?>
                                    <?php foreach ($server['server_data'] as $episode): ?>
                                        <?php if (isset($episode['name'])): ?>
                                            <a href="xem-phim.php?slug=<?php echo htmlspecialchars($movie_data['slug'] ?? $movie_slug); ?>&episode=<?php echo urlencode($episode['name']); ?>" 
                                               title="<?php echo htmlspecialchars($episode['name']); ?>"
                                               <?php echo ($episode['name'] === ($current_episode['name'] ?? '')) ? 'active' : ''; ?>>
                                                <span>
                                                    <?php
                                                    // Rút gọn tên tập: chỉ lấy số, hoặc nếu là OVA thì chỉ lấy số OVA
                                                    $epName = $episode['name'];
                                                    if (preg_match('/OVA[\s-]*Tập[\s-]*(\d+)/i', $epName, $m)) {
                                                        echo 'OVA ' . $m[1];
                                                    } elseif (preg_match('/Tập[\s-]*(\d+)/i', $epName, $m)) {
                                                        echo $m[1];
                                                    } elseif (preg_match('/OVA[\s-]*(\d+)/i', $epName, $m)) {
                                                        echo 'OVA ' . $m[1];
                                                    } else {
                                                        // Nếu không match thì in nguyên tên
                                                        echo htmlspecialchars($epName);
                                                    }
                                                    ?>
                                                </span>
                                            </a>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <a href="xem-phim.php?slug=<?php echo htmlspecialchars($movie_data['slug'] ?? $movie_slug); ?>" title="Tập 1" active>
                                <span>1</span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="flex flex-column flex-hozi-center under_player">

                </div>
                <div class="ah-frame-bg">
                    <div class="flex flex-space-auto">
                        <div class="fw-700 fs-16 color-yellow-2 flex flex-hozi-center">
                            <span class="material-icons-round margin-0-5">
    comment
</span>Bình luận ( 0 )
                        </div>
                        <div id="refresh-comments" class="cursor-pointer"><span class="material-icons-round fs-35">refresh</span>
                        </div>
                    </div>
                    <?php if ($currentUser): ?>
                    <div id="frame-comment">
                        <div class="comment-editor relative flex flex-column margin-t-10">
                            <textarea class="content-of-comment" placeholder="Nhập bình luận của bạn tại đây" rows="3" maxlength="5000"></textarea>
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
            </div>
                        <div class="opacity">
                
            <?php endif; ?>
            </div>
            <script type="text/javascript" src="https://animehay.sbs/themes/js_ob/watching.js?v=1.7.9"></script>
            <script type="text/javascript" src="https://animehay.sbs/themes/js_ob/comments.js?v=1.7.9"></script>
            <div id="ah_toast"></div>

        </div>
        <!-- <div class="ah_footer">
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
        </div> -->
    </div>
</body>
</html>