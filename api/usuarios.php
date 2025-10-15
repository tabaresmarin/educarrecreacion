<?php
// api/usuarios.php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET,POST,PUT,DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../controllers/UserController.php';
require_once __DIR__ . '/../auth/JwtHandler.php';

$database = new Database();
$db = $database->connect();

$requestMethod = $_SERVER["REQUEST_METHOD"];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = explode( '/', $uri );

// El ID estará en la URL (ej: /api/usuarios/1) o null
$userId = null;
if (isset($_GET['id'])) {
    $userId = (int) $_GET['id'];
}

// La acción (ej: login)
$action = $_GET['action'] ?? null;

$controller = new UserController($db, $requestMethod, $userId, $action);
$controller->processRequest();