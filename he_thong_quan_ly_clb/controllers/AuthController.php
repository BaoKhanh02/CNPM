<?php
require_once __DIR__ . '/../models/NguoiDung.php';

class AuthController {

    public function login()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Nếu đã login → về dashboard
        if (isset($_SESSION['user'])) {
            header("Location: /he_thong_quan_ly_clb/public/dashboard");
            exit;
        }

        // Nếu POST → xử lý login
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $model = new NguoiDung();
            $user = $model->login(
                $_POST['ten_dang_nhap'] ?? '',
                $_POST['mat_khau'] ?? ''
            );

            if ($user) {
                $_SESSION['user'] = $user;

                header("Location: /he_thong_quan_ly_clb/public/dashboard");
                exit;
            } else {
                $error = "Sai thông tin đăng nhập!";
            }
        }

        // Load layout login riêng
        require_once __DIR__ . '/../views/layouts_auth/auth_header.php';
        require_once __DIR__ . '/../views/auth/login.php';
        require_once __DIR__ . '/../views/layouts_auth/auth_footer.php';
    }

    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $model = new NguoiDung();
            $model->register($_POST);

            header("Location: /he_thong_quan_ly_clb/public/auth/login");
            exit;
        }

        require_once __DIR__ . '/../views/layouts_auth/auth_header.php';
        require_once __DIR__ . '/../views/auth/register.php';
        require_once __DIR__ . '/../views/layouts_auth/auth_footer.php';
    }

    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_destroy();

        header("Location: /he_thong_quan_ly_clb/public/auth/login");
        exit;
    }
}