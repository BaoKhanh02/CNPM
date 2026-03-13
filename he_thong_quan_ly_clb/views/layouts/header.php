<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>CLB Manager</title>

    <link rel="stylesheet" href="/he_thong_quan_ly_clb/public/assets/css/style.css">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="topbar">
    <div class="topbar-left">
        <i class="fa fa-bars toggle-btn" onclick="toggleSidebar()"></i>
        <h3>CLB Manager</h3>
    </div>

    <div class="topbar-right">
        <span>
            <?= $_SESSION['user']['ho_ten'] ?? 'Guest' ?>
        </span>

        <span class="role-badge">
            <?= $_SESSION['user']['vai_tro'] ?? '' ?>
        </span>

        <a class="logout-btn"
           href="/he_thong_quan_ly_clb/public/auth/logout">
            Đăng xuất
        </a>
    </div>
</div>

<div class="layout">