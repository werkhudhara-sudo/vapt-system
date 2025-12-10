<?php
session_start();
require_once '../app/config/config.php';
require_once '../app/lib/Database.php';
require_once '../app/lib/Auth.php';

echo "<h2>VAPT Login Test</h2>";

// Test database connection
try {
    $db = Database::getInstance();
    echo "✓ Database connection: SUCCESS<br>";
    
    // Test query
    $result = $db->getConnection()->query("SELECT username, role FROM users");
    echo "✓ Users found: " . $result->num_rows . "<br>";
    
    // Test password verification
    $auth = new Auth();
    
    echo "<h3>Testing login with different passwords:</h3>";
    
    $test_cases = [
        ['admin', 'Admin@123'],
        ['admin', 'admin123'],
        ['admin', 'password'],
        ['manager', 'Admin@123'],
        ['manager', 'admin123'],
        ['manager', 'password']
    ];
    
    foreach ($test_cases as $test) {
        $username = $test[0];
        $password = $test[1];
        
        // Manually check the hash
        $stmt = $db->getConnection()->prepare("SELECT password_hash FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->bind_result($hash);
        $stmt->fetch();
        $stmt->close();
        
        $hash_works = password_verify($password, $hash);
        
        echo "Username: $username, Password: $password - ";
        echo $hash_works ? "✓ Works" : "✗ Fails";
        echo "<br>";
    }
    
    echo "<h3>All users in database:</h3>";
    $result = $db->getConnection()->query("SELECT username, role, LENGTH(password_hash) as hash_len FROM users");
    while ($row = $result->fetch_assoc()) {
        echo "- {$row['username']} ({$row['role']}) - Hash length: {$row['hash_len']}<br>";
    }
    
} catch (Exception $e) {
    echo "✗ ERROR: " . $e->getMessage() . "<br>";
}

echo "<hr><h3>Try these credentials:</h3>";
echo "1. Username: admin, Password: admin123<br>";
echo "2. Username: manager, Password: admin123<br>";
echo "3. Username: lead1, Password: admin123<br>";
echo "4. Username: rep1, Password: admin123<br>";

echo "<hr><a href='/login'>Go to Login Page</a>";
