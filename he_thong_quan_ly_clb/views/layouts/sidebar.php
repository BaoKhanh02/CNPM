<?php
function active($keyword) {
    return strpos($_SERVER['REQUEST_URI'], $keyword) !== false ? 'active' : '';
}
?>

<div class="sidebar" id="sidebar">

    <div class="sidebar-user">
        <i class="fa fa-user-circle"></i>
        <div>
            <strong><?= $_SESSION['user']['ho_ten'] ?? '' ?></strong>
            <div style="font-size:12px;color:#94a3b8">
                <?= $_SESSION['user']['vai_tro'] ?? '' ?>
            </div>
        </div>
    </div>

    <a class="<?= active('dashboard') ?>"
       href="/he_thong_quan_ly_clb/public/dashboard">
        <i class="fa fa-house"></i> Dashboard
    </a>

    <a class="<?= active('clb') ?>"
       href="/he_thong_quan_ly_clb/public/clb/">
        <i class="fa fa-book"></i> Câu Lạc Bộ
    </a>

    <a class="<?= active('su-kien') ?>"
       href="/he_thong_quan_ly_clb/public/su-kien/list">
        <i class="fa fa-calendar"></i> Sự Kiện
    </a>

    <a class="<?= active('thanh-vien') ?>"
       href="/he_thong_quan_ly_clb/public/thanh-vien/list">
        <i class="fa fa-users"></i> Thành Viên
    </a>

    <a class="<?= active('tai-chinh') ?>"
       href="/he_thong_quan_ly_clb/public/tai-chinh/list">
        <i class="fa fa-coins"></i> Tài Chính
    </a>

    <a class="<?= active('thong-bao') ?>"
       href="/he_thong_quan_ly_clb/public/thong-bao/list">
        <i class="fa fa-bell"></i> Thông Báo
    </a>

    <?php if ($_SESSION['user']['vai_tro'] === 'admin'): ?>
        <a class="<?= active('admin') ?>"
           href="/he_thong_quan_ly_clb/public/admin/duyet-clb">
            <i class="fa fa-shield-halved"></i> Admin Panel
        </a>
    <?php endif; ?>

</div>

<div class="content">