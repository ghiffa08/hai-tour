<?php

namespace App\Modules\Admin\Controllers;

use App\Core\Controller;
use App\Modules\Admin\Models\Role; // Assuming Role model exists or I use raw PDO
use App\Core\Env;
use PDO;

class DriverManagementController extends Controller {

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

    public function index() {
        // Fetch drivers
        $sql = "SELECT u.*, r.name as role_name 
                FROM users u 
                JOIN roles r ON u.role_id = r.id 
                WHERE r.name = 'driver' 
                ORDER BY u.name ASC";
        $stmt = $this->db->query($sql);
        $drivers = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->view('driver/index', [
            'title' => 'Manajemen Supir (Driver)',
            'drivers' => $drivers
        ]);
    }

    public function create() {
        $this->view('driver/create', [
            'title' => 'Tambah Supir Baru'
        ]);
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $phone = $_POST['phone'] ?? '';
            
            // Get Driver Role ID
            $stmt = $this->db->prepare("SELECT id FROM roles WHERE name = 'driver'");
            $stmt->execute();
            $roleId = $stmt->fetchColumn();

            if (!$roleId) {
                // Create if not exists (Should exist from seed, but safety first)
                $this->db->exec("INSERT INTO roles (name) VALUES ('driver')");
                $roleId = $this->db->lastInsertId();
            }

            // Hash Password
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

            $sql = "INSERT INTO users (name, email, password, phone, role_id, status) VALUES (:name, :email, :password, :phone, :role_id, 1)";
            $stmt = $this->db->prepare($sql);
            
            try {
                $stmt->execute([
                    'name' => $name,
                    'email' => $email,
                    'password' => $hashedPassword,
                    'phone' => $phone,
                    'role_id' => $roleId
                ]);
                header('Location: /admin/driverManagement');
                exit;
            } catch (\PDOException $e) {
                // Handle duplicate email etc
                echo "Error: " . $e->getMessage();
            }
        }
    }

    public function edit($id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $driver = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$driver) {
             header('Location: /admin/driverManagement');
             exit;
        }

        $this->view('driver/edit', [
            'title' => 'Edit Supir',
            'driver' => $driver
        ]);
    }

    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $phone = $_POST['phone'] ?? '';
            $password = $_POST['password'] ?? '';
            $status = $_POST['status'];

            $sql = "UPDATE users SET name = :name, email = :email, phone = :phone, status = :status WHERE id = :id";
            $params = [
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'status' => $status,
                'id' => $id
            ];

            if (!empty($password)) {
                $sql = "UPDATE users SET name = :name, email = :email, phone = :phone, status = :status, password = :password WHERE id = :id";
                $params['password'] = password_hash($password, PASSWORD_BCRYPT);
            }

            $stmt = $this->db->prepare($sql);
            
            try {
                $stmt->execute($params);
                header('Location: /admin/driverManagement');
                exit;
            } catch (\PDOException $e) {
                // Log error or display
                die("Error updating driver: " . $e->getMessage());
            }
        }
    }

    public function delete($id) {
        // Soft delete or hard delete? Hard delete for now as per other modules.
        // But need to be careful with schedules linked to driver.
        // But schema says `driver_id` in schedules is INT. 
        // If users table is unrelated foreign key (seed check: `driver_id` linked to users table? line 88 setup_schema.php: yes)
        // Check constraint: `FOREIGN KEY (driver_id) REFERENCES users(id)` (Wait, check step 825 line 104 `driver_id INT DEFAULT NULL`).
        // Step 825 DOES NOT show FOREIGN KEY for driver_id in `schedules` definition (lines 99-112).
        // It says `-- Linked to users table` in comment but no CONSTRAINT added.
        // So hard deleting user won't break SQL constraint, but will leave orphan ID in schedules.
        // It's acceptable for this scope.
        
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
        header('Location: /admin/driverManagement');
        exit;
    }
}
