<?php
require_once "core/Model.php";

class ThongBao extends Model
{
    protected $table = "thong_bao";

    // Tạo thông báo
    public function create($data)
    {
        $sql = "INSERT INTO thong_bao(gui_cho, clb_id, tieu_de, noi_dung, nguoi_gui, gui_nhom)
                VALUES(?,?,?,?,?,?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            $data['gui_cho'],
            $data['clb_id'],
            $data['tieu_de'],
            $data['noi_dung'],
            $data['nguoi_gui'],
            $data['gui_nhom']
        ]);

        return $this->conn->lastInsertId();
    }

    // Gán thông báo cho người dùng
    public function assignToUser($thong_bao_id, $user_id)
    {
        $sql = "INSERT INTO thong_bao_nguoi_dung(thong_bao_id, user_id)
                VALUES(?,?)";

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$thong_bao_id, $user_id]);
    }

    // Lấy thông báo của user
    public function getByUser($user_id)
    {
        $sql = "SELECT tb.*, tbn.da_doc
                FROM thong_bao tb
                JOIN thong_bao_nguoi_dung tbn 
                ON tb.thong_bao_id = tbn.thong_bao_id
                WHERE tbn.user_id = ?
                ORDER BY tb.thoi_gian DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Đánh dấu đã đọc
    public function markAsRead($thong_bao_id, $user_id)
    {
        $sql = "UPDATE thong_bao_nguoi_dung
                SET da_doc = 1, thoi_gian_doc = NOW()
                WHERE thong_bao_id = ? AND user_id = ?";

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$thong_bao_id, $user_id]);
    }

    // Đếm chưa đọc
    public function countUnread($user_id)
    {
        $sql = "SELECT COUNT(*) as total
                FROM thong_bao_nguoi_dung
                WHERE user_id = ? AND da_doc = 0";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$user_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }
}