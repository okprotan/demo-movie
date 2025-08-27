<?php
session_start();
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <title>
        Trang đăng ký thành viên || AnimeHay </title>
    <meta name="description" content="Trang đăng ký thành viên" />
    <link rel="canonical" href="https://animehay.sbs//dang-ky" />
    <link rel="icon" href="https://animehay.sbs/themes/img/favicon.ico" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta charset="utf-8">
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Trang đăng ký thành viên || AnimeHay" />
    <meta property="og:description" content="Trang đăng ký thành viên" />
    <meta property="og:image" content="" />
    <meta property="og:site_name" content="animehay.in" />
    <meta property="og:url" content="https://animehay.sbs//dang-ky" />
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
            <div class="bg-black padding-10">
                <p>Hãy luôn truy cập tên miền <a href="https://animehay.tv/"><span class="color-red-2">AnimeHay.Tv</span></a> Hoặc <a href="https://ahay.in/"><span class="color-red-2">Ahay.in</span></a> để được chuyển hướng tới tên miền mới nhất kể cả khi
                    bị chặn</p>
            </div>
            <!-- <div class="noti-info bg-red">Hiện tại đang đứt cáp, một số khung giờ cao điểm nhà mạng sẽ bóp băng thông và gần như khó thể xem, bạn có thể quay lại vào thời điểm khác để xem mượt hơn, server FBO sẽ trở lại sớm</div> -->

            <script type="text/javascript">
                var verifyCallback = function(response) {
                    document.getElementById('capcha_hidden').value = response;
                    console.log(response);
                }
                var onloadCallback = function() {
                    grecaptcha.render('html_element', {
                        'sitekey': '6LdMRIwqAAAAAIZlIaS2kTj9gAgWljC2VEfKaROG',
                        'callback': verifyCallback,
                        'theme': 'dark'
                    });
                };
            </script>

            <div class="register-page">
                <div class="margin-10-0 bg-gray-2">
                    <div class="fs-17 fw-700 padding-0-20 color-gray inline-flex height-40 flex-hozi-center bg-black border-l-t">
                        Đăng ký
                    </div>
                </div>
                
                <?php
                // Hiển thị thông báo lỗi
                if (isset($_SESSION['register_errors']) && !empty($_SESSION['register_errors'])) {
                    echo '<div class="bg-red color-white padding-10 margin-10-0">';
                    foreach ($_SESSION['register_errors'] as $error) {
                        echo '<p>' . htmlspecialchars($error) . '</p>';
                    }
                    echo '</div>';
                    unset($_SESSION['register_errors']);
                }
                
                // Hiển thị thông báo thành công
                if (isset($_SESSION['register_success'])) {
                    echo '<div class="bg-green color-white padding-10 margin-10-0">';
                    echo '<p>' . htmlspecialchars($_SESSION['register_success']) . '</p>';
                    echo '</div>';
                    unset($_SESSION['register_success']);
                }
                
                // Lấy dữ liệu đã nhập (nếu có lỗi)
                $savedData = isset($_SESSION['register_data']) ? $_SESSION['register_data'] : [];
                if (isset($_SESSION['register_data'])) {
                    unset($_SESSION['register_data']);
                }
                ?>
                
                <div class="ah-form flex flex-column flex-hozi-center ah-frame-bg">
                    <form action="process/register.php" id="reg-form" method="POST">
                        <div>
                            <label>Biệt danh</label>
                            <input type="text" placeholder="Biệt danh bạn muốn đặt" 
                                   value="<?php echo htmlspecialchars($savedData['nickname'] ?? ''); ?>" 
                                   name="nickname" required>
                        </div>
                        <div>
                            <label>Email</label>
                            <input type="email" placeholder="Nhập email của bạn" 
                                   value="<?php echo htmlspecialchars($savedData['email'] ?? ''); ?>" 
                                   name="email" required>
                        </div>
                        <div>
                            <label>Mật khẩu</label>
                            <input type="password" placeholder="Nhập mật khẩu của bạn" 
                                   name="password" required minlength="6">
                        </div>
                        <div>
                            <label>Nhập lại mật khẩu</label>
                            <input type="password" placeholder="Nhập lại mật khẩu của bạn" 
                                   name="re_password" required minlength="6">
                        </div>
                        <div>
                            <input type="hidden" name="capcha_hidden" id="capcha_hidden">
                        </div>
                        <div>
                            <div id="html_element"></div>
                        </div>
                        <div id="message-line"></div>
                        <div class="flex flex-hozi-center flex-column">
                            <button type="submit" name="action_register" value="submit" 
                                    class="button-default bg-green margin-5-0 padding-10-20">Đăng ký</button>
                            <div class="margin-10-0">
                                Bạn đã có tài khoản ? <a href="/dang-nhap">Đăng nhập</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <script src="https://www.google.com/recaptcha/api.js?onload=onloadCallback&render=explicit" async defer>
            </script>

            <div id="ah_toast"></div>

        </div>

        <div class="ah_footer">
            <div class="flex flex-hozi-center flex-space-auto">
                <div class="logo-footer">
                    <img src="https://animehay.sbs/themes/img/logo-footer.png?v=1.1.9" />
                </div>
                <div>
                    <a href="/quang-cao">
                <img src="https://animehay.sbs/themes/img/ads_click.png?v=1.1.9">
            </a>
                </div>
            </div>
        </div>

    </div>

</body>

</html>