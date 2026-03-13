<?php
require_once __DIR__ . '/../core/Model.php';

class ThanhVienCLB extends Model
{
    protected $table = "thanh_vien_clb";

    /*
    |--------------------------------------------------------------------------
    | ADD MEMBER
    |--------------------------------------------------------------------------
    */
    public function addMember($user_id, $clb_id)
    {
        $sql = "INSERT INTO {$this->table}
                (user_id, clb_id, vai_tro, trang_thai)
                VALUES (?, ?, 'thanh_vien', 'da_duyet')";

        return $this->execute($sql, [$user_id, $clb_id]);
    }

    /*
    |--------------------------------------------------------------------------
    | GET MEMBERS
    |--------------------------------------------------------------------------
    */
    public function getMembers($clb_id)
    {
        $sql = "SELECT t.*, n.ho_ten
                FROM {$this->table} t
                JOIN nguoi_dung n ON t.user_id = n.user_id
                WHERE t.clb_id = ?
                AND t.trang_thai = 'da_duyet'";

        return $this->query($sql, [$clb_id]);
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE ROLE
    |--------------------------------------------------------------------------
    */
    public function updateRole($tv_id, $role)
    {
        $sql = "UPDATE {$this->table}
                SET vai_tro = ?
                WHERE tv_id = ?";

        return $this->execute($sql, [$role, $tv_id]);
    }
}