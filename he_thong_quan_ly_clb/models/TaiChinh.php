<?php
require_once "core/Model.php";

class TaiChinh extends Model
{
    protected $table = "tai_chinh";

    /*
    |--------------------------------------------------------------------------
    | LẤY DANH SÁCH THEO CLB
    |--------------------------------------------------------------------------
    */
    public function getByCLB($clb_id)
    {
        $sql = "SELECT tc.*, nd.ho_ten 
                FROM tai_chinh tc
                JOIN nguoi_dung nd ON tc.nguoi_tao = nd.user_id
                WHERE tc.clb_id = ?
                ORDER BY tc.thoi_gian DESC";

        return $this->query($sql, [$clb_id]);
    }

    /*
    |--------------------------------------------------------------------------
    | TẠO GIAO DỊCH
    |--------------------------------------------------------------------------
    */
    public function create($data)
    {
        $sql = "INSERT INTO tai_chinh
                (clb_id, so_tien, loai, mo_ta, nguoi_tao, tep_hoa_don)
                VALUES (?, ?, ?, ?, ?, ?)";

        return $this->execute($sql, [
            $data['clb_id'],
            $data['so_tien'],
            $data['loai'],
            $data['mo_ta'],
            $data['nguoi_tao'],
            $data['tep_hoa_don']
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TỔNG THU
    |--------------------------------------------------------------------------
    */
    public function tongThu($clb_id)
    {
        $sql = "SELECT SUM(so_tien) as tong 
                FROM tai_chinh 
                WHERE clb_id = ? AND loai = 'thu'";

        $result = $this->queryOne($sql, [$clb_id]);
        return $result['tong'] ?? 0;
    }

    /*
    |--------------------------------------------------------------------------
    | TỔNG CHI
    |--------------------------------------------------------------------------
    */
    public function tongChi($clb_id)
    {
        $sql = "SELECT SUM(so_tien) as tong 
                FROM tai_chinh 
                WHERE clb_id = ? AND loai = 'chi'";

        $result = $this->queryOne($sql, [$clb_id]);
        return $result['tong'] ?? 0;
    }
}