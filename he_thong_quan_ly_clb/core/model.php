<?php
require_once __DIR__ . '/../config/database.php';

class Model
{
    protected $db;
    protected $table;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /*
    |--------------------------------------------------------------------------
    | QUERY ALL (SELECT nhiều dòng)
    |--------------------------------------------------------------------------
    */
    protected function query($sql, $params = [])
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /*
    |--------------------------------------------------------------------------
    | QUERY ONE (SELECT 1 dòng)
    |--------------------------------------------------------------------------
    */
    protected function queryOne($sql, $params = [])
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }

    /*
    |--------------------------------------------------------------------------
    | EXECUTE (INSERT, UPDATE, DELETE)
    |--------------------------------------------------------------------------
    */
    protected function execute($sql, $params = [])
    {
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /*
    |--------------------------------------------------------------------------
    | LAST INSERT ID
    |--------------------------------------------------------------------------
    */
    protected function lastInsertId()
    {
        return $this->db->lastInsertId();
    }

    /*
    |--------------------------------------------------------------------------
    | TRANSACTION
    |--------------------------------------------------------------------------
    */
    public function begin()
    {
        return $this->db->beginTransaction();
    }

    public function commit()
    {
        return $this->db->commit();
    }

    public function rollback()
    {
        return $this->db->rollBack();
    }
}