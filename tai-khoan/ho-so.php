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
                    <a href="ho-so.php" class="flex flex-hozi-center active"><span
                            class="material-icons-round margin-0-5">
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
                    <a href="cua-hang.php" class="flex flex-hozi-center "><span class="material-icons-round margin-0-5">
                            store
                        </span>
                        <div class='name-menu'>Cửa hàng</div>
                    </a>
                </div>
                <div class="flex-1">
                    <script type="text/javascript" src="https://animehay.sbs/themes/js_ob/croppie.js?v=1.7.9"></script>
                    <link href="https://animehay.sbs/themes/styles/croppie.css?v=1.5.8" rel="stylesheet" />
                    <div id="user-profile">

                        <div id="modal" class="modal" style="display:none">
                            <div>
                                <div>Tải lên ảnh đại diện</div>
                                <a href="javascript:$modal.toggleModal()"><span class="material-icons-round margin-0-5">
                                        close
                                    </span></a>
                            </div>
                            <div class="upload-area">
                                <form action="/file-upload">
                                    <div class="fallback">
                                        <div id="show-image-upload">
                                        </div>
                                        <input name="file" type="file" id="upload-avatar" class="display-none"
                                            accept="image/*" />
                                        <div class="option-avatar">

                                        </div>
                                        <div class="button-default padding-10-20 bg-red color-white" id="select-avatar"
                                            onclick="showSelectAvatar()"><span class="material-icons-round margin-0-5">
                                                cloud_upload
                                            </span> Tải ảnh lên</div>
                                        <div class="fw-500 margin-t-10">Upload ảnh 18+ sẽ bị khoá nick ngay lập tức
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <form action="" method="post" id="form-user-profile" class="ah-frame-bg border-radius-0">
                            <div class="flex flex-column">
                                <div class="left flex flex-ver-center">
                                    <div class="avatar flex flex-column flex-hozi-center">
                                        <img src="<?php echo $base_url; ?>themes/img/avt.png" />
                                        <div class="level-user margin-t-5">
                                            <span>Lv.1</span>
                                        </div>
                                        <div class="button-default margin-t-10" onclick="showModal()">
                                            Thay Avatar
                                        </div>
                                    </div>
                                </div>
                                <div class="right margin-l-5 flex-1">
                                    <div class="input-zero">
                                        <div class="label">Biệt danh</div>
                                        <div><input name="nickname"
                                                value="<?php echo htmlspecialchars($currentUser['nickname']); ?>"
                                                type="text" placeholder="Nhập biệt danh của bạn"></div>
                                    </div>
                                    <div class="input-zero">
                                        <div class="label">Châm ngôn</div>
                                        <div><input name="quote" value="" type="text"></div>
                                    </div>
                                    <div class="input-zero">
                                        <div class="label">Email</div>
                                        <div><input name="email"
                                                value="<?php echo htmlspecialchars($currentUser['email']); ?>"
                                                type="email" placeholder="Nhập email của bạn" disabled></div>
                                    </div>
                                    <div class="input-zero">
                                        <div class="label">Ngày tham gia</div>
                                        <div><input name="joined_time" value="<?php
                                        if (isset($currentUser['created_at'])) {
                                            $date = new DateTime($currentUser['created_at']);
                                            echo $date->format('d/m/Y');
                                        } else {
                                            echo date('d/m/Y');
                                        }
                                        ?>" type="text" placeholder="Ngày tham gia" disabled></div>
                                    </div>
                                    <div class="input-zero">
                                        <div class="label">Kinh nghiệm</div>
                                        <div><input name="exp"
                                                value="<?php echo htmlspecialchars($currentUser['exp'] ?? '0'); ?>/30"
                                                type="text" disabled></div>
                                    </div>
                                    <div class="input-zero">
                                        <div class="label">Tiền xu</div>
                                        <div><input name="coins"
                                                value="<?php echo htmlspecialchars($currentUser['coins'] ?? '0'); ?>"
                                                type="text" disabled></div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-ver-center">
                                <button type="submit" class="button-default bg-red color-white"><span
                                        class="material-icons-round margin-0-5">
                                        save
                                    </span>Lưu</button>
                            </div>
                        </form>
                        <div id="message-line"></div>
                    </div>
                    <script type="text/javascript"
                        src="https://animehay.sbs/themes/js_ob/user.profile.js?v=1.7.9"></script>
                    <style>
                        .upload-area {
                            border: 2px dashed #fff;
                            height: 300px;
                            /* width: 400px; */
                            border-radius: 5px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            flex-direction: column;
                        }
                    </style>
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