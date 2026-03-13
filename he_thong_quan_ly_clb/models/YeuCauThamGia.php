<?php
require_once __DIR__ . '/../core/Model.php';

class YeuCauThamGia extends Model
{
    protected $table = "yeu_cau_tham_gia";

    /*
    |--------------------------------------------------------------------------
    | TẠO YÊU CẦU THAM GIA
    |--------------------------------------------------------------------------
    */
    public function create($user_id, $clb_id)
    {
        $sql = "INSERT INTO {$this->table} (user_id, clb_id)
                VALUES (?, ?)";

        return $this->execute($sql, [$user_id, $clb_id]);
    }

    /*
    |--------------------------------------------------------------------------
    | LẤY DANH SÁCH CHỜ DUYỆT THEO CLB
    |--------------------------------------------------------------------------
    */
    public function getPendingByCLB($clb_id): array
    {
        $sql = "SELECT y.*, n.ho_ten
                FROM {$this->table} y
                JOIN nguoi_dung n ON y.user_id = n.user_id
                WHERE y.clb_id = ?
                AND y.trang_thai = 'cho_duyet'";

        return $this->query($sql, [$clb_id]);
    }

    /*
    |--------------------------------------------------------------------------
    | CẬP NHẬT TRẠNG THÁI
    |--------------------------------------------------------------------------
    */
    public function updateStatus($id, $status)
    {
        $sql = "UPDATE {$this->table}
                SET trang_thai = ?
                WHERE yc_id = ?";

        return $this->execute($sql, [$status, $id]);
    }

    /*
    |--------------------------------------------------------------------------
    | LẤY THEO ID
    |--------------------------------------------------------------------------
    */
    public function getById($id)
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE yc_id = ?";

        return $this->queryOne($sql, [$id]);
    }
}