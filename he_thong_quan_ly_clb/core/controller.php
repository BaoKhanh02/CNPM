<?php

class Controller
{
    protected function view($view, $data = [])
    {
        extract($data);

        require_once "../views/layouts/header.php";
        require_once "../views/$view.php";
        require_once "../views/layouts/footer.php";
    }

    protected function redirect($url)
    {
        header("Location: $url");
        exit();
    }
}