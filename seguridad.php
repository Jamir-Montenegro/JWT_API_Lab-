<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config.php';

use App\AuthService;
use Firebase\JWT\ExpiredException;

function verificarToken(): object {

    $authHeader = '';

    // Busca el token en los 3 lugares posibles (Apache puede guardarlo diferente)
    if (isset($_SERVER['Authorization'])) {
        $authHeader = $_SERVER['Authorization'];
    } elseif (isset($_SERVER['HTTP_AUTHORIZATION'])) {
        $authHeader = $_SERVER['HTTP_AUTHORIZATION'];
    } elseif (function_exists('apache_request_headers')) {
        $headers = apache_request_headers();
        $authHeader = $headers['Authorization'] ?? '';
    }

    if (empty($authHeader) || !str_starts_with($authHeader, 'Bearer ')) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Token requerido. Acceso denegado.'
        ]);
        exit;
    }

    $token = substr($authHeader, 7);

    try {
        $auth = new AuthService();
        return $auth->validarToken($token);
    } catch (ExpiredException $e) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Token expirado']);
        exit;
    } catch (\Exception $e) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Token inválido: ' . $e->getMessage()]);
        exit;
    }
}