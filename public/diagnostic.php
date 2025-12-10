<?php
// Diagnostic script
echo "<h2>System Diagnostic</h2>";

// Check file permissions
echo "<h3>File Permissions</h3>";
$files = [
    '/var/www/vapt-system/public/index.php',
    '/var/www/vapt-system/app/controllers/ApiController.php',
    '/var/www/vapt-system/app/lib/Database.php',
    '/var/www/vapt-system/app/config/config.php'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        $perms = substr(sprintf('%o', fileperms($file)), -4);
        echo "✓ $file (perms: $perms)<br>";
    } else {
        echo "✗ $file (MISSING!)<br>";
    }
}

// Check PHP errors
echo "<h3>PHP Configuration</h3>";
echo "error_reporting: " . ini_get('error_reporting') . "<br>";
echo "display_errors: " . ini_get('display_errors') . "<br>";
echo "log_errors: " . ini_get('log_errors') . "<br>";

// Check Apache mod_rewrite
echo "<h3>Apache Modules</h3>";
if (function_exists('apache_get_modules')) {
    $modules = apache_get_modules();
    if (in_array('mod_rewrite', $modules)) {
        echo "✓ mod_rewrite is enabled<br>";
    } else {
        echo "✗ mod_rewrite is NOT enabled<br>";
    }
} else {
    echo "Cannot check Apache modules (apache_get_modules not available)<br>";
}

// Test .htaccess
echo "<h3>.htaccess Check</h3>";
$htaccess = '/var/www/vapt-system/public/.htaccess';
if (file_exists($htaccess)) {
    echo "✓ .htaccess exists<br>";
    echo "<pre>" . htmlspecialchars(file_get_contents($htaccess)) . "</pre>";
} else {
    echo "✗ .htaccess missing<br>";
}

// Test direct access
echo "<h3>Direct File Access Test</h3>";
echo '<a href="/api_simple_test.php" target="_blank">Test Simple API</a><br>';
echo '<a href="/index.php?test=1" target="_blank">Test index.php with parameter</a>';
?>
