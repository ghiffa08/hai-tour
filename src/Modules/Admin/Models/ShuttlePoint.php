<?php

namespace App\Modules\Admin\Models;

use App\Core\Model;
use PDO;

class ShuttlePoint extends Model {
    protected $table = 'shuttle_points';

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY name ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (name, province_code, city_code, district_code, full_address, latitude, longitude) VALUES (?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['name'],
            $data['province_code'],
            $data['city_code'],
            $data['district_code'],
            $data['full_address'],
            $data['latitude'] ?? null,
            $data['longitude'] ?? null
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
