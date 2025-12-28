<?php

namespace App\Modules\Home\Controllers;

use App\Core\Controller;
use App\Modules\Home\Middleware\LogMiddleware;

class HomeController extends Controller {
    public function getMiddleware() {
        return [
            LogMiddleware::class
        ];
    }

    public function index() {
        $data = [
            'title' => 'Welcome to HaiPHP',
            'message' => 'Hai! This is HaiPHP, your Modular MVC Framework.'
        ];
        
        $this->view('index', $data);
    }

    public function test($param = '') {
        echo "Test Method! Param: " . htmlspecialchars($param);
    }
}
