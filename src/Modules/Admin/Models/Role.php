<?php

namespace App\Modules\Admin\Models;

use App\Core\Model;
use PDO;

class Role extends Model {
    protected $table = 'roles';

    public function all() {
        $stmt = $this->db->query("SELECT * FROM {$this->table}");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $name = $data['name'];
        $guard_name = $data['guard_name'] ?? 'web';
        $description = $data['description'] ?? null;
        
        $sql = "INSERT INTO roles (name, guard_name, description) VALUES (:name, :guard_name, :description)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['name' => $name, 'guard_name' => $guard_name, 'description' => $description]);
    }
    
    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function update($id, $data) {
        $fields = [];
        $params = ['id' => $id];
        
        if (isset($data['name'])) {
            $fields[] = "name = :name";
            $params['name'] = $data['name'];
        }
        if (isset($data['guard_name'])) {
            $fields[] = "guard_name = :guard_name";
            $params['guard_name'] = $data['guard_name'];
        }
        if (isset($data['description'])) {
            $fields[] = "description = :description";
            $params['description'] = $data['description'];
        }
        
        if (empty($fields)) return false;
        
        $sql = "UPDATE roles SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }
    
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
