<?php
session_start();
require_once '/var/www/vapt-system/app/config/config.php';
require_once '/var/www/vapt-system/app/lib/Database.php';

echo "<h2>VAPT System Test</h2>";

try {
    $db = Database::getInstance();
    $conn = $db->getConnection();
    
    echo "✓ Database connection successful<br><br>";
    
    // Test all tables
    $tables = ['users', 'clients', 'proposals', 'activities', 'pricing_config'];
    
    foreach ($tables as $table) {
        $result = $conn->query("SHOW TABLES LIKE '$table'");
        if ($result->num_rows > 0) {
            echo "✓ Table '$table' exists<br>";
            
            // Count rows
            $countResult = $conn->query("SELECT COUNT(*) as count FROM $table");
            if ($countResult) {
                $row = $countResult->fetch_assoc();
                echo "&nbsp;&nbsp;&nbsp;&nbsp;Rows: " . $row['count'] . "<br>";
            }
        } else {
            echo "✗ Table '$table' does not exist<br>";
        }
    }
    
    echo "<br><hr><br>";
    
    // Test login
    echo "<h3>Test Login</h3>";
    
    // Simulate login
    $_SESSION['user_id'] = 1;
    $_SESSION['username'] = 'admin';
    $_SESSION['user_role'] = 'admin';
    $_SESSION['full_name'] = 'Admin User';
    $_SESSION['login_time'] = time();
    
    echo "Session set for user: admin<br>";
    echo "User ID: " . $_SESSION['user_id'] . "<br>";
    echo "Role: " . $_SESSION['user_role'] . "<br><br>";
    
    echo "<a href='/dashboard' class='btn btn-success'>Go to Dashboard</a><br>";
    echo "<a href='/login' class='btn btn-primary mt-2'>Go to Login Page</a>";
    
    $conn->close();
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "<br>";
}
