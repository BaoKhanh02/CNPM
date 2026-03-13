<h2>Dashboard Quản trị viên</h2>

<div>
    <p>Tổng CLB: <?= $stats['tong_clb'] ?></p>
    <p>Tổng người dùng: <?= $stats['tong_nguoi_dung'] ?></p>
    <p>Sự kiện chờ duyệt: <?= $stats['su_kien_cho_duyet'] ?></p>
    <p>CLB chờ duyệt: <?= $stats['clb_cho_duyet'] ?></p>
</div>

<hr>

<a href="index.php?url=admin&action=clb">Quản lý CLB</a> |
<a href="index.php?url=admin&action=users">Quản lý tài khoản</a> |
<a href="index.php?url=admin&action=duyetCLB">Duyệt CLB</a> |
<a href="index.php?url=admin&action=duyetSuKien">Duyệt sự kiện</a> |
<a href="index.php?url=admin&action=thongKe">Thống kê</a>