<?php
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

class DashboardController {

    public function index() {

        AuthMiddleware::check();

        $user = $_SESSION['user'];

        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/layouts/sidebar.php';
        require_once __DIR__ . '/../views/dashboard/index.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }
}