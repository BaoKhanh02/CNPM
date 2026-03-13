<?php

class AuthMiddleware {

    public static function check() {
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?url=login");
            exit;
        }
    }

    public static function role($roles = []) {
        self::check();

        if (!in_array($_SESSION['user']['vai_tro'], $roles)) {
            echo "Bạn không có quyền truy cập!";
            exit;
        }
    }
}