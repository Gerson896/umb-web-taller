<?php
// Conexión a PostgreSQL con DATABASE_URL o con las variables DB_*.

function getPDO(): PDO
{
    static $pdo = null;
    if ($pdo) {
        return $pdo;
    }

    $url = parse_url(getenv('DATABASE_URL') ?: '') ?: [];
    $host = $url['host'] ?? getenv('DB_HOST');
    $puerto = $url['port'] ?? (getenv('DB_PORT') ?: 5432);
    $base = isset($url['host']) ? ltrim($url['path'] ?? '', '/') : getenv('DB_NAME');
    $usuario = isset($url['user']) ? rawurldecode($url['user']) : getenv('DB_USER');
    $clave = isset($url['pass']) ? rawurldecode($url['pass']) : getenv('DB_PASS');

    if (!$host || !$usuario || !$base) {
        throw new RuntimeException('Falta configurar la base de datos');
    }

    return $pdo = new PDO("pgsql:host=$host;port=$puerto;dbname=$base", $usuario, (string) $clave, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
}
