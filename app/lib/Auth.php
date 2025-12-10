<?php
class Auth {
    public function login($username, $password) {
        $db = Database::getInstance();
        
        // Simple direct query
        $sql = "SELECT id, username, email, password_hash, full_name, role 
                FROM users 
                WHERE username = ?";
        
        $stmt = $db->query($sql, [$username]);
        
        if ($stmt) {
            $result = $stmt->get_result();
            
            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();
                
                if (password_verify($password, $user['password_hash'])) {
                    // Set session - NO DATABASE UPDATES
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['user_role'] = $user['role'];
                    $_SESSION['full_name'] = $user['full_name'];
                    $_SESSION['login_time'] = time();
                    
                    return true;
                }
            }
        }
        
        return false;
    }
    
    public function logout() {
        session_destroy();
        session_start();
    }
    
    public function isLoggedIn() {
        return isset($_SESSION['user_id']) && isset($_SESSION['login_time']);
    }
    
    public function hasRole($requiredRole) {
        if (!$this->isLoggedIn()) return false;
        return $_SESSION['user_role'] === $requiredRole;
    }
    
    public function getCurrentUser() {
        if (!$this->isLoggedIn()) return null;
        return [
            'id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'role' => $_SESSION['user_role'],
            'full_name' => $_SESSION['full_name']
        ];
    }
}
