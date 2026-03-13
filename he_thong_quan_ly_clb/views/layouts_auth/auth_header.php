<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập - CLB Manager</title>
    <link rel="stylesheet" href="/he_thong_quan_ly_clb/public/assets/css/style.css">
</head>
<body class="auth-body">