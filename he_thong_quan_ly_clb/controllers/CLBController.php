<?php

require_once __DIR__ . '/../models/CLB.php';
require_once __DIR__ . '/../models/YeuCauTaoCLB.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

class CLBController {

    public function index()
    {
        AuthMiddleware::check();

        $model = new CLB();
        $clbs = $model->getAll();

        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/layouts/sidebar.php';
        require_once __DIR__ . '/../views/clb/list.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }

    public function requestCreate()
    {
        AuthMiddleware::check();
        AuthMiddleware::role(['sinh_vien']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $model = new YeuCauTaoCLB();
            $model->create([
                'user_id' => $_SESSION['user']['user_id'],
                'ten_clb' => $_POST['ten_clb'] ?? '',
                'mo_ta'   => $_POST['mo_ta'] ?? ''
            ]);

            header("Location: /he_thong_quan_ly_clb/public/dashboard");
            exit;
        }

        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/layouts/sidebar.php';
        require_once __DIR__ . '/../views/clb/create_request.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }
}