<?php

session_start();

require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/helpers/helpers.php';
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Controller.php';

foreach (glob(__DIR__ . '/../app/models/*.php') as $modelFile) {
    require_once $modelFile;
}

foreach (glob(__DIR__ . '/../app/controllers/*.php') as $controllerFile) {
    require_once $controllerFile;
}

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
$base = parse_url(APP_URL, PHP_URL_PATH) ?: '';

if ($base !== '' && str_starts_with($path, $base)) {
    $path = substr($path, strlen($base));
}

$path = trim($path, '/');
$segments = $path === '' ? [] : explode('/', $path);

$resource = $segments[0] ?? '';
$action = $segments[1] ?? '';
$id = isset($segments[2]) ? (int) $segments[2] : null;

$controllerMap = [
    'auth' => 'AuthController',
    'dashboard' => 'DashboardController',
    'users' => 'UserController',
    'roles' => 'RoleController',
    'departments' => 'DepartmentController',
];

if ($resource === '') {
    $controllerName = DEFAULT_CONTROLLER;
    $method = DEFAULT_METHOD;
} else {
    $controllerName = $controllerMap[$resource] ?? ucfirst($resource) . 'Controller';
    $method = $action ?: 'index';
}

if (!class_exists($controllerName)) {
    http_response_code(404);
    exit('Controlador no encontrado.');
}

$controller = new $controllerName();

if (!method_exists($controller, $method)) {
    http_response_code(404);
    exit('Método no encontrado.');
}

if ($id !== null) {
    $controller->$method($id);
} else {
    $controller->$method();
}
