<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$script_path = $_SERVER['SCRIPT_NAME'];
$script_dir = dirname($script_path);
$depth = substr_count($script_dir, '/') - 1; // -1 vì bắt đầu từ /

if ($depth <= 0) {
    $base_url = './'; 
} else {
    $base_url = '';
    for ($i = 0; $i < $depth; $i++) {
        $base_url .= '../';
    }
}

require_once 'includes/User.php';
$user = new User();
$currentUser = $user->getCurrentUser();
?>
<div id="navbar">
    <div class="flex flex-hozi-center padding-10">
        <div class="logo">
            <a href="<?php echo $base_url; ?>index.php"><img src="<?php echo $base_url; ?>themes/img/logo.png"
                    alt="logo animehay" /></a>
        </div>
        <div id="drop-down-4" class="search-bar flex flex-1 margin-0-10 flex-ver-center">
            <form onsubmit="return submitSearch(event)" class="flex" id="form-search" action="tim-kiem.php" method="get"
                autocomplete="off">
                <input type="text" id="search-input" placeholder="Nhập từ khoá..."
                    class="padding-10 bg-black color-gray" name="keyword" autocomplete="off">
                <button type="submit" class="flex flex-hozi-center bg-black color-gray"><span
                        class="material-icons-round">search</span></button>
                <div id="live-search-box" class="live-search live-search-pc"
                    style="display:none;position:absolute;top:70px;left:0;width:100%;background:#222;z-index:999;border-radius:5px;box-shadow:0 2px 8px #000;max-height:350px;overflow-y:auto;scrollbar-width:none;">
                </div>
            </form>
        </div>
        <div class="nav-items flex-wrap flex">
            <a href="#" onclick="clickEventDropDown(this,'search')" class="toggle-search toggle-dropdown"
                bind="drop-down-4">
                <span class="material-icons-round">
                    search
                </span>
            </a>
            <a href="#" onclick="clickEventDropDown(this,'reorder')" class="toggle-dropdown" bind="drop-down-1">
                <span class="material-icons-round">
                    reorder
                </span>
            </a>
            <a href="<?php echo $base_url; ?>lich-su.php"><span class="material-icons-round">
                    history
                </span></a>
            <a href="<?php echo $base_url; ?>theo-doi.php"><span class="material-icons-round">
                    bookmarks
                </span></a>
            <?php if ($currentUser): ?>
                <!-- User đã đăng nhập -->
                <a href="#" onclick="clickEventDropDown(this,'account_circle')" class="toggle-dropdown" bind="drop-down-2">
                    <span class="material-icons-round">account_circle</span>
                </a>
                <div class="load-notification relative">
                    <a href="#" id="toggle-notification" onclick="toggleNotification(this)" load_notification="true"
                        class="toggle-dropdown" bind="drop-down-3">
                        <span class="material-icons-round">notifications</span>
                    </a>
                </div>
            <?php else: ?>
                <!-- User chưa đăng nhập -->
                <a href="<?php echo $base_url; ?>dang-nhap.php"><span class="material-icons-round">
                        login
                    </span></a>
            <?php endif; ?>

        </div>
    </div>
    <div id="drop-down-1" class="dropdown-menu bg-black w-100-percent flex-column">
        <div class="tab-links flex-1">
            <a href="#" class="item-tab-link active" bind="tab-cate">
                <span class="material-icons-round margin-0-5">
                    category
                </span>Thể loại
            </a>
            <a href="#" class="item-tab-link" bind="tab-years">
                <span class="material-icons-round margin-0-5">
                    auto_awesome
                </span>Năm
            </a>
            <a href="<?php echo $base_url; ?>the-loai.php" class="item-tab-link">
                <span class="material-icons-round margin-0-5">filter_alt</span>Lọc phim
            </a>
            <a href="<?php echo $base_url; ?>the-loai.php?episode=9999" class="item-tab-link">
                <span class="material-icons-round margin-0-5">auto_awesome</span>Phim lẻ
            </a>
        </div>
        <div class="tab-content">
            <div id="tab-cate" class="item-tab-content display-block">
                <div class="flex flex-wrap" id="header-genre-list">
                    <!-- Thể loại sẽ được load động từ API -->
                </div>
                <script>
                    // Biến base_url từ PHP sang JS
                    var BASE_URL = '<?php echo $base_url; ?>';
                    // Render động thể loại header từ API
                    fetch('https://phimapi.com/the-loai')
                        .then(res => res.json())
                        .then(data => {
                            const genres = data.data || data;
                            const genreList = document.getElementById('header-genre-list');
                            if (genreList && Array.isArray(genres)) {
                                genreList.innerHTML = genres.map(g =>
                                    `<a href="<?php echo $base_url; ?>the-loai.php?category=${g.slug}" title="Thể loại ${g.name}">${g.name}</a>`
                                ).join('');
                            }
                        });
                </script>
            </div>
            <div id="tab-years" class="item-tab-content">
                <div class="flex flex-wrap">
                    <a href="<?php echo $base_url; ?>the-loai.php?year=2025">2025</a>
                    <a href="<?php echo $base_url; ?>the-loai.php?year=2024">2024</a>
                    <a href="<?php echo $base_url; ?>the-loai.php?year=2023">2023</a>
                    <a href="<?php echo $base_url; ?>the-loai.php?year=2022">2022</a>
                    <a href="<?php echo $base_url; ?>the-loai.php?year=2021">2021</a>
                    <a href="<?php echo $base_url; ?>the-loai.php?year=2020">2020</a>
                    <a href="<?php echo $base_url; ?>the-loai.php?year=2019">2019</a>
                    <a href="<?php echo $base_url; ?>the-loai.php?year=2018">2018</a>
                    <a href="<?php echo $base_url; ?>the-loai.php?year=1111">Trước 2014</a>
                </div>
            </div>
        </div>

    </div>
    <div id="drop-down-2" class="dropdown-menu bg-black flex-column">
        <div class="row-1 flex flex-column flex-hozi-center">
            <div class="avatar">
                <img src="<?php echo $base_url; ?>themes/img/avt.png">
            </div>
            <div class="nickname fs-17 fw-700 margin-t-10 color-yellow">
                <?php echo htmlspecialchars($currentUser['nickname']); ?>
            </div>
        </div>
        <a href="<?php echo $base_url; ?>404.php" class="flex flex-hozi-center">
            <span class="material-icons-round margin-0-5">
                sync
            </span> Đồng bộ
        </a>
        <a href="<?php echo $base_url; ?>tai-khoan/ho-so.php" class="flex flex-hozi-center">
            <span class="material-icons-round margin-0-5">
                account_box
            </span> Thông tin
        </a>
        <a href="<?php echo $base_url; ?>thay-doi-mat-khau.php" class="flex flex-hozi-center">
            <span class="material-icons-round margin-0-5">
                password
            </span>Thay đổi mật khẩu
        </a>
        <a href="<?php echo $base_url; ?>process/logout.php" onclick="localStorage.removeItem('async_follow')"
            class="flex flex-hozi-center">
            <span class="material-icons-round margin-0-5">
                logout
            </span>Đăng xuất
        </a>
    </div>
    <div id="drop-down-3" class="dropdown-menu bg-black flex-column">
        <div class="fw-500 margin-10 flex flex-hozi-center">
            <div class="flex-1 fs-19">Thông Báo</div>
            <div>
                <a href="<?php echo $base_url; ?>thong-bao.php">Xem tất cả</a>
            </div>
        </div>
        <div id="list-item-notification" class="scroll-bar"></div>
    </div>
