<?php

use App\Core\Database\Migration;

class UpdateSchema extends Migration {
    public function up() {
        // Update Users Table
        $this->db->exec("ALTER TABLE users ADD COLUMN first_name VARCHAR(255) NULL AFTER id");
        $this->db->exec("ALTER TABLE users ADD COLUMN last_name VARCHAR(255) NULL AFTER first_name");
        $this->db->exec("ALTER TABLE users ADD COLUMN avatar VARCHAR(255) NULL AFTER email");
        $this->db->exec("ALTER TABLE users ADD COLUMN status TINYINT(1) DEFAULT 1 AFTER role_id");
        $this->db->exec("ALTER TABLE users ADD COLUMN last_login DATETIME NULL");
        $this->db->exec("ALTER TABLE users ADD COLUMN last_login_ip VARCHAR(45) NULL");

        // Update Roles Table
        $this->db->exec("ALTER TABLE roles ADD COLUMN guard_name VARCHAR(255) DEFAULT 'web' AFTER name");
        $this->db->exec("ALTER TABLE roles ADD COLUMN description TEXT NULL AFTER guard_name");

        // Create Settings Table
        $sql = "CREATE TABLE IF NOT EXISTS settings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL UNIQUE,
            val TEXT,
            type VARCHAR(50) DEFAULT 'text',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
        $this->db->exec($sql);
        
        // Seed default settings
        $this->db->exec("INSERT INTO settings (name, val, type) VALUES ('site_title', 'HaiPHP Admin', 'text') ON DUPLICATE KEY UPDATE val=val");
        $this->db->exec("INSERT INTO settings (name, val, type) VALUES ('site_logo', '/assets/img/logo.png', 'image') ON DUPLICATE KEY UPDATE val=val");
    }

    public function down() {
        $this->db->exec("DROP TABLE IF EXISTS settings");
        $this->db->exec("ALTER TABLE users DROP COLUMN first_name, DROP COLUMN last_name, DROP COLUMN avatar, DROP COLUMN status, DROP COLUMN last_login, DROP COLUMN last_login_ip");
        $this->db->exec("ALTER TABLE roles DROP COLUMN guard_name, DROP COLUMN description");
    }
}
