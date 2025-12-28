<?php

use App\Core\Database\Migration;
use App\Core\Model;

class AddRoleIdToUsersTable extends Migration {
    public function up() {
        // Since Schema builder is limited, we use raw SQL
        $db = (new Model())->getDb();
        // Add role_id column
        try {
           $db->exec("ALTER TABLE users ADD COLUMN role_id INT DEFAULT 2 AFTER id");
           // 2 = User by default
        } catch (PDOException $e) {
            echo "Error adding column: " . $e->getMessage();
        }
        
        // Update admin user to role 1 (Admin)
        try {
            $db->exec("UPDATE users SET role_id = 1 WHERE email = 'admin@haiphp.com'");
        } catch (PDOException $e) {}
    }

    public function down() {
        $db = (new Model())->getDb();
        try {
            $db->exec("ALTER TABLE users DROP COLUMN role_id");
        } catch (PDOException $e) {}
    }
}
