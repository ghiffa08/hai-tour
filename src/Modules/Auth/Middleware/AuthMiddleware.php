<?php

namespace App\Modules\Auth\Middleware;

use App\Core\Middleware;

class AuthMiddleware implements Middleware {
    public function handle($request, callable $next) {
        if (session_status() === PHP_SESSION_NONE) session_start();

        if (!isset($_SESSION['user_id'])) {
            header('Location: /auth/login');
            exit;
        }

        return $next($request);
    }
}
