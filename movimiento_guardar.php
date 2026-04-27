<?php
require_once __DIR__ . '/config.php';

$productoId = isset($_POST['producto_id']) ? (int) $_POST['producto_id'] : 0;
$tipo = (string) ($_POST['tipo'] ?? '');
$cantidad = isset($_POST['cantidad']) ? (int) $_POST['cantidad'] : 0;
$observaciones = trim((string) ($_POST['observaciones'] ?? ''));

if ($productoId <= 0 || !in_array($tipo, ['entrada', 'salida'], true) || $cantidad <= 0) {
    die('Datos de movimiento no válidos.');
}

$stmtStock = $pdo->prepare(
    "SELECT COALESCE(SUM(CASE WHEN tipo = 'entrada' THEN cantidad WHEN tipo = 'salida' THEN -cantidad END), 0) AS stock_actual
     FROM movimientos
     WHERE producto_id = :producto_id"
);
$stmtStock->execute(['producto_id' => $productoId]);
$stockActual = (int) $stmtStock->fetchColumn();

if ($tipo === 'salida' && $cantidad > $stockActual) {
    die('No hay stock suficiente para registrar esta salida.');
}

$stmt = $pdo->prepare('INSERT INTO movimientos (producto_id, tipo, cantidad, observaciones) VALUES (:producto_id, :tipo, :cantidad, :observaciones)');
$stmt->execute([
    'producto_id' => $productoId,
    'tipo' => $tipo,
    'cantidad' => $cantidad,
    'observaciones' => $observaciones !== '' ? $observaciones : null,
]);

header('Location: movimientos.php');
exit;
