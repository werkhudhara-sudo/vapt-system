<?php
session_start();

// Simple error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Define paths
if (!defined('APP_ROOT')) {
    define('APP_ROOT', dirname(__DIR__));
}
if (!defined('APP_PATH')) {
    define('APP_PATH', APP_ROOT . '/app');
}

// Load configuration if it exists
$config_file = APP_PATH . '/config/config.php';
if (file_exists($config_file)) {
    require_once $config_file;
} else {
    die("Config file not found: $config_file");
}

// Simple autoloader
spl_autoload_register(function($className) {
    $paths = [
        APP_PATH . '/controllers/',
        APP_PATH . '/models/',
        APP_PATH . '/lib/'
    ];
    
    foreach ($paths as $path) {
        $file = $path . $className . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Get request path
$request = $_SERVER['REQUEST_URI'];
$request = parse_url($request, PHP_URL_PATH);

// Remove index.php from request if present
$request = str_replace('/index.php', '', $request);

// Simple routing
if ($request === '/' || $request === '/login') {
    // Handle login
    if (!class_exists('AuthController')) {
        die("AuthController not found");
    }
    $controller = new AuthController();
    $controller->login();
} elseif ($request === '/dashboard') {
    // Check auth first
    if (!class_exists('Auth')) {
        die("Auth class not found");
    }
    $auth = new Auth();
    if (!$auth->isLoggedIn()) {
        header('Location: /login');
        exit;
    }
    
    if (!class_exists('DashboardController')) {
        die("DashboardController not found");
    }
    $controller = new DashboardController();
    $controller->index();
} elseif ($request === '/api/test') {
    // API test endpoint
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'message' => 'API is working!',
        'timestamp' => date('Y-m-d H:i:s')
    ]);
} elseif ($request === '/api/questionnaire/submit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // Questionnaire API
    header('Content-Type: application/json');
    
    if (!class_exists('ApiController')) {
        echo json_encode(['success' => false, 'message' => 'ApiController not found']);
        exit;
    }
    
    $controller = new ApiController();
    $controller->submitQuestionnaire();
} else {
    // For other routes, try to load the controller
    $parts = explode('/', trim($request, '/'));
    if (count($parts) > 0 && $parts[0] !== '') {
        $controllerName = ucfirst($parts[0]) . 'Controller';
        if (class_exists($controllerName)) {
            $controller = new $controllerName();
            if (isset($parts[1]) && method_exists($controller, $parts[1])) {
                call_user_func([$controller, $parts[1]]);
            } elseif (method_exists($controller, 'index')) {
                $controller->index();
            } else {
                http_response_code(404);
                echo "404 - Page not found";
            }
        } else {
            http_response_code(404);
            echo "404 - Controller not found: $controllerName";
        }
    } else {
        header('Location: /login');
    }
}
