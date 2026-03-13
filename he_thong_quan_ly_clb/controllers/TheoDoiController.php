<?php

require_once __DIR__ . '/../models/TheoDoiSuKien.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

class TheoDoiController extends Controller
{
    private $model;

    public function __construct()
    {
        $this->model = new TheoDoiSuKien();
    }

    public function follow()
    {
        AuthMiddleware::check();

        $user_id = $_SESSION['user']['user_id'];
        $su_kien_id = $_GET['id'];

        $this->model->follow($user_id, $su_kien_id);

        header("Location: /he_thong_quan_ly_clb/public/su-kien/detail?id=$su_kien_id");
        exit;
    }

    public function unfollow()
    {
        AuthMiddleware::check();

        $user_id = $_SESSION['user']['user_id'];
        $su_kien_id = $_GET['id'];

        $this->model->unfollow($user_id, $su_kien_id);

        header("Location: /he_thong_quan_ly_clb/public/su-kien/detail?id=$su_kien_id");
        exit;
    }

    public function myFollowed()
    {
        AuthMiddleware::check();

        $user_id = $_SESSION['user']['user_id'];
        $events = $this->model->getByUser($user_id);

        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/layouts/sidebar.php';
        require_once __DIR__ . '/../views/theo_doi/list.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }
}