<?php
// Punto de entrada de la API: cabeceras, preflight y respuesta en JSON.

require_once __DIR__ . '/controlador.php';

header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: ' . (getenv('CORS_ORIGIN') ?: '*'));
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$cuerpo = json_decode(file_get_contents('php://input'), true);

try {
    [$estado, $datos] = atender($_SERVER['REQUEST_METHOD'], $_GET, is_array($cuerpo) ? $cuerpo : []);
} catch (Throwable $e) {
    error_log($e->getMessage());        // el detalle queda en el servidor, no en la respuesta
    [$estado, $datos] = [500, ['error' => 'Error interno del servidor']];
}

http_response_code($estado);
echo json_encode($datos, JSON_UNESCAPED_UNICODE);
