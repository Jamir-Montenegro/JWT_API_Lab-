<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/seguridad.php';
require_once "Router/ProductosController.php";

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Authorization, Content-Type");
header("Content-Type: application/json; charset=UTF-8");

// Responder preflight CORS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Login no necesita token
if (str_ends_with($uri, 'login.php')) {
    require __DIR__ . '/login.php';
    exit;
}

// ── Todas las demás rutas pasan por el guardián JWT ──
$decoded = verificarToken();

$method = $_SERVER['REQUEST_METHOD'];
$MyProductoController = new ProductoController();

// Centralización con switch (criterio de la rúbrica)
switch ($method) {

    case 'POST':
        $MyProductoController->crearProducto();
        break;

    case 'GET':
        $MyProductoController->listarProductos();
        break;

    case 'PUT':
        $MyProductoController->actualizarProducto();
        break;

    case 'DELETE':
        $MyProductoController->eliminarProducto();
        break;

    default:
        http_response_code(404);
        echo json_encode(["success" => false, "message" => "404 - Ruta no encontrada"]);
}