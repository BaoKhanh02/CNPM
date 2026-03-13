<?php
require_once __DIR__ . "/../core/Model.php";

class SuKien extends Model {

    protected $table = "su_kien";

    public function getAllByCLB($clb_id) {
        $sql = "SELECT * FROM su_kien WHERE clb_id = ?";
        return $this->query($sql, [$clb_id]);
    }

    public function getById($id) {
        $sql = "SELECT * FROM su_kien WHERE su_kien_id = ?";
        return $this->queryOne($sql, [$id]);
    }

    public function create($data) {
        $sql = "INSERT INTO su_kien 
        (clb_id, ten_su_kien, mo_ta, thoi_gian_bat_dau, thoi_gian_ket_thuc, nguoi_tao, gioi_han_nguoi, mo_dang_ky, cong_khai) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        return $this->execute($sql, [
            $data['clb_id'],
            $data['ten_su_kien'],
            $data['mo_ta'],
            $data['thoi_gian_bat_dau'],
            $data['thoi_gian_ket_thuc'],
            $data['nguoi_tao'],
            $data['gioi_han_nguoi'],
            0,
            0
        ]);
    }

    public function update($id, $data) {
        $sql = "UPDATE su_kien SET 
                ten_su_kien=?, 
                mo_ta=?, 
                thoi_gian_bat_dau=?, 
                thoi_gian_ket_thuc=?, 
                gioi_han_nguoi=?
                WHERE su_kien_id=?";
        return $this->execute($sql, [
            $data['ten_su_kien'],
            $data['mo_ta'],
            $data['thoi_gian_bat_dau'],
            $data['thoi_gian_ket_thuc'],
            $data['gioi_han_nguoi'],
            $id
        ]);
    }

    public function toggleDangKy($id, $status) {
        $sql = "UPDATE su_kien SET mo_dang_ky=? WHERE su_kien_id=?";
        return $this->execute($sql, [$status, $id]);
    }

    public function countDangKy($su_kien_id) {
        $sql = "SELECT COUNT(*) as total 
                FROM dang_ky_su_kien 
                WHERE su_kien_id=? AND trang_thai='da_dang_ky'";
        return $this->queryOne($sql, [$su_kien_id])['total'];
    }
// Lấy danh sách sự kiện chờ duyệt
    public function getChoDuyet() {
        $sql = "SELECT sk.*, clb.ten_clb 
                FROM su_kien sk
                JOIN clb ON sk.clb_id = clb.clb_id
                WHERE sk.trang_thai = 'cho_duyet'
                ORDER BY sk.thoi_gian_bat_dau DESC";
        return $this->query($sql);
    }

    // Cập nhật trạng thái duyệt
    public function updateTrangThai($id, $trang_thai) {
        $sql = "UPDATE su_kien SET trang_thai = ? WHERE su_kien_id = ?";
        return $this->execute($sql, [$trang_thai, $id]);
    }
}