<?php

namespace App\Modules\Admin\Controllers;

use App\Core\Controller;
use App\Modules\Auth\Middleware\AuthMiddleware;
use App\Modules\Auth\Models\User;

class ProfileController extends Controller {
    public function getMiddleware() {
        return [AuthMiddleware::class];
    }

    public function index() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $userId = $_SESSION['user_id'];
        
        $user = (new User())->find($userId);
        
        $this->view('profile/index', [
            'title' => 'My Profile',
            'user' => $user
        ]);
    }

    public function updateInfo() {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        $userId = $_SESSION['user_id'];
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $email = $_POST['email'] ?? '';
            
            if (empty($username) || empty($email)) {
                echo json_encode(['status' => 'error', 'message' => 'Username and Email are required']);
                exit;
            }

            try {
                (new User())->update($userId, [
                    'username' => $username,
                    'email' => $email
                ]);
                
                $_SESSION['user_email'] = $email; // Update session
                echo json_encode(['status' => 'success', 'message' => 'Profile updated successfully']);
            } catch (\Exception $e) {
                echo json_encode(['status' => 'error', 'message' => 'Failed to update profile']);
            }
        }
        exit;
    }

    public function updatePassword() {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();
        $userId = $_SESSION['user_id'];
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $currentPassword = $_POST['current_password'] ?? '';
            $password = $_POST['password'] ?? '';
            $passwordConfirmation = $_POST['password_confirmation'] ?? '';
            
            if (empty($currentPassword) || empty($password) || empty($passwordConfirmation)) {
                echo json_encode(['status' => 'error', 'message' => 'All password fields are required']);
                exit;
            }
            
            if ($password !== $passwordConfirmation) {
                echo json_encode(['status' => 'error', 'message' => 'New password and confirmation do not match']);
                exit;
            }

            $userModel = new User();
            $user = $userModel->find($userId);
            
            if (!password_verify($currentPassword, $user['password'])) {
                echo json_encode(['status' => 'error', 'message' => 'Current password is incorrect']);
                exit;
            }

            try {
                $userModel->update($userId, ['password' => $password]);
                echo json_encode(['status' => 'success', 'message' => 'Password updated successfully']);
            } catch (\Exception $e) {
                echo json_encode(['status' => 'error', 'message' => 'Failed to update password']);
            }
        }
        exit;
    }
}
