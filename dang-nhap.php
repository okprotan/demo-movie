<?php
session_start();
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <title>
        Trang thành viên đăng nhập || AnimeHay </title>
    <meta name="description" content="Trang thành viên đăng nhập" />
    <link rel="canonical" href="https://animehay.sbs//dang-nhap" />
    <link rel="icon" href="https://animehay.sbs/themes/img/favicon.ico" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta charset="utf-8">
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Trang thành viên đăng nhập || AnimeHay" />
    <meta property="og:description" content="Trang thành viên đăng nhập" />
    <meta property="og:image" content="" />
    <meta property="og:site_name" content="animehay.in" />
    <meta property="og:locale" content="vi_VN" />
    <meta name="robots" content="index, follow, noodp">
    <link href="https://animehay.sbs/themes/styles/css.css?v=1.5.8" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/polyfill/v3/polyfill.js"></script>
    <script type="text/javascript" src="https://animehay.sbs/themes/js_ob/axios.min.js?v=1.7.9"></script>
    <link href="https://animehay.sbs/themes/styles/dark.css?v=1.5.8" rel="stylesheet" />
    <script type="text/javascript" src="https://animehay.sbs/themes/js_ob/sweetalert2.min.js?v=1.7.9"></script>
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <script type="text/javascript" src="https://animehay.sbs/themes/js_ob/object.js?v=1.7.9"></script>
    <script type="text/javascript" src="https://animehay.sbs/themes/js_ob/class.js?v=1.7.9"></script>
    <script type="text/javascript" src="https://animehay.sbs/themes/js_ob/function.js?v=1.7.9"></script>
</head>

<body class="scroll-bar">
    <?php
    $googleConfig = require __DIR__ . '/config/google.php';
    $clientId = $googleConfig['client_id'];
    ?>
    <div id="fb-root"></div>
    <div id="ah_wrapper">
        <?php include('header.php'); ?>
        <div class="ah_content">
            <div class="bg-black padding-10">
                <p>Hãy luôn truy cập tên miền <a href="https://animehay.tv/"><span
                            class="color-red-2">AnimeHay.Tv</span></a> Hoặc <a href="https://ahay.in/"><span
                            class="color-red-2">Ahay.in</span></a> để được chuyển hướng tới tên miền mới nhất kể cả khi
                    bị chặn</p>
            </div>
            <!-- <div class="noti-info bg-red">Hiện tại đang đứt cáp, một số khung giờ cao điểm nhà mạng sẽ bóp băng thông và gần như khó thể xem, bạn có thể quay lại vào thời điểm khác để xem mượt hơn, server FBO sẽ trở lại sớm</div> -->

            <div class="login-page">
                <div class="margin-10-0 bg-gray-2">
                    <div
                        class="fs-17 fw-700 padding-0-20 color-gray inline-flex height-40 flex-hozi-center bg-black border-l-t">
                        Đăng nhập thành viên
                    </div>
                </div>
                <div class="ah-form flex flex-column flex-hozi-center frame-bg">
                    <div>
                        <div class="g_id_signin" data-type="standard" data-callback="onSuccess"></div>
                    </div>
                    <form action="process/login.php" method="POST">
                        <div>
                            <label>Email</label>
                            <input type="email" placeholder="Nhập email của bạn"
                                value="<?php echo isset($_SESSION['login_data']['email']) ? htmlspecialchars($_SESSION['login_data']['email']) : ''; ?>"
                                name="email">
                        </div>
                        <div>
                            <label>Mật khẩu</label>
                            <input type="password" placeholder="Nhập mật khẩu của bạn" name="password">
                        </div>
                        <div id="message-line">
                            <?php if (isset($_SESSION['login_errors'])): ?>
                                <div class="error-message"
                                    style="color: red; margin: 10px 0; padding: 10px; background: #ffe6e6; border: 1px solid #ff9999; border-radius: 4px;">
                                    <?php foreach ($_SESSION['login_errors'] as $error): ?>
                                        <div><?php echo htmlspecialchars($error); ?></div>
                                    <?php endforeach; ?>
                                </div>
                                <?php unset($_SESSION['login_errors']); ?>
                            <?php endif; ?>

                            <?php if (isset($_SESSION['login_success'])): ?>
                                <div class="success-message"
                                    style="color: green; margin: 10px 0; padding: 10px; background: #e6ffe6; border: 1px solid #99ff99; border-radius: 4px;">
                                    <?php echo htmlspecialchars($_SESSION['login_success']); ?>
                                </div>
                                <?php unset($_SESSION['login_success']); ?>
                            <?php endif; ?>
                        </div>
                        <div class="flex flex-hozi-center flex-column">
                            <div class="flex flex-hozi-center">
                                <button type="submit" class="button-default color-white bg-red" name="action_login"
                                    value="submit">Đăng nhập</button>
                                <a href="quen-mat-khau.php" class="margin-0-10">Quên mật khẩu ?</a>
                            </div>
                            <div>
                                <a href="dang-ky.php" class="button-default bg-green margin-5-0 padding-10-20">Đăng
                                    ký</a>
                            </div>
                        </div>
                    </form>
                    <div class="flex flex-hozi-center margin-10-0">
                        <div id="g_id_onload" data-client_id="<?php echo htmlspecialchars($clientId); ?>"
                            data-context="signin" data-ux_mode="popup" data-callback="onSuccess"
                            data-auto_prompt="false">
                        </div>
                    </div>
                </div>
            </div>
            <script type="text/javascript">
                function onSuccess(response) {
                    if (!response || !response.credential) {
                        Toast("Không nhận được phản hồi từ Google.");
                        return;
                    }
                    var id_token = response.credential;
                    var xhr = new XMLHttpRequest();
                    xhr.open('POST', 'process/google-callback.php');
                    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                    xhr.onload = function () {
                        try {
                            let rps = JSON.parse(xhr.responseText || '{}');
                            if (rps.status === "login_success") {
                                window.location.href = "<?php echo SITE_URL; ?>/index.php";
                                return;
                            }
                        } catch (e) { }
                        Toast("Đăng nhập không thành công!");
                    };
                    xhr.onerror = function () { Toast("Lỗi mạng khi gửi yêu cầu đăng nhập."); };
                    xhr.send('idtoken=' + encodeURIComponent(id_token));
                }

                function signOut() {
                    window.location.href = "<?php echo SITE_URL; ?>/index.php";
                }

                function onFailure() {
                    Toast("Đăng nhập không thành công!");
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