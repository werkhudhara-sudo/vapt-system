<?php
// Direct test of the fix
session_start();
require_once '/var/www/vapt-system/app/config/config.php';
require_once '/var/www/vapt-system/app/lib/Database.php';

echo "<h2>VAPT System Verification</h2>";

try {
    $db = Database::getInstance();
    $conn = $db->getConnection();
    
    echo "✓ Database connection successful<br>";
    
    // Test the exact query used by Auth
    $sql = "SELECT id, username, role, full_name, password_hash 
            FROM users 
            WHERE username = 'admin'";
    
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        echo "✓ Found user: {$user['username']}<br>";
        echo "✓ User role: {$user['role']}<br>";
        
        // Test password verification
        $test_password = 'password';
        $hash = $user['password_hash'];
        
        echo "Testing password: '$test_password'<br>";
        echo "Stored hash: " . substr($hash, 0, 20) . "...<br>";
        
        if (password_verify($test_password, $hash)) {
            echo "✓ Password verification: SUCCESS<br>";
        } else {
            echo "✗ Password verification: FAILED<br>";
            
            // Let's see what the hash really is
            echo "Hash algorithm info: " . password_get_info($hash)['algoName'] ?? 'Unknown' . "<br>";
            
            // Try to create a new hash
            $new_hash = password_hash($test_password, PASSWORD_DEFAULT);
            echo "New hash for '$test_password': " . $new_hash . "<br>";
            
            if (password_verify($test_password, $new_hash)) {
                echo "✓ New hash works!<br>";
                
                // Update the database
                $update_sql = "UPDATE users SET password_hash = ? WHERE username = 'admin'";
                $stmt = $conn->prepare($update_sql);
                $stmt->bind_param("s", $new_hash);
                if ($stmt->execute()) {
                    echo "✓ Database updated with new hash<br>";
                }
                $stmt->close();
            }
        }
    }
    
    echo "<hr><h3>Login Instructions:</h3>";
    echo "Go to: <a href='http://192.168.0.127/login'>Login Page</a><br>";
    echo "Use: <strong>admin</strong> / <strong>password</strong>";
    
    $conn->close();
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "<br>";
}
