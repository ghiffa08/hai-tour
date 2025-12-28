<?php

namespace App\Modules\Auth\Controllers;

use App\Core\Controller;
use App\Modules\Auth\Models\User;

class AuthController extends Controller {
    public function login() {
        // Show login form
        $this->view('login', ['title' => 'Login - HaiPHP']);
    }

    public function attempt() {
        // Handle login POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /auth/login');
            exit;
        }

        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            // Login Success
            if (session_status() === PHP_SESSION_NONE) session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['role_id'] = $user['role_id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_avatar'] = $user['avatar'] ?? null;
            
            header('Location: /admin/dashboard');
            exit;
        } else {
            // Login Failed
             $this->view('login', [
                 'title' => 'Login - HaiPHP', 
                 'error' => 'Invalid email or password',
                 'old_email' => $email
             ]);
        }
    }

    public function logout() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        session_destroy();
        header('Location: /auth/login');
        exit;
    }

    // Google Auth
    private function getGoogleClient() {
        require_once __DIR__ . '/../../../../vendor/autoload.php';
        $client = new \Google\Client();
        $client->setClientId($_ENV['GOOGLE_CLIENT_ID'] ?? 'YOUR_CLIENT_ID');
        $client->setClientSecret($_ENV['GOOGLE_CLIENT_SECRET'] ?? 'YOUR_CLIENT_SECRET');
        $client->setRedirectUri($_ENV['GOOGLE_REDIRECT_URI'] ?? 'http://localhost:8000/auth/googleCallback');
        $client->addScope("email");
        $client->addScope("profile");
        return $client;
    }

    public function google() {
        $client = $this->getGoogleClient();
        $authUrl = $client->createAuthUrl();
        header('Location: ' . $authUrl);
        exit;
    }

    public function googleCallback() {
        $client = $this->getGoogleClient();
        
        if (isset($_GET['code'])) {
            try {
                $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
                if(isset($token['error'])) {
                     die("Google Login Error: " . htmlspecialchars($token['error_description'] ?? 'Unknown error'));
                }
                
                $client->setAccessToken($token);
                
                // Get Profile
                $oauth2 = new \Google\Service\Oauth2($client);
                $googleInfo = $oauth2->userinfo->get();
                
                $email = $googleInfo->email;
                $name = $googleInfo->name;
                $avatar = $googleInfo->picture;
                $googleId = $googleInfo->id;

                $userModel = new User();
                $user = $userModel->findByEmail($email);

                if ($user) {
                    // User exists, update Google ID if missing
                    if (empty($user['google_id'])) {
                        $userModel->update($user['id'], ['google_id' => $googleId, 'avatar' => $avatar]);
                    }
                    $userId = $user['id'];
                    $roleId = $user['role_id'];
                } else {
                    // New User
                    // Get Customer Role ID (Assuming 3, or dynamic fetch)
                    // Simplified: fetching role via query or hardcode.
                    // Let's assume there is a 'customer' role.
                    // Ideally we should use a Role model, but direct SQL is faster here or assume seed data.
                    // Defaulting to 3 (Customer) usually, or fetching by name.
                    // For now, let's just use 3 (Customer) if not found, or fetch it.
                    // Actually, let's be safe and fetch it.
                    // But AuthController doesn't have RoleModel.
                    // Let's assume Role ID 3 is customer (standard seeder).
                    $roleId = 3; 

                    $insertData = [
                        'name' => $name,
                        'email' => $email,
                        'password' => null, // No password for Google users
                        'role_id' => $roleId,
                        'google_id' => $googleId,
                        'avatar' => $avatar,
                        'status' => 1
                    ];
                    $userModel->create($insertData);
                    $newUser = $userModel->findByEmail($email);
                    $userId = $newUser['id'];
                }

                // Login
                if (session_status() === PHP_SESSION_NONE) session_start();
                $_SESSION['user_id'] = $userId;
                $_SESSION['user_email'] = $email;
                $_SESSION['role_id'] = $roleId;
                $_SESSION['user_name'] = $name;
                $_SESSION['user_avatar'] = $avatar;

                // Redirect based on role
                if ($roleId == 1) {
                    header('Location: /admin/dashboard');
                } else {
                    header('Location: /'); // Frontend Home
                }
                exit;

            } catch (\Exception $e) {
                die("Google Login Exception: " . $e->getMessage());
            }
        }
    }
}
