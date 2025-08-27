<?php
session_start();
require_once __DIR__ . '/includes/User.php';
$message = '';
if (isset($_GET['token'])) {
    $token = $_GET['token'];
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_send'])) {
        $new_password = trim($_POST['new_password'] ?? '');
        $re_new_password = trim($_POST['re_new_password'] ?? '');
        if (empty($new_password) || empty($re_new_password)) {
            $message = '<div class="noti-error flex flex-hozi-center">Vui lòng nhập đầy đủ mật khẩu mới!</div>';
        } elseif ($new_password !== $re_new_password) {
            $message = '<div class="noti-error flex flex-hozi-center">Mật khẩu nhập lại không khớp!</div>';
        } elseif (strlen($new_password) < 6) {
            $message = '<div class="noti-error flex flex-hozi-center">Mật khẩu phải từ 6 ký tự trở lên!</div>';
        } else {
            $user = new User();
            $result = $user->resetPassword($token, $new_password);
            if ($result['success']) {
                $message = '<div class="noti-success flex flex-hozi-center"><span class="material-icons-round margin-0-5">check_circle</span> Đổi mật khẩu thành công! Bạn có thể đăng nhập lại.</div>';
            } else {
                $message = '<div class="noti-error flex flex-hozi-center">' . $result['message'] . '</div>';
            }
        }
    }
} else {
    $message = '<div class="noti-error flex flex-hozi-center">Link đổi mật khẩu không hợp lệ hoặc đã hết hạn!</div>';
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <title>Thay đổi mật khẩu || AnimeHay</title>
    <meta name="description" content="Trang thay đổi mật khẩu" />
    <link rel="canonical" href="https://animehay.sbs//thay-doi-mat-khau" />
    <link rel="icon" href="https://animehay.sbs/themes/img/favicon.ico" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta charset="utf-8">
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Thay đổi mật khẩu || AnimeHay" />
    <meta property="og:description" content="Trang thay đổi mật khẩu" />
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

        <div class="ah_content">
            <div class="bg-black padding-10">
                <p>Hãy luôn truy cập tên miền <a href="#"><span
                            class="color-red-2">AnimeHay.Tv</span></a> Hoặc <a href="#"><span
                            class="color-red-2">Ahay.in</span></a> để được chuyển hướng tới tên miền mới nhất kể cả khi
                    bị chặn</p>
            </div>

            <div class="ah-form flex flex-column flex-hozi-center ah-frame-bg">
                <form action="" method="POST">
                    <div>
                        <label>Mật khẩu mới</label>
                        <input type="password" placeholder="Nhập mật khẩu mới" name="new_password">
                    </div>
                    <div>
                        <label>Nhập lại mật khẩu mới</label>
                        <input type="password" placeholder="Nhập lại mật khẩu mới" name="re_new_password">
                    </div>
                    <div id="message-line">
                        <?php if (!empty($message))
                            echo $message; ?>
                    </div>
                    <div>
                        <button type="submit" name="action_send" class="button-default color-white bg-red"
                            value="submit">Đổi mật khẩu</button>
                    </div>
                </form>
            </div>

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