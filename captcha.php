<?php
session_start();

$captcha_code = '';
$captcha_length = 5;
$characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';

for ($i = 0; $i < $captcha_length; $i++) {
    $captcha_code .= $characters[rand(0, strlen($characters) - 1)];
}

$_SESSION['captcha_code'] = $captcha_code;

$img = imagecreatetruecolor(130, 40);
$bg_color = imagecolorallocate($img, 255, 255, 255);
$text_color = imagecolorallocate($img, 0, 0, 0);
$line_color = imagecolorallocate($img, 64, 64, 64);
$pixel_color = imagecolorallocate($img, 100, 100, 100);

imagefilledrectangle($img, 0, 0, 130, 40, $bg_color);

// Add noise lines
for ($i = 0; $i < 3; $i++) {
    imageline($img, 0, rand() % 50, 200, rand() % 50, $line_color);
}

// Add random pixels
for ($i = 0; $i < 500; $i++) {
    imagesetpixel($img, rand() % 200, rand() % 50, $pixel_color);
}
imagestring($img, 5, 30, 10, $captcha_code, $text_color);


header("Content-type: image/png");
imagepng($img);
imagedestroy($img);
?>
