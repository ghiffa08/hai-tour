<?php

namespace App\Modules\Admin\Models;

use App\Core\Model;

class Setting extends Model {
    protected $table = 'settings';

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM {$this->table}");
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    public function updateSetting($name, $val) {
        // Upsert logic
        $sql = "INSERT INTO {$this->table} (name, val) VALUES (:name, :val) ON DUPLICATE KEY UPDATE val = :val";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['name' => $name, 'val' => $val]);
    }
    
    public static function get($key, $default = null) {
        $model = new self();
        $stmt = $model->getDb()->prepare("SELECT val FROM settings WHERE name = :name");
        $stmt->execute(['name' => $key]);
        $res = $stmt->fetchColumn();
        return $res !== false ? $res : $default;
    }
}
