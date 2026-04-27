<?php
require_once __DIR__ . '/config.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    redirigir('productos.php', 'error', 'Producto no válido.');
}

try {
    $stmt = $pdo->prepare('DELETE FROM productos WHERE id = :id');
    $stmt->execute(['id' => $id]);
    redirigir('productos.php', 'ok', 'Producto eliminado correctamente.');
} catch (PDOException $e) {
    redirigir('productos.php', 'error', 'No se puede borrar el producto si tiene movimientos asociados.');
}
