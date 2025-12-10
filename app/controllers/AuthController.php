<?php
class AuthController {
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = Helper::sanitize($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            
            // Validate CSRF token
            if (!Helper::validateCSRFToken($_POST['csrf_token'] ?? '')) {
                $error = 'Invalid security token. Please try again.';
                include '../app/views/auth/login.php';
                return;
            }
            
            $auth = new Auth();
            
            if ($auth->login($username, $password)) {
                Helper::redirect('/dashboard');
            } else {
                $error = 'Invalid username or password.';
                include '../app/views/auth/login.php';
            }
        } else {
            include '../app/views/auth/login.php';
        }
    }
    
    public function logout() {
        $auth = new Auth();
        $auth->logout();
        Helper::redirect('/login');
    }
}