</div>
<!-- Box đề xuất cho mobile, đặt ngoài form để không bị cha cắt -->
<div id="live-search-box-mobile" class="live-search live-search-mobile" style="display:none;"></div>
<script>
    // Live search phim giao diện giống trang gốc
    const searchInput = document.getElementById('search-input');
    const liveSearchBoxPC = document.getElementById('live-search-box');
    const liveSearchBoxMobile = document.getElementById('live-search-box-mobile');
    let searchTimeout = null;
    if (searchInput) {
        searchInput.addEventListener('input', function (e) {
            const keyword = this.value.trim();
            if (searchTimeout) clearTimeout(searchTimeout);
            // Detect mobile
            const isMobile = window.matchMedia('(max-width: 600px)').matches;
            const box = isMobile ? liveSearchBoxMobile : liveSearchBoxPC;
            if (keyword.length < 2) {
                box.style.display = 'none';
                box.innerHTML = '';
                return;
            }
            searchTimeout = setTimeout(() => {
                fetch(`https://phimapi.com/v1/api/tim-kiem?keyword=${encodeURIComponent(keyword)}&limit=40`)
                    .then(res => res.json())
                    .then(async data => {
                        if (data.data && Array.isArray(data.data.items)) {
                            const items = data.data.items;
                            const toLower = v => (v || '').toString().toLowerCase();
                            const normalize = s => toLower(s).normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9]+/g, '');
                            const isHoatHinhQuick = it => {
                                const candidates = [];
                                if (it.type) candidates.push(it.type);
                                if (it.type_slug) candidates.push(it.type_slug);
                                if (it.category) candidates.push(it.category);
                                if (it.category_slug) candidates.push(it.category_slug);
                                if (Array.isArray(it.categories)) {
                                    it.categories.forEach(c => {
                                        if (typeof c === 'string') candidates.push(c);
                                        else if (c && typeof c === 'object') {
                                            if (c.name) candidates.push(c.name);
                                            if (c.slug) candidates.push(c.slug);
                                        }
                                    });
                                }
                                if (Array.isArray(it.category)) {
                                    it.category.forEach(c => {
                                        if (typeof c === 'string') candidates.push(c);
                                        else if (c && typeof c === 'object') {
                                            if (c.name) candidates.push(c.name);
                                            if (c.slug) candidates.push(c.slug);
                                        }
                                    });
                                }
                                if (it.genre) candidates.push(it.genre);
                                if (Array.isArray(it.genres)) it.genres.forEach(g => candidates.push(g));
                                const normalizedCandidates = candidates.map(normalize);
                                return normalizedCandidates.some(v => v === 'hoathinh' || v.includes('hoathinh') || v === 'anime');
                            };

                            let renderItems = items.filter(isHoatHinhQuick);

                            // Nếu filter nhanh không có gì, thử fetch detail để xác định đúng thể loại
                            if (renderItems.length === 0) {
                                try {
                                    const top = items.slice(0, 8);
                                    const detailResponses = await Promise.all(top.map(it => fetch(`https://phimapi.com/v1/api/phim/${encodeURIComponent(it.slug)}`).then(r => r.json()).catch(() => null)));
                                    const filtered = [];
                                    detailResponses.forEach((resp, idx) => {
                                        if (resp && resp.data && resp.data.item) {
                                            const m = resp.data.item;
                                            const cats = Array.isArray(m.category) ? m.category : [];
                                            const hasHH = cats.some(c => {
                                                const n = normalize((c.slug || c.name || ''));
                                                return n === 'hoathinh' || n.includes('hoathinh') || n === 'anime' || n.includes('anime');
                                            });
                                            if (hasHH) filtered.push(top[idx]);
                                        }
                                    });
                                    renderItems = filtered;
                                } catch (e) { }
                            }

                            // Nếu vẫn rỗng, fallback gọi danh sách hoat-hinh rồi lọc theo keyword name
                            if (renderItems.length === 0) {
                                try {
                                    const listResp = await fetch('https://phimapi.com/v1/api/danh-sach/hoat-hinh?limit=20').then(r => r.json());
                                    const listItems = (listResp && listResp.data && Array.isArray(listResp.data.items)) ? listResp.data.items : [];
                                    const nKeyword = normalize(keyword);
                                    renderItems = listItems.filter(it => normalize(it.name).includes(nKeyword) || normalize(it.origin_name || '').includes(nKeyword)).slice(0, 10);
                                } catch (e) { }
                            }

                            let html = `<div class='padding-10 flex'>
                                <a href='${BASE_URL}tim-kiem.php?keyword=${encodeURIComponent(keyword)}' style='flex:0.7'>Đến trang tìm kiếm</a>
                                <a href='javascript:void(0)' onclick='closeLiveSearchBox(event)' style='flex:0.3;text-align:right'><span class='material-icons-round fs-21'>close</span></a>
                            </div><div class='result-of-search'>`;
                            if (renderItems.length === 0) {
                                html += `<div style='padding:10px;color:#ccc;'>Không tìm thấy phim hoạt hình phù hợp</div>`;
                            } else {
                                html += renderItems.map(item => {
                                    let poster = '/themes/img/default-poster.jpg';
                                    if (item.poster_url) {
                                        if (item.poster_url.startsWith('http')) {
                                            poster = 'https://phimapi.com/image.php?url=' + item.poster_url;
                                        } else {
                                            poster = 'https://phimapi.com/image.php?url=https://phimimg.com/' + item.poster_url;
                                        }
                                    }
                                    let info = '';
                                    if (item.episode_current) {
                                        info = item.episode_current;
                                    } else if (item.time) {
                                        info = item.time;
                                    }
                                    return `<a href='${BASE_URL}thong-tin-phim.php?slug=${item.slug}'>
                                        <div class='row_one'><img src='${poster}'></div>
                                        <div class='row_two'><span class='fw-500'>${item.name}</span> <span class='fs-12 margin-t-5'>${info}</span></div>
                                    </a>`;
                                }).join('');
                            }
                            html += `</div>`;
                            box.innerHTML = html;
                            box.style.display = 'block';
                        } else {
                            box.innerHTML = `<div class='padding-10 flex'><a href='${BASE_URL}tim-kiem.php?keyword=${encodeURIComponent(keyword)}' style='flex:0.7'>Đến trang tìm kiếm</a><a href='javascript:void(0)' onclick='closeLiveSearchBox(event)' style='flex:0.3;text-align:right'><span class='material-icons-round fs-21'>close</span></a></div><div class='result-of-search'><div style='padding:10px;color:#ccc;'>Không tìm thấy phim nào</div></div>`;
                            box.style.display = 'block';
                        }
                    })
                    .catch(() => {
                        box.innerHTML = `<div class='padding-10 flex'><a href='${BASE_URL}tim-kiem.php?keyword=${encodeURIComponent(keyword)}' style='flex:0.7'>Đến trang tìm kiếm</a><a href='javascript:void(0)' onclick='closeLiveSearchBox(event)' style='flex:0.3;text-align:right'><span class='material-icons-round fs-21'>close</span></a></div><div class='result-of-search'><div style='padding:10px;color:#ccc;'>Lỗi khi tìm kiếm</div></div>`;
                        box.style.display = 'block';
                    });
            }, 350);
        });
        searchInput.addEventListener('blur', function () {
            setTimeout(() => {
                liveSearchBoxPC.style.display = 'none';
                liveSearchBoxMobile.style.display = 'none';
            }, 200);
        });
    }

    function submitSearch(e) {
        // Chuyển sang trang tim-kiem.php với keyword
        const keyword = searchInput.value.trim();
        if (!keyword) return false;
        window.location.href = 'tim-kiem.php?keyword=' + encodeURIComponent(keyword);
        return false;
    }

    function closeLiveSearchBox(e) {
        if (window.matchMedia('(max-width: 600px)').matches) {
            document.getElementById('live-search-box-mobile').style.display = 'none';
        } else {
            document.getElementById('live-search-box').style.display = 'none';
        }
        if (e) e.preventDefault();
    }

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
            setTimeout(function () {
                _dropdown_menu.style.transform = "scale(1)";
            }, 50)
        } else {
            _dropdown_menu.style = null;
            this_dropdown.style = null;
            this_dropdown.innerHTML = `<span class="material-icons-round">${icon_default}</span>`;
        }
    }

    function toggleNotification(element) {
        // Toggle notification dropdown
        var dropdown = document.getElementById('drop-down-3');
        if (!dropdown.style.display || dropdown.style.display === "none") {
            dropdown.style.display = "flex";
            setTimeout(function () {
                dropdown.style.transform = "scale(1)";
            }, 50);

            // Load notifications if not loaded yet
            if (!isLoadNoti) {
                loadNotifications();
                isLoadNoti = true;
            }
        } else {
            dropdown.style = null;
        }
    }

    function loadNotifications() {
        // Placeholder for loading notifications
        var notificationList = document.getElementById('list-item-notification');
        if (notificationList) {
            notificationList.innerHTML = '<div style="padding: 10px; color: #ccc;">Chưa có thông báo mới</div>';
        }
    }
