<?php
// Bắt đầu session ngay từ đầu
session_start();
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <title>Trang quản lí tài khoản || AnimeHay</title>
    <meta name="description" content="" />
    <link rel="canonical" href="" />
    <link rel="icon" href="https://animehay.sbs/themes/img/favicon.ico" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta charset="utf-8">
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Trang quản lí tài khoản || AnimeHay" />
    <meta property="og:description" content="" />
    <meta property="og:image" content="" />
    <meta property="og:site_name" content="animehay.in" />
    <meta property="og:url" content="" />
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
        <?php include_once '../header.php'; ?>
        <div class="ah_content">
            <div class="bg-black padding-10">
                <p>Hãy luôn truy cập tên miền <a href="https://animehay.tv/"><span
                            class="color-red-2">AnimeHay.Tv</span></a> Hoặc <a href="https://ahay.in/"><span
                            class="color-red-2">Ahay.in</span></a> để được chuyển hướng tới tên miền mới nhất kể cả khi
                    bị chặn</p>
            </div>
            <!-- <div class="noti-info bg-red">Hiện tại đang đứt cáp, một số khung giờ cao điểm nhà mạng sẽ bóp băng thông và gần như khó thể xem, bạn có thể quay lại vào thời điểm khác để xem mượt hơn, server FBO sẽ trở lại sớm</div> -->

            <div class="ah-frame-bg border-radius-0 flex flex-space-auto fw-700 fs-15">
                <div>
                    Hello <span class="color-red-2"><?php echo htmlspecialchars($currentUser['nickname']); ?></span>
                </div>
                <div>

                    <div class="flex flex-hozi-center flex-ver-right">
                        <span class="fs-19 margin-r-5 fw-500">0</span>
                        <img src="https://animehay.sbs/themes/img/coins.png?v=1.1.9" class="w-20" />
                    </div>
                </div>
            </div>
            <div class="flex">
                <div class="list-menu-account flex-column bg-black" style="display: inline-block;">
                    <a href="ho-so.php" class="flex flex-hozi-center "><span class="material-icons-round margin-0-5">
                            account_box
                        </span>
                        <div class='name-menu'>Hồ sơ</div>
                    </a>
                    <a href="nap-xu.php" class="flex flex-hozi-center "><span class="material-icons-round margin-0-5">
                            price_change
                        </span>
                        <div class='name-menu'>Nạp xu</div>
                    </a>
                    <a href="lich-su-giao-dich.php" class="flex flex-hozi-center "><span
                            class="material-icons-round margin-0-5">
                            receipt_long
                        </span>
                        <div class='name-menu'>Lịch sử giao dịch</div>
                    </a>
                    <a href="cua-hang.php" class="flex flex-hozi-center active"><span
                            class="material-icons-round margin-0-5">
                            store
                        </span>
                        <div class='name-menu'>Cửa hàng</div>
                    </a>
                </div>
                <div class="flex-1">

                    <div id="shopping-page">
                        <div id="message-line"></div>
                        <div class="ah-frame-bg border-radius-0">
                            <div class="flex flex-wrap">
                                <form action="" method="post">
                                    <div class="flex flex-column flex-hozi-center bg-black padding-5 border-radius-5">
                                        <img src="https://i.imgur.com/8HZWnBC.png" class="w-100-percent" />
                                        <div class="color-yellow-2 fw-500 fs-21">
                                            VIP 1 Tháng </div>
                                        <div class="margin-10 fw-500">
                                            Xoá quảng cáo
                                        </div>
                                        <div class="margin-b-10">

                                            <div class="flex flex-hozi-center flex-ver-right">
                                                <span class="fs-19 margin-r-5 fw-500">300</span>
                                                <img src="https://animehay.sbs/themes/img/coins.png?v=1.1.9"
                                                    class="w-20" />
                                            </div>
                                        </div>
                                        <input type="hidden" value="1" name="product_id" />
                                        <div>
                                            <button type="submit" class="bg-red padding-10-20 color-white">Mua</button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
            <script type="text/javascript">
                const $list_menu_account = document.getElementsByClassName("name-menu");
                if (window.innerWidth < 350) {
                    [...$list_menu_account].forEach(item => {
                        item.style.display = "none";
                    })
                }
            </script>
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
</body>
</html>