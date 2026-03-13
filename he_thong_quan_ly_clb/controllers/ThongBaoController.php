<?php
require_once "models/ThongBao.php";
require_once "models/ThanhVienCLB.php";

class ThongBaoController extends Controller
{
    private $model;

    public function __construct()
    {
        $this->model = new ThongBao();
    }

    // Danh sách thông báo của user
    public function list()
    {
        $user_id = $_SESSION['user']['user_id'];
        $data['list'] = $this->model->getByUser($user_id);

        $this->view("thong_bao/list", $data);
    }

    // Gửi thông báo
    public function store()
    {
        $nguoi_gui = $_SESSION['user']['user_id'];

        $thong_bao_id = $this->model->create([
            'gui_cho' => $_POST['gui_cho'] ?? null,
            'clb_id' => $_POST['clb_id'] ?? null,
            'tieu_de' => $_POST['tieu_de'],
            'noi_dung' => $_POST['noi_dung'],
            'nguoi_gui' => $nguoi_gui,
            'gui_nhom' => $_POST['gui_nhom'] ?? null
        ]);

        // Nếu gửi 1 người cụ thể
        if (!empty($_POST['gui_cho'])) {
            $this->model->assignToUser($thong_bao_id, $_POST['gui_cho']);
        }

        // Nếu gửi toàn CLB
        if (!empty($_POST['clb_id'])) {
            require_once "models/ThanhVienCLB.php";
            $tvModel = new ThanhVienCLB();
            $members = $tvModel->getMembers($_POST['clb_id']);

            foreach ($members as $m) {
                $this->model->assignToUser($thong_bao_id, $m['user_id']);
            }
        }

        header("Location: /thong-bao/list");
    }

    // Đánh dấu đã đọc
    public function read($id)
    {
        $user_id = $_SESSION['user']['user_id'];
        $this->model->markAsRead($id, $user_id);

        header("Location: /thong-bao/list");
    }
}