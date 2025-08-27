<?php
session_start();
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <title>
        Tìm kiếm phim hoạt hình || AnimeHay </title>
    <meta name="description" content="Tìm kiếm phim hoạt hình" />
    <link rel="canonical" href="https://animehay.sbs//tim-kiem.html" />
    <link rel="icon" href="https://animehay.sbs/themes/img/favicon.ico" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta charset="utf-8">
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Tìm kiếm phim hoạt hình || AnimeHay" />
    <meta property="og:description" content="Tìm kiếm phim hoạt hình" />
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
        <?php include('header.php'); ?>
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
                    setTimeout(function () {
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
            <div class="bg-black padding-10">
                <p>Hãy luôn truy cập tên miền <a href="https://animehay.tv/"><span
                            class="color-red-2">AnimeHay.Tv</span></a> Hoặc <a href="https://ahay.in/"><span
                            class="color-red-2">Ahay.in</span></a> để được chuyển hướng tới tên miền mới nhất kể cả khi
                    bị chặn</p>
            </div>
            <!-- <div class="noti-info bg-red">Hiện tại đang đứt cáp, một số khung giờ cao điểm nhà mạng sẽ bóp băng thông và gần như khó thể xem, bạn có thể quay lại vào thời điểm khác để xem mượt hơn, server FBO sẽ trở lại sớm</div> -->
            <div id="top-banner" class="align-center">

            </div>
            <div class="ah_search">
                <div class="margin-10-0 bg-gray-2">
                    <div
                        class="fs-17 fw-700 padding-0-20 color-gray inline-flex height-40 flex-hozi-center bg-black border-l-t">
                        Tìm kiếm từ khoá:&nbsp;<span id="search-keyword"></span>
                        <span id="search-result-count" style="margin-left: 10px; color: #297275;"></span>
                    </div>
                </div>
                <div class="switch_tab">
                    <div class="title_tab">
                        <div class="tab_1 active" active="content_1">
                            Kết quả tìm kiếm trên WEB
                        </div>
                        <div class="tab_2" active="content_2">
                            Kết quả tìm kiếm trên GOOGLE
                        </div>
                    </div>
                    <div class="content_tab">
                        <div class="content_1 active">
                            <div class="movies-list" id="search-movies-list">
                                <!-- Kết quả tìm kiếm sẽ được render ở đây -->
                            </div>
                            <div class="pagination" id="search-pagination-container"></div>
                            <script>
                                // Lấy từ khoá tìm kiếm từ URL parameter
                                function getSearchKeyword() {
                                    const urlParams = new URLSearchParams(window.location.search);
                                    if (urlParams.has('keyword')) {
                                        return urlParams.get('keyword').trim();
                                    }
                                    if (urlParams.has('q')) {
                                        return urlParams.get('q').trim();
                                    }
                                    if (urlParams.has('search')) {
                                        return urlParams.get('search').trim();
                                    }
                                    return '';
                                }

                                // Cập nhật tiêu đề trang với từ khóa tìm kiếm
                                function updatePageTitle(keyword) {
                                    if (keyword) {
                                        document.title = `Tìm kiếm "${keyword}" - Phim hoạt hình || AnimeHay`;
                                        document.querySelector('meta[name="description"]').setAttribute('content', `Tìm kiếm phim hoạt hình với từ khóa "${keyword}"`);
                                    }
                                }

                                // Hiển thị từ khoá lên giao diện
                                document.addEventListener('DOMContentLoaded', function () {
                                    var kw = getSearchKeyword();
                                    var kwElem = document.getElementById('search-keyword');
                                    if (kwElem) kwElem.textContent = (kw ? ' ' + kw.trim() : '');
                                    updatePageTitle(kw);
                                });

                                function renderMovies(movies) {
                                    // Debug: log dữ liệu category từng phim
                                    if (Array.isArray(movies)) {
                                        movies.forEach(movie => {
                                            console.log('Tên phim:', movie.name, '| Type:', movie.type, '| Category:', movie.category);
                                        });
                                    }
                                    const list = document.getElementById('search-movies-list');
                                    list.innerHTML = '';
                                    const paginationContainerId = 'search-pagination';
                                    let paginationContainer = document.getElementById(paginationContainerId);
                                    if (!paginationContainer) {
                                        paginationContainer = document.createElement('div');
                                        paginationContainer.id = paginationContainerId;
                                        paginationContainer.style = 'display:flex;justify-content:center;gap:8px;margin:20px 0;flex-wrap:wrap;';
                                        list.parentNode.appendChild(paginationContainer);
                                    }
                                    paginationContainer.innerHTML = '';

                                    // Lọc chỉ lấy phim hoạt hình (type = "hoathinh")
                                    const keyword = getSearchKeyword().toLowerCase();
                                    const filteredMovies = Array.isArray(movies) ? movies.filter(movie => {
                                        // Kiểm tra type phải là "hoathinh"
                                        if (!movie.type || typeof movie.type !== 'string') {
                                            console.log('Phim không có type:', movie.name);
                                            return false;
                                        }

                                        if (movie.type.toLowerCase() !== 'hoathinh') {
                                            console.log('Phim không phải hoạt hình:', movie.name, 'Type:', movie.type);
                                            return false;
                                        }

                                        // Kiểm tra tên phim chứa từ khoá
                                        if (!movie.name || typeof movie.name !== 'string') {
                                            console.log('Phim không có tên:', movie);
                                            return false;
                                        }

                                        const movieName = movie.name.toLowerCase();
                                        const originName = movie.origin_name ? movie.origin_name.toLowerCase() : '';

                                        // Tìm kiếm trong cả tên tiếng Việt và tên gốc
                                        const matchesKeyword = movieName.includes(keyword) || originName.includes(keyword);

                                        if (!matchesKeyword) {
                                            console.log('Phim không khớp từ khoá:', movie.name, 'Keyword:', keyword);
                                        }

                                        return matchesKeyword;
                                    }) : [];

                                    console.log('Tổng số phim sau khi lọc hoạt hình:', filteredMovies.length);

                                    // Cập nhật số lượng kết quả tìm kiếm
                                    const resultCountElem = document.getElementById('search-result-count');
                                    if (resultCountElem) {
                                        resultCountElem.textContent = `(${filteredMovies.length} phim hoạt hình)`;
                                    }

                                    if (!Array.isArray(filteredMovies) || filteredMovies.length === 0) {
                                        list.innerHTML = '<div style="color:#fff;padding:20px;text-align:center">Không tìm thấy phim hoạt hình nào phù hợp với từ khoá "' + keyword + '".</div>';
                                        paginationContainer.innerHTML = '';
                                        return;
                                    }

                                    const pageSize = 24;
                                    let currentPage = 1;
                                    let totalPages = Math.ceil(filteredMovies.length / pageSize);

                                    function renderPage(page) {
                                        list.innerHTML = '';
                                        const start = (page - 1) * pageSize;
                                        const end = Math.min(start + pageSize, filteredMovies.length);
                                        for (let i = start; i < end; i++) {
                                            const movie = filteredMovies[i];
                                            // Xử lý episode text
                                            let episodeText = 'Full';
                                            if (movie.episode_current) {
                                                if (movie.episode_current.includes('Hoàn Tất')) {
                                                    episodeText = movie.episode_current;
                                                } else if (movie.episode_total && movie.episode_total !== '??' && movie.episode_total !== 'N/A') {
                                                    if (parseInt(movie.episode_current) >= parseInt(movie.episode_total)) {
                                                        episodeText = `Hoàn Tất (${movie.episode_total}/${movie.episode_total})`;
                                                    } else {
                                                        episodeText = `${movie.episode_current}/${movie.episode_total}`;
                                                    }
                                                } else {
                                                    episodeText = `${movie.episode_current}/??`;
                                                }
                                            }

                                            // Xử lý poster giống index.php
                                            let poster = '/themes/img/default-poster.jpg';
                                            if (movie.poster_url && movie.poster_url !== '') {
                                                if (movie.poster_url.startsWith('http')) {
                                                    poster = 'https://phimapi.com/image.php?url=' + movie.poster_url;
                                                } else {
                                                    poster = 'https://phimapi.com/image.php?url=https://phimimg.com/' + movie.poster_url;
                                                }
                                            } else if (movie.poster && movie.poster !== '') {
                                                poster = 'https://phimapi.com/image.php?url=' + movie.poster;
                                            } else if (movie.thumb && movie.thumb !== '') {
                                                poster = 'https://phimapi.com/image.php?url=' + movie.thumb;
                                            } else if (movie.image && movie.image !== '') {
                                                poster = 'https://phimapi.com/image.php?url=' + movie.image;
                                            }

                                            // Xử lý điểm đánh giá
                                            let score = '';
                                            if (movie.tmdb && typeof movie.tmdb === 'object' && typeof movie.tmdb.vote_average !== 'undefined') {
                                                score = Number(movie.tmdb.vote_average).toFixed(1);
                                            } else {
                                                score = 'Đang cập nhật';
                                            }

                                            // Xử lý slug
                                            let slug = 'movie';
                                            if (movie.slug) {
                                                slug = movie.slug;
                                            } else if (movie.name) {
                                                slug = movie.name.toLowerCase()
                                                    .replace(/[^a-z0-9\s]/g, '')
                                                    .replace(/\s+/g, '-')
                                                    .trim();
                                            }

                                            const movieId = movie._id || movie.id || 'unknown';
                                            const movieSlug = movie.slug || slug;

                                            list.innerHTML += `
                                            <div class="movie-item" id="movie-id-${movieId}">
                                                <div class="episode-latest">
                                                    <a href="xem-phim.php?slug=${movieSlug}">
                                                        <span>${episodeText}</span>
                                                    </a>
                                                </div>
                                                <a href="thong-tin-phim.php?slug=${movieSlug}" title="${movie.name || 'Phim'}">
                                                    <div>
                                                        <img src="${poster}" alt="Phim ${movie.name || 'Unknown'}" onerror="this.src='/themes/img/default-poster.jpg'" />
                                                    </div>
                                                    <div class="score">
                                                        ${score}
                                                    </div>
                                                    <div class="name-movie">
                                                        ${movie.name || 'Unknown'}
                                                    </div>
                                                </a>
                                            </div>
                                        `;
                                        }
                                        // Render pagination
                                        paginationContainer.innerHTML = '';
                                        if (totalPages > 1) {
                                            for (let p = 1; p <= totalPages; p++) {
                                                const btn = document.createElement('button');
                                                btn.textContent = p;
                                                btn.style = `padding:6px 12px;background:${p === page ? '#297275' : '#222'};color:#fff;border:none;border-radius:4px;cursor:pointer;`;
                                                btn.onclick = function () {
                                                    currentPage = p;
                                                    renderPage(currentPage);
                                                    window.scrollTo({ top: list.offsetTop - 60, behavior: 'smooth' });
                                                };
                                                paginationContainer.appendChild(btn);
                                            }
                                        }
                                    }
                                    renderPage(currentPage);
                                }

                                // Gọi API lấy kết quả tìm kiếm (tải nhiều trang và gộp)
                                (async function () {
                                    const keyword = getSearchKeyword();
                                    console.log('Từ khoá tìm kiếm:', keyword);
                                    if (!keyword) {
                                        document.getElementById('search-movies-list').innerHTML = '<div style="color:#fff;padding:20px;text-align:center">Vui lòng nhập từ khoá tìm kiếm.</div>';
                                        return;
                                    }

                                    // Hiển thị loading
                                    const listElem = document.getElementById('search-movies-list');
                                    listElem.innerHTML = '<div style="color:#fff;padding:20px;text-align:center">Đang tìm kiếm phim hoạt hình (đang tải nhiều trang)...</div>';

                                    // Hàm parse dữ liệu phim và phân trang từ response
                                    function parseFromResponse(data) {
                                        let payload = data && data.data ? data.data : data;
                                        let movies = [];
                                        if (payload) {
                                            if (Array.isArray(payload.items)) {
                                                movies = payload.items;
                                            } else if (Array.isArray(payload)) {
                                                movies = payload;
                                            } else if (Array.isArray(payload.data)) {
                                                movies = payload.data;
                                            } else if (payload.movies && Array.isArray(payload.movies)) {
                                                movies = payload.movies;
                                            } else if (payload.results && Array.isArray(payload.results)) {
                                                movies = payload.results;
                                            }
                                        }
                                        // Tính tổng số trang nếu có dữ liệu phân trang
                                        let totalPages = 1;
                                        let pg = null;
                                        if (payload && payload.params && payload.params.pagination) pg = payload.params.pagination;
                                        else if (payload && payload.pagination) pg = payload.pagination;
                                        else if (data && data.pagination) pg = data.pagination;
                                        if (pg) {
                                            if (typeof pg.totalPages !== 'undefined') {
                                                totalPages = Number(pg.totalPages) || 1;
                                            } else if (typeof pg.totalItems !== 'undefined' && typeof pg.totalItemsPerPage !== 'undefined') {
                                                totalPages = Math.ceil(Number(pg.totalItems) / Number(pg.totalItemsPerPage));
                                            }
                                        }
                                        return { movies, totalPages };
                                    }

                                    try {
                                        const BASE_URL = 'https://phimapi.com/v1/api/tim-kiem';
                                        const firstUrl = `${BASE_URL}?keyword=${encodeURIComponent(keyword)}&page=1`;
                                        const firstRes = await axios.get(firstUrl);
                                        const firstParsed = parseFromResponse(firstRes.data);
                                        let allMovies = Array.isArray(firstParsed.movies) ? firstParsed.movies.slice() : [];

                                        // Xác định tổng số trang và giới hạn tối đa để tránh quá tải
                                        const MAX_PAGES = 10; // Có thể tăng/giảm tuỳ nhu cầu
                                        const totalPages = Math.min(firstParsed.totalPages || 1, MAX_PAGES);

                                        if (totalPages > 1) {
                                            const requests = [];
                                            for (let p = 2; p <= totalPages; p++) {
                                                const url = `${BASE_URL}?keyword=${encodeURIComponent(keyword)}&page=${p}`;
                                                requests.push(axios.get(url));
                                            }
                                            const responses = await Promise.allSettled(requests);
                                            responses.forEach(r => {
                                                if (r.status === 'fulfilled') {
                                                    const parsed = parseFromResponse(r.value.data);
                                                    if (Array.isArray(parsed.movies)) {
                                                        allMovies = allMovies.concat(parsed.movies);
                                                    }
                                                }
                                            });
                                        }

                                        // Nếu API không trả thông tin phân trang, thử fetch đến khi hết dữ liệu (an toàn: lặp tối đa 5 trang nữa)
                                        if (allMovies.length <= 0) {
                                            const fallbackRequests = [];
                                            for (let p = 2; p <= 6; p++) {
                                                const url = `${BASE_URL}?keyword=${encodeURIComponent(keyword)}&page=${p}`;
                                                fallbackRequests.push(axios.get(url));
                                            }
                                            const fbRes = await Promise.allSettled(fallbackRequests);
                                            fbRes.forEach(r => {
                                                if (r.status === 'fulfilled') {
                                                    const parsed = parseFromResponse(r.value.data);
                                                    if (Array.isArray(parsed.movies) && parsed.movies.length > 0) {
                                                        allMovies = allMovies.concat(parsed.movies);
                                                    }
                                                }
                                            });
                                        }

                                        // Loại trùng theo _id/slug/name
                                        const seen = new Set();
                                        const deduped = [];
                                        for (const m of allMovies) {
                                            const key = (m && (m._id || m.id || m.slug || m.name)) || '';
                                            if (!key) continue;
                                            if (seen.has(key)) continue;
                                            seen.add(key);
                                            deduped.push(m);
                                        }

                                        if (deduped.length > 0) {
                                            renderMovies(deduped);
                                        } else {
                                            listElem.innerHTML = '<div style="color:#fff;padding:20px;text-align:center">Không tìm thấy phim nào với từ khoá "' + keyword + '".</div>';
                                        }
                                    } catch (err) {
                                        console.log('Lỗi API:', err);
                                        listElem.innerHTML = '<div style="color:#fff;padding:20px;text-align:center">Có lỗi xảy ra khi tìm kiếm. Vui lòng thử lại sau.</div>';
                                    }
                                })();
                            </script>
                        </div>
                    </div>
                </div>
            </div>
            <script>
                const switch_tab = Object.values(document.getElementsByClassName('switch_tab'));
                const removeActiveTab = () => {
                    switch_tab.forEach(item => {
                        let title_tab_active = item.children[0].querySelector(".active");
                        let content_tab_active = item.children[1].querySelector(".active");
                        (typeof title_tab_active != "null") && title_tab_active.classList.remove("active");
                        (typeof content_tab_active != "null") && content_tab_active.classList.remove("active");
                    });
                }
                switch_tab.forEach(item_one => {
                    console.log(item_one.childNodes);
                    item_one.childNodes[1].childNodes.forEach(item => {
                        var title_tab = item;
                        title_tab.addEventListener("click", function () {
                            removeActiveTab();
                            var content_tab_active = this.getAttribute("active");
                            item_one.children[1].getElementsByClassName(content_tab_active)[0].classList.add("active");
                            this.setAttribute("class", "active");
                            // this.classlist.add("active");
                        })
                    })
                })
            </script>
            <style>
                .content_tab>div.active {
                    display: block;
                }

                .content_tab>div {
                    display: none;
                }

                .title_tab {
                    display: flex;
                }

                .title_tab>div {
                    flex: 0.5;
                    background-color: #000;
                    padding: 10px;
                    text-align: center;
                }

                .title_tab>div.active {
                    border-top: 2px solid #297275;
                }

                .switch_tab {
                    background: #3e3e3e;
                }

                .content_tab {
                    padding: 10px;
                }
            </style>
            <div id="ah_toast"></div>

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