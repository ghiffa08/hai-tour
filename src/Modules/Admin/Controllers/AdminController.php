<?php

namespace App\Modules\Admin\Controllers;

use App\Core\Controller;

class AdminController extends Controller {
    public function index() {
        header('Location: /admin/dashboard');
        exit;
    }
}
