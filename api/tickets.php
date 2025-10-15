// api/tickets.php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET,POST,PUT,DELETE");

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../controllers/OrderController.php';
require_once __DIR__ . '/../auth/JwtHandler.php';


$database = new Database();
$db = $database->connect();

$requestMethod = $_SERVER["REQUEST_METHOD"];

$IDOrder = null;
if (isset($_GET['IDOrder'])) {
$IDOrder = (int) $_GET['IDOrder'];
}
$controller = new OrderController($db, $requestMethod, $IDOrder);
$controller->processRequest(); 
