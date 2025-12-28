<?php

namespace App\Modules\Auth\Middleware;

use App\Core\Middleware;
use App\Modules\Admin\Models\Role;
use Closure;

class RoleMiddleware implements Middleware {
    protected $allowedRole;

    public function __construct($roleName) {
        $this->allowedRole = $roleName;
    }

    public function handle($request, callable $next) {
        if (session_status() === PHP_SESSION_NONE) session_start();

        // 1. Check if logged in (AuthMiddleware handles this usually, but good to double check or rely on chain)
        if (!isset($_SESSION['role_id'])) {
             header('Location: /auth/login');
             exit;
        }

        // 2. Get User Role Name
        // We have role_id in session. We need to compare it.
        // Option A: Query DB to check if role_id maps to $this->allowedRole
        // Option B: Store role_name in session too? (Easier)
        
        // Let's query for now to be safe.
        $roleModel = new Role();
        $role = $roleModel->find($_SESSION['role_id']);

        if (!$role || strcasecmp($role['name'], $this->allowedRole) !== 0) {
            // Forbidden
            echo "403 Forbidden - You do not have the required role: {$this->allowedRole}";
            exit;
        }

        return $next($request);
    }
}
