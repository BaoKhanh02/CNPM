<?php
require_once __DIR__ . '/../core/Model.php';

class YeuCauTaoCLB extends Model
{
    protected $table = "yeu_cau_tao_clb";

    /*
    |--------------------------------------------------------------------------
    | TẠO YÊU CẦU
    |--------------------------------------------------------------------------
    */
    public function create($data)
    {
        $sql = "INSERT INTO {$this->table}
                (user_id, ten_clb, mo_ta)
                VALUES (?, ?, ?)";

        return $this->execute($sql, [
            $data['user_id'],
            $data['ten_clb'],
            $data['mo_ta']
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | LẤY DANH SÁCH CHỜ DUYỆT
    |--------------------------------------------------------------------------
    */
    public function getPending()
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE trang_thai = 'cho_duyet'";

        return $this->query($sql);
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
                WHERE yeu_cau_id = ?";

        return $this->execute($sql, [$status, $id]);
    }
}