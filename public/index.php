<?php
// public/index.php — Front Controller (Router)

require_once dirname(__DIR__) . '/config/app.php';
require_once ROOT_PATH . '/config/database.php';

$c = preg_replace('/[^a-z]/', '', strtolower($_GET['c'] ?? 'home'));
$a = preg_replace('/[^a-zA-Z]/', '', $_GET['a'] ?? 'index');

$map = [
    'home'      => 'HomeController',
    'auth'      => 'AuthController',
    'documento' => 'DocumentoController',
    'guia'      => 'GuiaController',
    'usuario'   => 'UsuarioController',   // ← nuevo
    'auditoria' => 'AuditoriaController', // ← nuevo
];

$controllerName = $map[$c] ?? 'HomeController';

require_once ROOT_PATH . '/app/controllers/Controller.php';
require_once ROOT_PATH . "/app/controllers/{$controllerName}.php";

$controller = new $controllerName();

if (method_exists($controller, $a)) {
    $controller->$a();
} else {
    $controller->index();
}