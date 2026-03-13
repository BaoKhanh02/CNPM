<?php
require_once __DIR__ . '/../models/YeuCauTaoCLB.php';
require_once __DIR__ . '/../models/CLB.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . "/../models/SuKien.php";
require_once __DIR__ . "/../core/Controller.php";

class AdminController extends Controller {

    public function duyetCLB() {
        AuthMiddleware::role(['admin']);

        $model = new YeuCauTaoCLB();
        $requests = $model->getPending();

        require_once "views/layouts/header.php";
        require_once "views/layouts/sidebar.php";
        require_once "views/admin/duyet_clb.php";
        require_once "views/layouts/footer.php";
    }

    public function approve() {
        AuthMiddleware::role(['admin']);

        $id = $_GET['id'];

        $ycModel = new YeuCauTaoCLB();
        $clbModel = new CLB();

        $yc = $ycModel->getPending();

        foreach ($yc as $r) {
            if ($r['yeu_cau_id'] == $id) {
                $clbModel->createFromRequest($r);
                $ycModel->updateStatus($id, 'da_duyet');
            }
        }

        header("Location: index.php?url=duyet_clb");
    }
    private function checkAdmin() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
            die("Bạn không có quyền!");
        }
    }

    public function duyetSuKien() {
        $model = new SuKien();
        $events = $model->getChoDuyet();

        $this->view("admin/duyet_su_kien", ["events" => $events]);
    }

    // Xử lý duyệt hoặc từ chối
    public function xuLyDuyetSuKien() {
        $this->checkAdmin();

        $id = $_GET['id'];
        $action = $_GET['action_type']; // approve / reject

        $model = new SuKien();

        if ($action == "approve") {
            $model->updateTrangThai($id, "da_duyet");
        } elseif ($action == "reject") {
            $model->updateTrangThai($id, "tu_choi");
        }

        header("Location: index.php?controller=Admin&action=duyetSuKien");
        exit();
    }
}