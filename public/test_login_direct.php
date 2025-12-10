<?php
session_start();

// Include required files
require_once '/var/www/vapt-system/app/config/config.php';
require_once '/var/www/vapt-system/app/lib/Database.php';

// Simple test login
$username = 'admin';
$password = 'password';

echo "<h2>Direct Login Test</h2>";

try {
    $db = Database::getInstance();
    $conn = $db->getConnection();
    
    // Direct query
    $sql = "SELECT id, username, role, full_name, password_hash 
            FROM users 
            WHERE username = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        if (password_verify($password, $user['password_hash'])) {
            echo "✓ Password verification successful!<br>";
            
            // Set session manually
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['login_time'] = time();
            
            echo "✓ Session set successfully<br>";
            echo "User ID: " . $_SESSION['user_id'] . "<br>";
            echo "Username: " . $_SESSION['username'] . "<br>";
            echo "Role: " . $_SESSION['user_role'] . "<br>";
            echo "Full Name: " . $_SESSION['full_name'] . "<br>";
            
            echo "<hr><h3>Redirecting to dashboard...</h3>";
            echo "<script>setTimeout(function() { window.location.href = '/dashboard'; }, 2000);</script>";
            echo "<p><a href='/dashboard'>Click here if not redirected</a></p>";
        } else {
            echo "✗ Password verification failed<br>";
        }
    } else {
        echo "✗ User not found<br>";
    }
    
    $stmt->close();
    $conn->close();
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "<br>";
}

echo "<hr><h3>Alternative:</h3>";
echo "<p>Try the <a href='/login'>regular login page</a></p>";
