<?php
require_once __DIR__ . "/../core/Model.php";

class DangKySuKien extends Model {

    public function daDangKy($su_kien_id, $tv_id) {
        $sql = "SELECT * FROM dang_ky_su_kien 
                WHERE su_kien_id=? AND tv_id=? AND trang_thai='da_dang_ky'";
        return $this->queryOne($sql, [$su_kien_id, $tv_id]);
    }

    public function dangKy($su_kien_id, $tv_id) {
        $sql = "INSERT INTO dang_ky_su_kien (su_kien_id, tv_id) VALUES (?, ?)";
        return $this->execute($sql, [$su_kien_id, $tv_id]);
    }

    public function huyDangKy($su_kien_id, $tv_id) {
        $sql = "UPDATE dang_ky_su_kien 
                SET trang_thai='huy' 
                WHERE su_kien_id=? AND tv_id=?";
        return $this->execute($sql, [$su_kien_id, $tv_id]);
    }
}