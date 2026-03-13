<?php
require_once __DIR__ . '/../core/Model.php';

class CLB extends Model
{
    protected $table = "clb";

    /*
    |--------------------------------------------------------------------------
    | GET ALL ACTIVE CLUBS
    |--------------------------------------------------------------------------
    */
    public function getAll()
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table}
             WHERE trang_thai = 'dang_hoat_dong'"
        );

        $stmt->execute();
        return $stmt->fetchAll();
    }

    /*
    |--------------------------------------------------------------------------
    | GET BY ID
    |--------------------------------------------------------------------------
    */
    public function getById($id)
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table}
             WHERE clb_id = :id
             LIMIT 1"
        );

        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */
    public function createFromRequest($data)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO {$this->table}
            (ten_clb, mo_ta, chu_nhiem_id, trang_thai)
            VALUES (:ten_clb, :mo_ta, :chu_nhiem_id, 'dang_hoat_dong')"
        );

        return $stmt->execute([
            'ten_clb'     => trim($data['ten_clb']),
            'mo_ta'       => trim($data['mo_ta']),
            'chu_nhiem_id'=> $data['user_id']
        ]);
    }
}