</script>
<style>
    .live-search::-webkit-scrollbar {
        display: none !important;
        width: 0 !important;
        height: 0 !important;
        background: transparent !important;
    }

    .live-search::-webkit-scrollbar-track {
        background: transparent !important;
    }

    .live-search::-webkit-scrollbar-thumb {
        background: transparent !important;
        border: none !important;
    }

    .live-search {
        scrollbar-width: none !important;
        -ms-overflow-style: none !important;
    }

    #live-search-box,
    #live-search-box-mobile {
        scrollbar-width: none !important;
        -ms-overflow-style: none !important;
    }

    #live-search-box::-webkit-scrollbar,
    #live-search-box-mobile::-webkit-scrollbar {
        display: none !important;
        width: 0 !important;
        height: 0 !important;
        background: transparent !important;
    }

    #live-search-box::-webkit-scrollbar-thumb,
    #live-search-box-mobile::-webkit-scrollbar-thumb {
        background: transparent !important;
        border: none !important;
    }

    .live-search-mobile {
        display: none;
    }

    .live-search-pc {
        display: block;
    }

    @media (max-width: 600px) {
        .live-search-pc {
            display: none !important;
        }

        .live-search-mobile {
            display: block !important;
            position: fixed !important;
            top: 150px !important;
            left: 50% !important;
            transform: translateX(-50%) !important;
            width: 96vw !important;
            max-width: 400px !important;
            height: auto !important;
            border-radius: 0 !important;
            box-shadow: 0 2px 8px #000 !important;
            background: #222 !important;
            z-index: 2147483647 !important;
            overflow-y: auto !important;
        }

        .live-search-mobile .padding-10 {
            padding: 18px 16px !important;
        }

        .live-search-mobile .result-of-search a {
            font-size: 17px !important;
            padding: 14px 12px !important;
            display: flex !important;
            align-items: center !important;
        }

        .live-search-mobile .row_one img {
            width: 54px !important;
            height: 80px !important;
        }

        .live-search-mobile .row_one,
        .live-search-mobile .row_two {
            margin: 0 !important;
            padding: 0 !important;
        }

        .live-search-mobile .row_two {
            margin-left: 60px !important;
        }
    }
</style>