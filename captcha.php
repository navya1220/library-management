<?php
session_start();
$random_num = md5(random_bytes(64));
$captcha_code = substr($random_num, 0, 6);
$_SESSION["vercode"] = $captcha_code;

// Output the code as plain text
header('Content-Type: text/plain');
echo $captcha_code;
?>