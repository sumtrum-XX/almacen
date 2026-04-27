<?php
require_once __DIR__ . '/config.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header('Location: productos.php');
    exit;
}

try {
    $stmt = $pdo->prepare('DELETE FROM productos WHERE id = :id');
    $stmt->execute(['id' => $id]);
} catch (PDOException $e) {
    die('No se puede borrar el producto si tiene movimientos asociados.');
}

header('Location: productos.php');
exit;
