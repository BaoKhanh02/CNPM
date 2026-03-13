<?php
require_once __DIR__ . "/../core/Model.php";

class DiemDanh extends Model {

    // Lấy danh sách đã đăng ký sự kiện
    public function getDanhSachDangKy($su_kien_id) {
        $sql = "SELECT dk.*, nd.ho_ten 
                FROM dang_ky_su_kien dk
                JOIN nguoi_dung nd ON dk.tv_id = nd.nguoi_dung_id
                WHERE dk.su_kien_id = ? AND dk.trang_thai='da_dang_ky'";
        return $this->query($sql, [$su_kien_id]);
    }

    // Điểm danh
    public function diemDanh($su_kien_id, $tv_id) {
        $sql = "UPDATE dang_ky_su_kien 
                SET da_diem_danh = 1 
                WHERE su_kien_id = ? AND tv_id = ?";
        return $this->execute($sql, [$su_kien_id, $tv_id]);
    }

    // Kiểm tra đã điểm danh chưa
    public function daDiemDanh($su_kien_id, $tv_id) {
        $sql = "SELECT da_diem_danh 
                FROM dang_ky_su_kien 
                WHERE su_kien_id=? AND tv_id=?";
        $result = $this->queryOne($sql, [$su_kien_id, $tv_id]);
        return $result && $result['da_diem_danh'] == 1;
    }
}