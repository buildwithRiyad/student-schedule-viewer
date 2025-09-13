<?php
// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load database connection
require_once __DIR__ . "/config/database.php";

// Autoload controllers and models
spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . "/controllers/$class.php",
        __DIR__ . "/models/$class.php"
    ];

    foreach ($paths as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Get controller and action from URL, with defaults
$controller = !empty($_GET['controller']) ? strtolower($_GET['controller']) : 'auth';
$action     = !empty($_GET['action']) ? $_GET['action'] : 'loginForm';

// Build controller class name
$controllerClass = ucfirst($controller) . "Controller";

// Path to controller file
$controllerFile = __DIR__ . "/controllers/$controllerClass.php";

// Check if controller exists
if (!file_exists($controllerFile)) {
    http_response_code(404);
    echo "<h1>404 - Controller Not Found</h1>";
    echo "<p>Controller file <strong>$controllerFile</strong> does not exist.</p>";
    exit;
}

require_once $controllerFile;

// Check if controller class exists
if (!class_exists($controllerClass)) {
    http_response_code(404);
    echo "<h1>404 - Controller Class Not Found</h1>";
    echo "<p>Controller class <strong>$controllerClass</strong> does not exist in the file.</p>";
    exit;
}

// Instantiate controller
$controllerObject = new $controllerClass();

// Check if action exists in controller
if (!method_exists($controllerObject, $action)) {
    http_response_code(404);
    echo "<h1>404 - Action Not Found</h1>";
    echo "<p>Method <strong>$action</strong> does not exist in controller <strong>$controllerClass</strong>.</p>";
    exit;
}

// Call the controller action
$controllerObject->$action();
?>
