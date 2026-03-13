<h2>Dashboard</h2>

<?php
$role = $_SESSION['user']['vai_tro'];

if ($role == 'admin') {
    echo "<p>Chào Admin! Bạn có toàn quyền hệ thống.</p>";
}

if ($role == 'chu_nhiem') {
    echo "<p>Bạn là Chủ nhiệm CLB. Quản lý hoạt động CLB tại đây.</p>";
}

if ($role == 'thanh_vien') {
    echo "<p>Bạn là Thành viên CLB. Tham gia sự kiện và tích điểm.</p>";
}

if ($role == 'sinh_vien') {
    echo "<p>Bạn là Sinh viên. Khám phá và đăng ký CLB.</p>";
}
?>