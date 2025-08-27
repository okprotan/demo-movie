<?php
?><!DOCTYPE html>
<html lang="vi">

<head>
    <title>
        Lịch sử xem phim của bạn || AnimeHay </title>
    <meta name="description" content="Trang lịch sử xem phim của bạn trên AnimeHay.TV" />
    <link rel="canonical" href="https://animehay.sbs//lich-su" />
    <link rel="icon" href="https://animehay.sbs/themes/img/favicon.ico" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta charset="utf-8">
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Lịch sử xem phim của bạn || AnimeHay" />
    <meta property="og:description" content="Trang lịch sử xem phim của bạn trên AnimeHay.TV" />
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
            <div class="history">
                <div class="margin-10-0 bg-gray-2">
                    <div
                        class="fs-17 fw-700 padding-0-20 color-gray inline-flex height-40 flex-hozi-center bg-black border-l-t">
                        Lịch sử xem
                    </div>
                </div>
                <div class="display_axios">
                    <div class="watch-history" id="watch-history"></div>
                </div>
            </div>

            <div id="ah_toast"></div>

        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const container = document.getElementById('watch-history');
                try {
                    const raw = localStorage.getItem('watch_history');
                    let list = [];
                    if (raw) { list = JSON.parse(raw) || []; }
                    if (!Array.isArray(list) || list.length === 0) {
                        container.innerHTML = '<div style="padding: 20px; color: #ccc;">Chưa có lịch sử xem</div>';
                        return;
                    }
                    // Render theo UI có sẵn (.watch-history .item)
                    const html = list.map(function (it) {
                        const hrefInfo = 'thong-tin-phim.php?slug=' + encodeURIComponent(it.slug);
                        const hrefWatch = 'xem-phim.php?slug=' + encodeURIComponent(it.slug) + '&episode=' + encodeURIComponent(it.episode_name || 'Tập 1');
                        const poster = it.poster || '/themes/img/default-poster.jpg';
                        const ep = it.episode_name || '';
                        const name = it.name || '';
                        const timeStr = it.updated_at ? new Date(it.updated_at).toLocaleString('vi-VN') : '';
                        return (
                            '<div class="item">'
                            + '<a href="' + hrefWatch + '" title="' + name.replace(/"/g, '&quot;') + '">'
                            + '<div><img src="' + poster + '" alt="' + name.replace(/"/g, '&quot;') + '" onerror="this.src=\'/themes/img/default-poster.jpg\'" /></div>'
                            + '<div>'
                            + '<div>' + name + '</div>'
                            + '<div>Tập gần nhất: ' + ep + '</div>'
                            + (timeStr ? '<div class="fs-12 color-gray">' + timeStr + '</div>' : '')
                            + '</div>'
                            + '</a>'
                            + '</div>'
                        );
                    }).join('');
                    container.innerHTML = html;
                } catch (e) {
                    container.innerHTML = '<div style="padding: 20px; color: #ccc;">Chưa có lịch sử xem</div>';
                }
            });
        </script>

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