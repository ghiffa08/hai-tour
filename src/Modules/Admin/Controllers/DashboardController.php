<?php

namespace App\Modules\Admin\Controllers;

use App\Core\Controller;
use App\Modules\Auth\Middleware\AuthMiddleware;

class DashboardController extends Controller {
    public function getMiddleware() {
        return [
            AuthMiddleware::class
        ];
    }

    public function index() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        $totalUsers = (new \App\Modules\Auth\Models\User())->count();
        $totalRoles = (new \App\Modules\Admin\Models\Role())->count();

        $data = [
            'title' => 'Dashboard - HaiPHP',
            'user_email' => $_SESSION['user_email'] ?? 'User',
            'total_users' => $totalUsers,
            'total_roles' => $totalRoles
        ];
        
        $this->view('dashboard', $data);
    }
}
