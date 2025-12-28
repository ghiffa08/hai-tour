<?php
require 'vendor/autoload.php';
use App\Core\Env;
use App\Modules\Admin\Models\Role;
use App\Modules\Auth\Models\User;

try {
    Env::load(__DIR__.'/.env');
    
    // Check Roles
    $roleModel = new Role();
    $roles = $roleModel->all();
    echo "Roles Count: " . count($roles) . PHP_EOL;
    foreach($roles as $r) {
        echo " - " . $r['name'] . " (ID: " . $r['id'] . ")" . PHP_EOL;
    }

    // Check Users
    $userModel = new User();
    $users = $userModel->allWithRoles();
    echo "Users Count: " . count($users) . PHP_EOL;
    foreach($users as $u) {
        echo " - " . $u['username'] . " (" . $u['email'] . ") - Role: " . ($u['role_name'] ?? 'None') . PHP_EOL;
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
