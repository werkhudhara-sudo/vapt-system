<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'vapt_system');
define('DB_USER', 'root');
define('DB_PASS', 'Admin@123');

// Application configuration
define('APP_NAME', 'VAPT Scoping System');
define('APP_URL', 'http://vapt-system.local');
// REMOVE duplicate APP_ROOT definition
// define('APP_ROOT', dirname(dirname(__DIR__)));

// File upload configuration
define('UPLOAD_MAX_SIZE', 5242880); // 5MB
define('ALLOWED_IMAGE_TYPES', ['jpg', 'jpeg', 'png', 'gif']);
// Use relative paths instead
define('UPLOAD_PROFILE_PATH', 'uploads/profile_pictures/');
define('UPLOAD_PROPOSAL_PATH', 'uploads/proposals/');

// Security
define('SESSION_TIMEOUT', 3600); // 1 hour
define('CSRF_TOKEN_NAME', 'csrf_token');

// Pricing
define('DEFAULT_CURRENCY', 'IDR');

// Error reporting
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING); // Show errors but hide warnings for production
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', dirname(dirname(__DIR__)) . '/logs/error.log');

// Timezone
date_default_timezone_set('Asia/Jakarta');
