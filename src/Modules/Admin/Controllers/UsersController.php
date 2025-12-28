<?php

namespace App\Modules\Admin\Controllers;

use App\Core\Controller;
use App\Modules\Auth\Middleware\AuthMiddleware;
use App\Modules\Auth\Models\User;
use App\Modules\Admin\Models\Role;

use App\Modules\Auth\Middleware\RoleMiddleware;

class UsersController extends Controller {
    public function getMiddleware() {
        return [
            AuthMiddleware::class,
            new RoleMiddleware('Admin')
        ];
    }

    public function index() {
        $roles = (new Role())->all();
        $this->view('users/index', [
            'title' => 'Manage Users',
            'roles' => $roles
        ]);
    }

    public function data() {
        // Columns mapping for ordering/searching
        // 0: id, 1: username, 2: email, 3: role_id
        $columns = ['id', 'username', 'email', 'role_id'];
        
        $dataTable = new \App\Core\Datatables\DataTable('users', $columns);
        $response = $dataTable->getResponse();
        
        // Enhance response if needed (e.g., render role name instead of ID)
        // For simple usage, we might just join in SQL or post-process here.
        // Let's post-process to get Role Name.
        $roleModel = new Role();
        $roles = $roleModel->all();
        $roleMap = array_column($roles, 'name', 'id');
        
        foreach($response['data'] as &$row) {
            $row['role_name'] = $roleMap[$row['role_id']] ?? 'Unknown';
            // Add action buttons as a virtual column
            $val = $row['id'];
            $currentUser = $_SESSION['user_id'] ?? 0;
            $row['action'] = '<div class="btn-group">';
            $row['action'] .= '<a href="/admin/users/show/'.$val.'" class="btn btn-info btn-sm" data-toggle="tooltip" title="Show"><i class="fas fa-eye"></i></a>';
            // Update Edit to use onclick for Modal
            $row['action'] .= '<a href="javascript:void(0)" onclick="editUser('.$val.')" class="btn btn-warning btn-sm" data-toggle="tooltip" title="Edit"><i class="fas fa-edit"></i></a>';
            if ($val != $currentUser) {
                // Update Delete to use onclick for AJAX
                $row['action'] .= '<a href="javascript:void(0)" onclick="deleteUser('.$val.')" class="btn btn-danger btn-sm" data-toggle="tooltip" title="Delete"><i class="fas fa-trash"></i></a>';
            }
            $row['action'] .= '</div>';
        }
        
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    public function create() {
        // Not used anymore via page, but can serve as fallback or error
    }

    public function store() {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = $_POST;
                // Handle File Upload
                if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
                     $uploadDir = __DIR__ . '/../../../../public/uploads/avatars/';
                     if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
                     
                     $fileName = time() . '_' . basename($_FILES['avatar']['name']);
                     move_uploaded_file($_FILES['avatar']['tmp_name'], $uploadDir . $fileName);
                     $data['avatar'] = '/uploads/avatars/' . $fileName;
                }
                
                (new User())->create($data);
                echo json_encode(['status' => 'success', 'message' => 'User created successfully']);
            } catch (\Exception $e) {
                echo json_encode(['status' => 'error', 'message' => 'Failed to create user']);
            }
        }
        exit;
    }
    
    // ... show ...
    
    // ... find ...

    public function update($id) {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
             try {
                $data = $_POST;
                // Handle File Upload
                if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
                     $uploadDir = __DIR__ . '/../../../../public/uploads/avatars/';
                     if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
                     
                     $fileName = time() . '_' . basename($_FILES['avatar']['name']);
                     move_uploaded_file($_FILES['avatar']['tmp_name'], $uploadDir . $fileName);
                     $data['avatar'] = '/uploads/avatars/' . $fileName;
                }
                
                (new User())->update($id, $data);
                echo json_encode(['status' => 'success', 'message' => 'User updated successfully']);
            } catch (\Exception $e) {
                 echo json_encode(['status' => 'error', 'message' => 'Failed to update user']);
            }
        }
        exit;
    }
    
    public function delete($id) {
        header('Content-Type: application/json');
        try {
            (new User())->delete($id);
            echo json_encode(['status' => 'success', 'message' => 'User deleted successfully']);
        } catch (\Exception $e) {
             echo json_encode(['status' => 'error', 'message' => 'Failed to delete user']);
        }
        exit;
    }
}
