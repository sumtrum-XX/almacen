<?php

declare(strict_types=1);

$host = '127.0.0.1';
$db   = 'almacen_local';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die('Error de conexión: ' . $e->getMessage());
}

function escapar(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}

function redirigir(string $archivo, string $tipo, string $mensaje): void
{
    $query = http_build_query([
        'tipo' => $tipo,
        'mensaje' => $mensaje,
    ]);

    header('Location: ' . $archivo . '?' . $query);
    exit;
}
