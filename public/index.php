<?php

// Enable error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Define project root
define('PROJECT_ROOT', dirname(__DIR__));

// Autoloader
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = PROJECT_ROOT . '/src/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

// Basic Routing
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Remove trailing slash if present and not root
if ($uri !== '/' && substr($uri, -1) === '/') {
    $uri = rtrim($uri, '/');
}

// Simple Router
switch ($uri) {
    case '/':
    case '/index.php':
        $controller = new \App\Controllers\LandingController();
        $controller->index();
        break;
    
    case '/setup':
        $controller = new \App\Controllers\SetupController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->store();
        } else {
            $controller->index();
        }
        break;

    case '/roadmap':
        $controller = new \App\Controllers\RoadmapController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'regenerate') {
             $controller->regenerate();
        } elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_task') {
             $controller->updateTask();
        } else {
            $controller->index();
        }
        break;

    default:
        http_response_code(404);
        echo "404 Not Found";
        break;
}
