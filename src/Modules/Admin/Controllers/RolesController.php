<?php

namespace App\Modules\Admin\Controllers;

use App\Core\Controller;
use App\Modules\Auth\Middleware\AuthMiddleware;
use App\Modules\Admin\Models\Role;

use App\Modules\Auth\Middleware\RoleMiddleware;

class RolesController extends Controller {
    public function getMiddleware() {
        return [
            AuthMiddleware::class,
            new RoleMiddleware('Admin')
        ];
    }

    public function index() {
        $this->view('roles/index', [
            'title' => 'Manage Roles'
        ]);
    }

    public function data() {
        $columns = ['id', 'name'];
        $dataTable = new \App\Core\Datatables\DataTable('roles', $columns);
        $response = $dataTable->getResponse();
        
        foreach($response['data'] as &$row) {
             $val = $row['id'];
             $row['action'] = '<div class="btn-group">';
             $row['action'] .= '<a href="/admin/roles/show/'.$val.'" class="btn btn-info btn-sm" data-toggle="tooltip" title="Show"><i class="fas fa-eye"></i></a>';
             $row['action'] .= '<a href="javascript:void(0)" onclick="editRole('.$val.')" class="btn btn-warning btn-sm" data-toggle="tooltip" title="Edit"><i class="fas fa-edit"></i></a>';
             $row['action'] .= '<a href="javascript:void(0)" onclick="deleteRole('.$val.')" class="btn btn-danger btn-sm" onclick="return confirm(\'Delete?\')" data-toggle="tooltip" title="Delete"><i class="fas fa-trash"></i></a>';
             $row['action'] .= '</div>';
        }

        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    public function create() {
        // Not used
    }

    public function store() {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            if (!empty($name)) {
                try {
                    (new Role())->create(['name' => $name]);
                     echo json_encode(['status' => 'success', 'message' => 'Role created successfully']);
                } catch (\Exception $e) {
                     echo json_encode(['status' => 'error', 'message' => 'Failed to create role']);
                }
            } else {
                 echo json_encode(['status' => 'error', 'message' => 'Name is required']);
            }
        }
        exit;
    }
    
    public function show($id) {
        $role = (new Role())->find($id);
        $this->view('roles/show', ['title' => 'Role Details', 'role' => $role]);
    }
    
    // AJAX Endpoint
    public function find($id) {
        header('Content-Type: application/json');
        $role = (new Role())->find($id);
        echo json_encode($role);
        exit;
    }
    
    public function update($id) {
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            if (!empty($name)) {
                try {
                    (new Role())->update($id, ['name' => $name]);
                    echo json_encode(['status' => 'success', 'message' => 'Role updated successfully']);
                } catch(\Exception $e) {
                    echo json_encode(['status' => 'error', 'message' => 'Failed to update role']);
                }
            } else {
                 echo json_encode(['status' => 'error', 'message' => 'Name is required']);
            }
        }
        exit;
    }
    
    public function delete($id) {
        header('Content-Type: application/json');
        try {
            (new Role())->delete($id);
            echo json_encode(['status' => 'success', 'message' => 'Role deleted successfully']);
        } catch(\Exception $e) {
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete role']);
        }
        exit;
    }
}
