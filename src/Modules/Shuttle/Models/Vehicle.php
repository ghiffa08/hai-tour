<?php

namespace App\Modules\Shuttle\Models;

use PDO;
use App\Core\Env;

class Vehicle {
    protected $db;

    public function __construct() {
        $host = Env::get('DB_HOST', 'localhost');
        $dbname = Env::get('DB_NAME', 'test_db');
        $username = Env::get('DB_USER', 'root');
        $password = Env::get('DB_PASS', '');

        try {
            $this->db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (\PDOException $e) {
            die("Database Connection Error: " . $e->getMessage());
        }
    }

    public function getDb() {
        return $this->db;
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM vehicles ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM vehicles WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO vehicles (plate_number, type, capacity, status, seat_layout) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['plate_number'],
            $data['type'],
            $data['capacity'],
            $data['status'] ?? 'active',
            $data['seat_layout'] ?? null
        ]);
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE vehicles SET plate_number=?, type=?, capacity=?, status=?, seat_layout=? WHERE id=?");
        return $stmt->execute([
            $data['plate_number'],
            $data['type'],
            $data['capacity'],
            $data['status'],
            $data['seat_layout'] ?? null,
            $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM vehicles WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
