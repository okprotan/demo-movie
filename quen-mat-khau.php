<?php
session_start();
?>
<?php
$success_message = '';
// Xử lý POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_send'])) {
    require_once __DIR__ . '/config/mail.php';
    require_once __DIR__ . '/includes/User.php';
    $email = trim($_POST['email'] ?? '');
    $capcha = trim($_POST['capcha'] ?? '');
    $message = '';
    if (empty($email)) {
        $message = 'Vui lòng nhập email.';
    } elseif (empty($capcha)) {
        $message = 'Vui lòng nhập mã captcha.';
    } elseif (!isset($_SESSION['captcha_code']) || strtolower($capcha) !== strtolower($_SESSION['captcha_code'])) {
        $message = '<div class="noti-error flex flex-hozi-center"><span class="material-icons-round margin-0-5">error</span> Capcha không đúng!</div>';
    } else {
        $user = new User();
        $result = $user->createResetPasswordToken($email);
        if ($result['success']) {
            $token = $result['token'];
            // Gửi email đổi mật khẩu
            $mail = getMailer();
            $mail->addAddress($email);
            $mail->Subject = 'Yêu cầu đặt lại mật khẩu AnimeHay';
            $resetLink = SITE_URL . '/thay-doi-mat-khau.php?token=' . $token;
            $expireTime = date('d/m/Y H:i:s', strtotime($result['expires'] ?? 'now'));
            $mail->Body = '<p>Bạn vừa yêu cầu đặt lại mật khẩu cho tài khoản AnimeHay.</p>' .
                '<p><a href="' . $resetLink . '" style="display:inline-block;padding:10px 20px;background:#e53935;color:#fff;text-decoration:none;border-radius:5px;font-weight:bold;" target="_blank" rel="noopener">Đổi mật khẩu</a></p>' .
                '<p>Thời gian yêu cầu: <b>' . $expireTime . '</b></p>' .
                '<p>Nếu không phải bạn, hãy bỏ qua email này.</p>';
            $mail->AltBody = "Bạn vừa yêu cầu đặt lại mật khẩu cho tài khoản AnimeHay.\n\nĐổi mật khẩu: $resetLink\nThời gian yêu cầu: $expireTime\n\nNếu không phải bạn, hãy bỏ qua email này.";
            try {
                $mail->send();
                $message = '<div class="noti-success flex flex-hozi-center"><span class="material-icons-round margin-0-5"> check_circle </span> Gửi thành công, vui lòng kiểm tra hộp thư!</div>';
            } catch (Exception $e) {
                $message = 'Gửi email thất bại: ' . $mail->ErrorInfo;
            }
        } else {
            if (strpos($result['message'], 'Email không tồn tại') !== false) {
                $message = '<div class="noti-error flex flex-hozi-center"><span class="material-icons-round margin-0-5">error</span> Email này không tồn tại trong hệ thống!</div>';
            } else {
                $message = $result['message'];
            }
        }
    }
    if ($message && strpos($message, 'Gửi thành công') !== false) {
        $success_message = '<div class="noti-success flex flex-hozi-center"><span class="material-icons-round margin-0-5"> check_circle </span> Gửi thành công, vui lòng kiểm tra hộp thư!</div>';
    }
    echo '<script>document.getElementById("message-line").innerHTML = "' . addslashes($message) . '";</script>';
    if ($message && (strpos($message, 'noti-error') !== false || strpos($message, 'noti-success') !== false)) {
        echo '<script>document.getElementById("message-line").innerHTML = "' . addslashes($message) . '";</script>';
    }
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <title>
        Trang tìm lại mật khẩu || AnimeHay </title>
    <meta name="description" content="Trang tìm lại mật khẩu" />
    <link rel="canonical" href="https://animehay.sbs//quen-mat-khau" />
    <link rel="icon" href="https://animehay.sbs/themes/img/favicon.ico" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta charset="utf-8">
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Trang tìm lại mật khẩu || AnimeHay" />
    <meta property="og:description" content="Trang tìm lại mật khẩu" />
    <meta property="og:image" content="" />
    <meta property="og:site_name" content="animehay.in" />
    <meta property="og:locale" content="vi_VN" />
    <meta name="robots" content="noindex">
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

            <div class="ah-form flex flex-column flex-hozi-center ah-frame-bg">
                <form action="" method="POST">
                    <div>
                        <label>Email</label>
                        <input type="email" placeholder="Nhập email của bạn" value="" name="email">
                    </div>

                    <div class="flex flex-hozi-center bg-black">
                        <div><img src="process/captcha.php" width="100" alt="captcha"></div>
                        <input type="text" placeholder="Nhập mã xác minh" name="capcha">
                        <input type="hidden" value="09efdda0c374ed82aabfd4e16eab361a" name="capcha_hidden">
                    </div>
                    <div id="message-line">
                        <?php if (!empty($success_message)) echo $success_message; ?>
                    </div>
                    <div>
                        <button type="submit" name="action_send" class="button-default color-white bg-red" value="submit">Tìm lại mật khẩu</button>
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