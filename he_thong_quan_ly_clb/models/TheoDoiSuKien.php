<?php

require_once __DIR__ . '/../core/Model.php';

class TheoDoiSuKien extends Model
{
    private $table = "theo_doi_su_kien";

    public function follow($user_id, $su_kien_id)
    {
        $sql = "INSERT IGNORE INTO {$this->table} (user_id, su_kien_id)
                VALUES (?, ?)";
        return $this->execute($sql, [$user_id, $su_kien_id]);
    }

    public function unfollow($user_id, $su_kien_id)
    {
        $sql = "DELETE FROM {$this->table}
                WHERE user_id = ? AND su_kien_id = ?";
        return $this->execute($sql, [$user_id, $su_kien_id]);
    }

    public function isFollowing($user_id, $su_kien_id)
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE user_id = ? AND su_kien_id = ?";
        return $this->queryOne($sql, [$user_id, $su_kien_id]);
    }

    public function getByUser($user_id)
    {
        $sql = "SELECT s.*
                FROM theo_doi_su_kien t
                JOIN su_kien s ON t.su_kien_id = s.su_kien_id
                WHERE t.user_id = ?";
        return $this->query($sql, [$user_id]);
    }
}