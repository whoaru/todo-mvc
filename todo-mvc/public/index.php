<?php

// Load the TaskController
require_once __DIR__ . '/../app/controllers.php/taskcontroller.php';

$controller = new TaskController();

// Compute BASE_PATH (the directory portion where the public folder lives)
$scriptName = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])); // normalize slashes
$basePath = ($scriptName === '/' || $scriptName === '.') ? '' : rtrim($scriptName, '/');
define('BASE_PATH', $basePath);

// Get the request URI path and remove the base path prefix so routing works
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($basePath !== '' && strpos($uri, $basePath) === 0) {
    $uri = substr($uri, strlen($basePath));
}
if ($uri === '' || $uri === '/') { $route = '/'; } else { $route = $uri; }

// Simple router
if ($route === '/' || $route === '/index.php') {
    $controller->index();
} elseif ($route === '/create') {
    $controller->create();
} elseif ($route === '/complete') {
    $controller->complete(isset($_GET['id']) ? $_GET['id'] : null);
} elseif ($route === '/delete') {
    $controller->delete(isset($_GET['id']) ? $_GET['id'] : null);
} else {
    http_response_code(404);
    echo 'Página no encontrada';
}
