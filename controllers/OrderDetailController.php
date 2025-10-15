<?php
// api/orderdetails.php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: OPTIONS,GET,POST,PUT,DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Incluir los archivos necesarios
// Asegúrate que las rutas relativas sean correctas desde /api/
require_once '../config/Database.php';
require_once '../auth/JwtHandler.php';
require_once '../controllers/OrderDetailController.php';

// Conexión a la base de datos
$database = new Database();
$db = $database->getConnection();

// Obtener método y posible ID de la solicitud
$requestMethod = $_SERVER["REQUEST_METHOD"];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = explode('/', $uri);
$id = isset($uri[4]) ? $uri[4] : null;

// Instanciar el controlador y procesar la solicitud
$controller = new OrderDetailController($db, $requestMethod, $id);
$controller->processRequest();



