<?php

class Middleware
{
    public static function auth()
    {
        if (!isset($_SESSION['user'])) {
            header("Location: /auth/login");
            exit();
        }
    }

    public static function admin()
    {
        if ($_SESSION['user']['role'] !== 'admin') {
            echo "403 - Forbidden";
            exit();
        }
    }
}