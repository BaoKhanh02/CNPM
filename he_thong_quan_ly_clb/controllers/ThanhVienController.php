<?php
require_once __DIR__ . '/../models/YeuCauThamGia.php';
require_once __DIR__ . '/../models/ThanhVienCLB.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

class ThanhVienController {

    // Sinh viên gửi yêu cầu
    public function requestJoin() {
        AuthMiddleware::role(['sinh_vien']);

        $clb_id = $_GET['clb_id'];
        $user_id = $_SESSION['user']['user_id'];

        $model = new YeuCauThamGia();
        $model->create($user_id, $clb_id);

        header("Location: index.php?url=clb");
    }

    // Chủ nhiệm xem yêu cầu
    public function yeuCau() {
        AuthMiddleware::role(['chu_nhiem']);

        $clb_id = $_GET['clb_id'];

        $model = new YeuCauThamGia();
        $requests = $model->getPendingByCLB($clb_id);

        require_once "views/layouts/header.php";
        require_once "views/layouts/sidebar.php";
        require_once "views/thanh_vien/yeu_cau.php";
        require_once "views/layouts/footer.php";
    }

    // Duyệt
    public function approve() {
        AuthMiddleware::role(['chu_nhiem']);

        $id = $_GET['id'];

        $ycModel = new YeuCauThamGia();
        $tvModel = new ThanhVienCLB();

        $yc = $ycModel->getById($id);

        $tvModel->addMember($yc['user_id'], $yc['clb_id']);
        $ycModel->updateStatus($id, 'da_duyet');

        header("Location: index.php?url=dashboard");
    }

    // Danh sách thành viên
    public function danhSach() {
        AuthMiddleware::role(['chu_nhiem']);

        $clb_id = $_GET['clb_id'];

        $model = new ThanhVienCLB();
        $members = $model->getMembers($clb_id);

        require_once "views/layouts/header.php";
        require_once "views/layouts/sidebar.php";
        require_once "views/thanh_vien/danh_sach.php";
        require_once "views/layouts/footer.php";
    }

    // Phân quyền nội bộ
    public function phanQuyen() {
        AuthMiddleware::role(['chu_nhiem']);

        $tv_id = $_GET['tv_id'];
        $role = $_GET['role'];

        $model = new ThanhVienCLB();
        $model->updateRole($tv_id, $role);

        header("Location: " . $_SERVER['HTTP_REFERER']);
    }
}