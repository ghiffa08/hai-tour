<?php

namespace App\Modules\Auth\Models;

use App\Core\Model;
use PDO;

class User extends Model {
    protected $table = 'users';

    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function allWithRoles() {
        $sql = "SELECT users.*, roles.name as role_name 
                FROM users 
                LEFT JOIN roles ON users.role_id = roles.id";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $fields = ['name', 'email', 'role_id', 'password', 'first_name', 'last_name', 'avatar', 'status', 'google_id', 'username'];
        $insertData = [];
        foreach ($fields as $field) {
            if (isset($data[$field])) {
                $insertData[$field] = $data[$field];
            }
        }
        
        // Hash password
        if (isset($insertData['password'])) {
            $insertData['password'] = password_hash($insertData['password'], PASSWORD_DEFAULT);
        }
        
        // Default status if null
        if (!isset($insertData['status'])) $insertData['status'] = 1;

        $columns = implode(', ', array_keys($insertData));
        $placeholders = ':' . implode(', :', array_keys($insertData));
        
        $sql = "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($insertData);
    }
    
    public function update($id, $data) {
        $fields = [];
        $params = ['id' => $id];

        $allowed = ['name', 'email', 'role_id', 'password', 'first_name', 'last_name', 'avatar', 'status', 'google_id', 'username'];

        foreach ($allowed as $field) {
            if (isset($data[$field])) {
                if ($field === 'password' && !empty($data[$field])) {
                    $fields[] = "$field = :$field";
                    $params[$field] = password_hash($data[$field], PASSWORD_DEFAULT);
                } elseif ($field !== 'password') {
                     $fields[] = "$field = :$field";
                     $params[$field] = $data[$field];
                }
            }
        }

        if (empty($fields)) {
            return false;
        }

        $sql = "UPDATE {$this->table} SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
