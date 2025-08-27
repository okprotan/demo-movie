<?php
session_start();
// Tạo mã captcha
$chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
$captcha_code = '';
for ($i = 0; $i < 6; $i++) {
    $captcha_code .= $chars[rand(0, strlen($chars) - 1)];
}
$_SESSION['captcha_code'] = $captcha_code;

// Tạo ảnh captcha
$width = 80;
$height = 30;
$image = imagecreatetruecolor($width, $height);
$bg_color = imagecolorallocate($image, 0, 0, 0);
$text_color = imagecolorallocate($image, 255, 255, 0);
imagefilledrectangle($image, 0, 0, $width, $height, $bg_color);

// Thêm text
$font_size = 5;
$font_x = 10;
$font_y = 7;
imagestring($image, $font_size, $font_x, $font_y, $captcha_code, $text_color);

// Header xuất ảnh
header('Content-Type: image/png');
imagepng($image);
imagedestroy($image);
?>