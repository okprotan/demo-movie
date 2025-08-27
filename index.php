<?php
session_start();
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <title>
        Xem Phim Anime - Hoạt Hình Trung Quốc Hay Online || AnimeHay </title>
    <meta name="description"
        content="Web xem phim anime online tiếng việt, phim anime vietsub, tổng hợp phim hoạt hình nhật bản mới nhất & hay, hoạt hình trung quốc việt hoá, hoạt hình 3D" />
    <link rel="canonical" href="https://animehay.sbs/" />
    <link rel="icon" href="https://animehay.sbs/themes/img/favicon.ico" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta charset="utf-8">
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Xem Phim Anime - Hoạt Hình Trung Quốc Hay Online || AnimeHay" />
    <meta property="og:description"
        content="Web xem phim anime online tiếng việt, phim anime vietsub, tổng hợp phim hoạt hình nhật bản mới nhất & hay, hoạt hình trung quốc việt hoá, hoạt hình 3D" />
    <meta property="og:image" content="https://animehay.sbs//themes/img/logo.png" />
    <meta property="og:site_name" content="animehay.in" />
    <meta property="og:url" content="https://animehay.sbs/" />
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
        <?php include 'header.php'; ?>
        <div class="ah_content">
            <div class="bg-black padding-10">
                <p>Hãy luôn truy cập tên miền <a href="#"><span class="color-red-2">AnimeHay.Tv</span></a> Hoặc <a
                        href="#"><span class="color-red-2">Ahay.in</span></a> để được chuyển hướng tới tên miền mới nhất
                    kể cả khi
                    bị chặn</p>
            </div>
            <!-- <div class="noti-info bg-red">Hiện tại đang đứt cáp, một số khung giờ cao điểm nhà mạng sẽ bóp băng thông và gần như khó thể xem, bạn có thể quay lại vào thời điểm khác để xem mượt hơn, server FBO sẽ trở lại sớm</div> -->
            <div class="margin-10-0 bg-gray-2 flex flex-space-auto">
                <div
                    class="fs-17 fw-700 padding-0-20 color-gray inline-flex height-40 flex-hozi-center bg-black border-l-t">
                    Mới cập nhật
                </div>
                <div class="margin-r-5 fw-500">
                    <a href="#" class="bg-red padding-5-10 border-default">Anime</a>
                    <a href="#" class="bg-blue padding-5-10 border-default">CNA</a>
                </div>
            </div>
            <div class="movies-list ah-frame-bg" id="movies-container">
                <!-- Dữ liệu phim sẽ được load từ API -->
                <div class="loading-spinner" style="text-align: center; padding: 20px;">
                    <span>Đang tải dữ liệu...</span>
                </div>
            </div>
            <div class="pagination" id="pagination-container">
                <!-- Phân trang sẽ được render bằng JS -->
            </div>
            <script type="text/javascript">
                // Phân trang động cho phim mới cập nhật
                let currentPage = 1;
                let totalPages = 1;

                document.addEventListener('DOMContentLoaded', function () {
                    // Lấy page từ URL nếu có
                    let urlParams = new URLSearchParams(window.location.search);
                    let pageParam = parseInt(urlParams.get('page'));
                    let startPage = (!isNaN(pageParam) && pageParam > 0) ? pageParam : 1;
                    loadMoviesFromAPI(startPage);
                });

                function loadMoviesFromAPI(page = 1) {
                    currentPage = page;
                    const container = document.getElementById('movies-container');
                    container.innerHTML = '<div class="loading-spinner" style="text-align: center; padding: 20px;"><span>Đang tải dữ liệu...</span></div>';
                    fetch(`api.php?action=get_new_episodes&page=${page}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.status === 'success' && data.data) {
                                displayMovies(data.data);
                                // Nếu API trả về total, dùng luôn
                                if (data.total) {
                                    totalPages = data.total_pages ? data.total_pages : Math.ceil(data.total / (data.data.length || 24));
                                } else {
                                    totalPages = 20; // fallback nếu không có dữ liệu tổng
                                }
                                renderPagination(page);
                            } else {
                                container.innerHTML = '<div style="text-align: center; padding: 20px;"><span>Không thể tải dữ liệu</span></div>';
                                renderPagination(page);
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            container.innerHTML = '<div style="text-align: center; padding: 20px;"><span>Lỗi khi tải dữ liệu</span></div>';
                            renderPagination(page);
                        });
                }

                function renderPagination(page) {
                    const pagContainer = document.getElementById('pagination-container');
                    let html = '<div>';
                    let start = Math.max(1, page - 2);
                    let end = Math.min(totalPages, page + 2);

                    // Nút đầu
                    if (page > 1) {
                        html += `<a href="javascript:void(0)" data-page="1">Đầu</a>`;
                    }

                    // Nếu đang ở cuối dải thì dịch vùng hiển thị
                    if (page >= totalPages - 2) {
                        start = Math.max(1, totalPages - 4);
                        end = totalPages;
                    } else if (page > 3) {
                        start = page - 2;
                        end = page + 2;
                    }

                    // Nếu đang ở đầu dải thì giữ vùng đầu
                    if (page <= 3) {
                        start = 1;
                        end = Math.min(totalPages, 5);
                    }

                    for (let i = start; i <= end; i++) {
                        html += `<a href="javascript:void(0)" class="${page === i ? 'active_page' : ''}" data-page="${i}">${i}</a>`;
                    }

                    // Nút cuối
                    if (page < totalPages) {
                        html += `<a href="javascript:void(0)" data-page="${totalPages}">Cuối</a>`;
                    }

                    html += '</div>';
                    pagContainer.innerHTML = html;
                    Array.from(pagContainer.querySelectorAll('a[data-page]')).forEach(a => {
                        a.addEventListener('click', function (e) {
                            const p = parseInt(this.getAttribute('data-page'));
                            if (!isNaN(p) && p !== currentPage) {
                                // Cập nhật page trên URL khi chuyển trang
                                let url = new URL(window.location.href);
                                url.searchParams.set('page', p);
                                window.history.replaceState({}, '', url);
                                loadMoviesFromAPI(p);
                                window.scrollTo({ top: document.getElementById('movies-container').offsetTop - 50, behavior: 'smooth' });
                            }
                        });
                    });
                }

                function displayMovies(movies) {
                    const container = document.getElementById('movies-container');
                    let html = '';
                    if (!movies || movies.length === 0) {
                        container.innerHTML = '<div style="text-align: center; padding: 20px;"><span>Không có dữ liệu phim</span></div>';
                        return;
                    }
                    movies.forEach(movie => {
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

                        // Xử lý poster giống thong-tin-phim.php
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

                        // Xử lý điểm đánh giá từ API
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
                        const episodeUrl = movie.episode_current || 'full';

                        html += `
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
                    });
                    container.innerHTML = html;
                }
            </script>
            <script src="https://animehay.sbs/themes/styles/carousel/owl.carousel.min.js"></script>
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