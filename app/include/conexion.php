<?php
/**
 * Conexion a BD.
 *
 * - Por defecto usa XAMPP en local.
 * - En Docker o despliegue remoto se puede sobreescribir con variables de entorno:
 *   DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS
 */

function neuxEnv(string $key, $default)
{
    $value = getenv($key);
    return ($value === false || $value === '') ? $default : $value;
}

$isDocker = is_file('/.dockerenv') || getenv('DOCKER_ENV') !== false;

// Configuracion por defecto para XAMPP.
$dbHost = neuxEnv('DB_HOST', $isDocker ? 'db' : 'localhost');
$dbPort = (int) neuxEnv('DB_PORT', 3306);
$dbUser = neuxEnv('DB_USER', 'root');
$dbPass = neuxEnv('DB_PASS', '');
$dbName = neuxEnv('DB_NAME', 'NEUX');

$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName, $dbPort);

if ($conn->connect_error) {
    die('Error de conexión: ' . $conn->connect_error);
}

$conn->set_charset('utf8mb4');
