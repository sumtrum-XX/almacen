<?php
require_once __DIR__ . '/config.php';

$productoId = isset($_POST['producto_id']) ? (int) $_POST['producto_id'] : 0;
$tipo = (string) ($_POST['tipo'] ?? '');
$cantidad = isset($_POST['cantidad']) ? (int) $_POST['cantidad'] : 0;
$observaciones = trim((string) ($_POST['observaciones'] ?? ''));

if ($productoId <= 0 || !in_array($tipo, ['entrada', 'salida'], true) || $cantidad <= 0) {
    redirigir('movimientos.php', 'error', 'Datos de movimiento no válidos.');
}

try {
    $pdo->beginTransaction();

    $stmtProducto = $pdo->prepare('SELECT id FROM productos WHERE id = :id FOR UPDATE');
    $stmtProducto->execute(['id' => $productoId]);
    if (!$stmtProducto->fetch()) {
        $pdo->rollBack();
        redirigir('movimientos.php', 'error', 'El producto seleccionado no existe.');
    }

    $stmtStock = $pdo->prepare(
        "SELECT COALESCE(SUM(CASE WHEN tipo = 'entrada' THEN cantidad WHEN tipo = 'salida' THEN -cantidad END), 0) AS stock_actual
         FROM movimientos
         WHERE producto_id = :producto_id
         FOR UPDATE"
    );
    $stmtStock->execute(['producto_id' => $productoId]);
    $stockActual = (int) $stmtStock->fetchColumn();

    if ($tipo === 'salida' && $cantidad > $stockActual) {
        $pdo->rollBack();
        redirigir('movimientos.php', 'error', 'No hay stock suficiente para registrar esta salida.');
    }

    $stmt = $pdo->prepare('INSERT INTO movimientos (producto_id, tipo, cantidad, observaciones) VALUES (:producto_id, :tipo, :cantidad, :observaciones)');
    $stmt->execute([
        'producto_id' => $productoId,
        'tipo' => $tipo,
        'cantidad' => $cantidad,
        'observaciones' => $observaciones !== '' ? $observaciones : null,
    ]);

    $pdo->commit();
    redirigir('movimientos.php', 'ok', 'Movimiento guardado correctamente.');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    redirigir('movimientos.php', 'error', 'No se pudo guardar el movimiento.');
}
