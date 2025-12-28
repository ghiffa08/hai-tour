<?php

namespace App\Modules\Admin\Controllers;

use App\Core\Controller;
use App\Modules\Auth\Middleware\AuthMiddleware;
use App\Modules\Admin\Models\Setting;

class SettingsController extends Controller {
    public function getMiddleware() {
        return [AuthMiddleware::class];
    }

    public function index() {
        $settings = (new Setting())->getAll();
        // Convert to key-value array for easier view access
        $config = [];
        foreach ($settings as $s) {
            $config[$s['name']] = $s['val'];
        }
        
        $this->view('settings/index', [
            'title' => 'General Settings',
            'settings' => $config
        ]);
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $settingModel = new Setting();
            foreach ($_POST as $key => $val) {
                // simple loop to save all inputs as settings
                $settingModel->updateSetting($key, $val);
            }
            
            // Should return JSON if AJAX
            header('Content-Type: application/json');
            echo json_encode(['status' => 'success', 'message' => 'Settings updated successfully']);
            exit;
        }
    }
}
