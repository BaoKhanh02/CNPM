<?php
require_once __DIR__ . '/../core/Model.php';

class NguoiDung extends Model
{
    protected $table = "nguoi_dung";

    /*
    |--------------------------------------------------------------------------
    | REGISTER
    |--------------------------------------------------------------------------
    */
    public function register($data)
    {
        $sql = "INSERT INTO {$this->table}
                (ten_dang_nhap, mat_khau, ho_ten, email, so_dien_thoai, vai_tro, trang_thai)
                VALUES (:ten_dang_nhap, :mat_khau, :ho_ten, :email, :so_dien_thoai, :vai_tro, 'hoat_dong')";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'ten_dang_nhap' => trim($data['ten_dang_nhap']),
            'mat_khau'      => password_hash($data['mat_khau'], PASSWORD_DEFAULT),
            'ho_ten'        => trim($data['ho_ten']),
            'email'         => trim($data['email']),
            'so_dien_thoai' => trim($data['so_dien_thoai']),
            'vai_tro'       => 'sinh_vien'
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | LOGIN
    |--------------------------------------------------------------------------
    */
    public function login($ten_dang_nhap, $mat_khau)
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table}
             WHERE ten_dang_nhap = :ten_dang_nhap
             AND trang_thai = 'hoat_dong'
             LIMIT 1"
        );

        $stmt->execute([
            'ten_dang_nhap' => $ten_dang_nhap
        ]);

        $user = $stmt->fetch();

        if ($user && password_verify($mat_khau, $user['mat_khau'])) {
            unset($user['mat_khau']);
            return $user;
        }

        return false;
    }
}