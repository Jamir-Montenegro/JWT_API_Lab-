<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/Modelo/conexion.php';

use App\AuthService;

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

$db   = new mod_db();
$conn = $db->getConexion();

// Crear usuario admin con bcrypt si no existe (primera vez)
$check = $conn->query("SELECT id FROM usuarios WHERE username = 'admin'");
if ($check->rowCount() === 0) {
    $hash = password_hash('admin123', PASSWORD_BCRYPT);
    $stmt = $conn->prepare("INSERT INTO usuarios (username, password) VALUES ('admin', ?)");
    $stmt->execute([$hash]);
}

// Leer credenciales — soporta tanto JSON como x-www-form-urlencoded
$contentType = $_SERVER['CONTENT_TYPE'] ?? '';

if (str_contains($contentType, 'application/json')) {
    $body     = json_decode(file_get_contents('php://input'), true);
    $username = $body['usuario'] ?? '';
    $password = $body['clave']   ?? '';
} else {
    // x-www-form-urlencoded (como muestra el profe en Postman)
    $username = $_POST['usuario'] ?? '';
    $password = $_POST['clave']   ?? '';
}

if (empty($username) || empty($password)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Faltan credenciales']);
    exit;
}

$stmt = $conn->prepare("SELECT id, password FROM usuarios WHERE username = ?");
$stmt->execute([$username]);

if ($stmt->rowCount() === 0) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Usuario no encontrado']);
    exit;
}

$row = $stmt->fetch(PDO::FETCH_ASSOC);

// Actividad 2: verificar con password_verify
if (!password_verify($password, $row['password'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Contraseña incorrecta']);
    exit;
}

$auth  = new AuthService();
$token = $auth->generarToken($username, $row['id']);

http_response_code(200);
echo json_encode(['success' => true, 'token' => $token]);