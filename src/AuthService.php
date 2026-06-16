<?php
namespace App;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

// Interfaz requerida por la rúbrica
interface AuthInterface {
    public function generarToken(string $username, int $id): string;
    public function validarToken(string $token): object;
}

class AuthService implements AuthInterface {

    public function generarToken(string $username, int $id): string {
        $payload = [
            'iss'  => 'localhost',
            'iat'  => time(),
            'exp'  => time() + 3600, // 1 hora
            'data' => [
                'id'      => $id,
                'usuario' => $username,
                'rol'     => 'admin'
            ]
        ];
        return JWT::encode($payload, JWT_SECRET_KEY, 'HS256');
    }

    public function validarToken(string $token): object {
        return JWT::decode($token, new Key(JWT_SECRET_KEY, 'HS256'));
    }
}