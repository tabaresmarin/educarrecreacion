<?php
// auth/JwtHandler.php

require_once __DIR__ . '/../vendor/autoload.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtHandler {
    protected $jwt_secret;
    protected $token;
    protected $issuedAt;
    protected $expire;
    protected $jwt;

    public function __construct() {
        // En un entorno de producción, nunca codifiques la clave aquí. Úsala desde una variable de entorno.
        $this->jwt_secret = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpYXQiOjE3NTMxMzA1ODQsImV4cCI6MTc1MzIxNjk4NCwiZGF0YSI6eyJpZCI6MSwiZW1haWwiOiJhbmRyZXMudGFiYXJlc0BlaXNvLmNvbS5jbyJ9fQ._jMEQ1fq1yV4tXP-aAVkWeSPtVCLd-y0CCoCu69BKWw';
        $this->issuedAt = time();
        $this->expire = $this->issuedAt + 3600 * 24; // Expira en 24 horas
    }

    public function encode($data) {
        $this->token = [
            'iat' => $this->issuedAt,
            'exp' => $this->expire,
            'data' => $data // Contendrá el ID y email del usuario
        ];

        $this->jwt = JWT::encode($this->token, $this->jwt_secret, 'HS256');
        return $this->jwt;
    }

    public function decode() {
        try {
            if (!isset($_SERVER['HTTP_AUTHORIZATION'])) {
                return null;
            }
            $authHeader = $_SERVER['HTTP_AUTHORIZATION'];
            list($jwt) = sscanf($authHeader, 'Bearer %s');
            
            if ($jwt) {
                $decoded = JWT::decode($jwt, new Key($this->jwt_secret, 'HS256'));
                return $decoded;
            }
            return null;
        } catch (\Exception $e) {
            return null;
        }
    }
}