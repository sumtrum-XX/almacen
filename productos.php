<?php
require_once __DIR__ . '/config.php';

$productos = $pdo->query('SELECT id, codigo, nombre, categoria, ubicacion FROM productos ORDER BY nombre ASC')->fetchAll();
$tipoMensaje = (string) ($_GET['tipo'] ?? '');
$mensaje = (string) ($_GET['mensaje'] ?? '');
$claseMensaje = $tipoMensaje === 'ok' ? 'success' : ($tipoMensaje === 'error' ? 'danger' : 'secondary');
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Productos | Almacén Local</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">Almacén Local</a>
        <div class="navbar-nav">
            <a class="nav-link active" href="productos.php">Productos</a>
            <a class="nav-link" href="movimientos.php">Movimientos</a>
        </div>
    </div>
</nav>

<main class="container pb-4">
    <?php if ($mensaje !== '' && in_array($tipoMensaje, ['ok', 'error'], true)): ?>
        <div class="alert alert-<?= escapar($claseMensaje) ?>" role="alert"><?= escapar($mensaje) ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h1 class="h5 mb-0">Productos</h1>
            <a href="producto_form.php" class="btn btn-primary btn-sm">Nuevo producto</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead class="table-dark">
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Ubicación</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if ($productos): ?>
                        <?php foreach ($productos as $producto): ?>
                            <tr>
                                <td><?= escapar($producto['codigo']) ?></td>
                                <td><?= escapar($producto['nombre']) ?></td>
                                <td><?= escapar($producto['categoria']) ?></td>
                                <td><?= escapar($producto['ubicacion']) ?></td>
                                <td class="text-end">
                                    <a href="producto_form.php?id=<?= (int) $producto['id'] ?>" class="btn btn-outline-secondary btn-sm">Editar</a>
                                    <a href="producto_borrar.php?id=<?= (int) $producto['id'] ?>"
                                       class="btn btn-outline-danger btn-sm"
                                       onclick="return confirm('¿Seguro que quieres borrar este producto?');">Borrar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center py-4">No hay productos registrados.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
</body>
</html>
