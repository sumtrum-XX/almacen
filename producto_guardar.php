<?php
require_once __DIR__ . '/config.php';

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$codigo = trim((string) ($_POST['codigo'] ?? ''));
$nombre = trim((string) ($_POST['nombre'] ?? ''));
$categoria = trim((string) ($_POST['categoria'] ?? ''));
$ubicacion = trim((string) ($_POST['ubicacion'] ?? ''));

if ($codigo === '' || $nombre === '' || $categoria === '' || $ubicacion === '') {
    die('Todos los campos son obligatorios.');
}

try {
    if ($id > 0) {
        $stmt = $pdo->prepare('UPDATE productos SET codigo = :codigo, nombre = :nombre, categoria = :categoria, ubicacion = :ubicacion WHERE id = :id');
        $stmt->execute([
            'codigo' => $codigo,
            'nombre' => $nombre,
            'categoria' => $categoria,
            'ubicacion' => $ubicacion,
            'id' => $id,
        ]);
    } else {
        $stmt = $pdo->prepare('INSERT INTO productos (codigo, nombre, categoria, ubicacion) VALUES (:codigo, :nombre, :categoria, :ubicacion)');
        $stmt->execute([
            'codigo' => $codigo,
            'nombre' => $nombre,
            'categoria' => $categoria,
            'ubicacion' => $ubicacion,
        ]);
    }
} catch (PDOException $e) {
    die('Error al guardar producto: ' . $e->getMessage());
}

header('Location: productos.php');
exit;
