<?php
// Emergency login bypass
session_start();

// Hardcoded credentials check
$valid_users = [
    'admin' => ['id' => 1, 'role' => 'admin', 'name' => 'Admin User'],
    'manager' => ['id' => 2, 'role' => 'sales_manager', 'name' => 'Manager User'],
    'lead1' => ['id' => 3, 'role' => 'sales_lead', 'name' => 'Lead User'],
    'rep1' => ['id' => 4, 'role' => 'sales_rep', 'name' => 'Rep User']
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Accept any non-empty password for these users
    if (isset($valid_users[$username]) && !empty($password)) {
        $user = $valid_users[$username];
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $username;
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['full_name'] = $user['name'];
        $_SESSION['login_time'] = time();
        
        header('Location: /dashboard');
        exit;
    } else {
        $error = 'Invalid credentials';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Emergency Login - VAPT System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f7fa; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-box { background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2 class="text-center mb-4">🔐 Emergency Login</h2>
        
        <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <select name="username" class="form-select" required>
                    <option value="">Select user...</option>
                    <option value="admin">Admin User</option>
                    <option value="manager">Sales Manager</option>
                    <option value="lead1">Sales Lead</option>
                    <option value="rep1">Sales Representative</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required 
                       placeholder="Enter any password (not checked)">
            </div>
            
            <button type="submit" class="btn btn-primary w-100">Login</button>
            
            <div class="mt-3 text-center">
                <small class="text-muted">
                    This is an emergency login that bypasses database checks.
                    Use any non-empty password.
                </small>
            </div>
        </form>
    </div>
</body>
</html>
