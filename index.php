<?php
require_once 'config/config.php';

// Basic Router
$page = $_GET['page'] ?? 'home';
$page = ucfirst($page) . 'Controller';
$controllerFile = "controllers/{$page}.php";

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controller = new $page();
    $controller->index();
} else {
    echo "404 Not Found";
}
