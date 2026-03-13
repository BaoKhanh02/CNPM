<?php
require_once __DIR__ . "/../models/SuKien.php";
require_once __DIR__ . "/../models/DangKySuKien.php";
require_once __DIR__ . "/../models/DiemDanh.php";

class SuKienController extends Controller {

    public function index() {
        $model = new SuKien();
        $clb_id = $_GET['clb_id'] ?? null;
        $data = $model->getAllByCLB($clb_id);
        $this->view("su_kien/list", ["events" => $data]);
    }

    public function create() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $model = new SuKien();
            $model->create($_POST);
            header("Location: index.php?controller=SuKien&action=index&clb_id=".$_POST['clb_id']);
        }
        $this->view("su_kien/create");
    }

    public function edit() {
        $model = new SuKien();
        $event = $model->getById($_GET['id']);

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $model->update($_GET['id'], $_POST);
            header("Location: index.php?controller=SuKien&action=index&clb_id=".$event['clb_id']);
        }

        $this->view("su_kien/edit", ["event" => $event]);
    }

    public function toggleDangKy() {
        $model = new SuKien();
        $model->toggleDangKy($_GET['id'], $_GET['status']);
        header("Location: ".$_SERVER['HTTP_REFERER']);
    }

    public function dangKy() {
        $su_kien_id = $_GET['id'];
        $tv_id = $_SESSION['user_id'];

        $suKienModel = new SuKien();
        $dangKyModel = new DangKySuKien();

        $event = $suKienModel->getById($su_kien_id);

        if (!$event['mo_dang_ky']) {
            die("Chưa mở đăng ký");
        }

        if ($dangKyModel->daDangKy($su_kien_id, $tv_id)) {
            die("Bạn đã đăng ký rồi");
        }

        $soLuong = $suKienModel->countDangKy($su_kien_id);

        if ($event['gioi_han_nguoi'] > 0 && $soLuong >= $event['gioi_han_nguoi']) {
            die("Đã đủ số lượng");
        }

        $dangKyModel->dangKy($su_kien_id, $tv_id);
        header("Location: ".$_SERVER['HTTP_REFERER']);
    }
    public function diemDanh() {

        $su_kien_id = $_GET['id'];

        $model = new DiemDanh();
        $suKienModel = new SuKien();

        $event = $suKienModel->getById($su_kien_id);

        if ($event['trang_thai'] != 'da_duyet') {
            die("Sự kiện chưa được duyệt!");
        }

        $list = $model->getDanhSachDangKy($su_kien_id);

        $this->view("su_kien/diem_danh", [
            "list" => $list,
            "su_kien_id" => $su_kien_id
        ]);
    }

    public function xuLyDiemDanh() {

        $su_kien_id = $_POST['su_kien_id'];
        $tv_id = $_POST['tv_id'];

        $model = new DiemDanh();

        if ($model->daDiemDanh($su_kien_id, $tv_id)) {
            die("Đã điểm danh rồi!");
        }

        $model->diemDanh($su_kien_id, $tv_id);

        header("Location: index.php?controller=SuKien&action=diemDanh&id=".$su_kien_id);
        exit();
    }
}