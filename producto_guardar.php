<?php
require_once __DIR__ . '/config.php';

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$codigo = trim((string) ($_POST['codigo'] ?? ''));
$nombre = trim((string) ($_POST['nombre'] ?? ''));
$categoria = trim((string) ($_POST['categoria'] ?? ''));
$ubicacion = trim((string) ($_POST['ubicacion'] ?? ''));

if ($codigo === '' || $nombre === '' || $categoria === '' || $ubicacion === '') {
    redirigir('productos.php', 'error', 'Todos los campos son obligatorios.');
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
        redirigir('productos.php', 'ok', 'Producto actualizado correctamente.');
    }

    $stmt = $pdo->prepare('INSERT INTO productos (codigo, nombre, categoria, ubicacion) VALUES (:codigo, :nombre, :categoria, :ubicacion)');
    $stmt->execute([
        'codigo' => $codigo,
        'nombre' => $nombre,
        'categoria' => $categoria,
        'ubicacion' => $ubicacion,
    ]);

    redirigir('productos.php', 'ok', 'Producto creado correctamente.');
} catch (PDOException $e) {
    if ((int) $e->getCode() === 23000) {
        redirigir('productos.php', 'error', 'El código ya existe, usa otro distinto.');
    }
    redirigir('productos.php', 'error', 'Error al guardar producto.');
}
