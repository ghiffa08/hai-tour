<?php

namespace App\Core;

use PDO;
use PDOException;

class Model {
    protected $db;

    public function __construct() {
        // Basic configuration - loaded from .env
        $host = Env::get('DB_HOST', 'localhost');
        $dbname = Env::get('DB_NAME', 'test_db');
        $username = Env::get('DB_USER', 'root');
        $password = Env::get('DB_PASS', '');

        try {
            $this->db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            // Echoing error for dev purposes, should be logged
            // echo "Connection failed: " . $e->getMessage();
        }
    }

    public function getDb() {
        return $this->db;
    }

    public function count() {
        $stmt = $this->db->query("SELECT COUNT(*) FROM {$this->table}");
        return $stmt->fetchColumn();
    }
}
