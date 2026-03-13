<?php

class Database {

    private static $instance = null;
    private $pdo;

    private function __construct()
    {
        require __DIR__ . '/../config/database.php';

        try {
            $this->pdo = new PDO(
                "mysql:host={$db_host};dbname={$db_name};charset=utf8",
                $db_user,
                $db_pass
            );

            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            die("Database Error: " . $e->getMessage());
        }
    }

    public static function getInstance()
    {
        if (!self::$instance) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function pdo()
    {
        return $this->pdo;
    }

    /* ===============================
       TRANSACTION SUPPORT
    =============================== */

    public function beginTransaction()
    {
        return $this->pdo->beginTransaction();
    }

    public function commit()
    {
        return $this->pdo->commit();
    }

    public function rollBack()
    {
        return $this->pdo->rollBack();
    }
}