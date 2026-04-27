<?php
require_once __DIR__ . '/config.php';

$sqlStock = "
    SELECT
        p.id,
        p.codigo,
        p.nombre,
        p.categoria,
        p.ubicacion,
        COALESCE(SUM(CASE WHEN m.tipo = 'entrada' THEN m.cantidad WHEN m.tipo = 'salida' THEN -m.cantidad END), 0) AS stock_actual
    FROM productos p
    LEFT JOIN movimientos m ON m.producto_id = p.id
    GROUP BY p.id, p.codigo, p.nombre, p.categoria, p.ubicacion
    ORDER BY p.nombre ASC
";
$stockActual = $pdo->query($sqlStock)->fetchAll();

$sqlHistorial = "
    SELECT
        m.id,
        p.codigo,
        p.nombre,
        m.tipo,
        m.cantidad,
        m.fecha,
        m.observaciones
    FROM movimientos m
    INNER JOIN productos p ON p.id = m.producto_id
    ORDER BY m.fecha DESC, m.id DESC
    LIMIT 10
";
$historialReciente = $pdo->query($sqlHistorial)->fetchAll();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Almacén Local</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">Almacén Local</a>
        <div class="navbar-nav">
            <a class="nav-link" href="productos.php">Productos</a>
            <a class="nav-link" href="movimientos.php">Movimientos</a>
        </div>
    </div>
</nav>

<main class="container pb-4">
    <div class="row g-4">
        <section class="col-12">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h1 class="h5 mb-0">Stock actual</h1>
                    <a href="movimiento_form.php" class="btn btn-primary btn-sm">Registrar movimiento</a>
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
                                <th class="text-end">Stock actual</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php if ($stockActual): ?>
                                <?php foreach ($stockActual as $fila): ?>
                                    <tr>
                                        <td><?= escapar($fila['codigo']) ?></td>
                                        <td><?= escapar($fila['nombre']) ?></td>
                                        <td><?= escapar($fila['categoria']) ?></td>
                                        <td><?= escapar($fila['ubicacion']) ?></td>
                                        <td class="text-end fw-semibold"><?= (int) $fila['stock_actual'] ?></td>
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
        </section>

        <section class="col-12">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2 class="h5 mb-0">Historial reciente de movimientos</h2>
                    <a href="movimientos.php" class="btn btn-outline-secondary btn-sm">Ver todo</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead class="table-dark">
                            <tr>
                                <th>Fecha</th>
                                <th>Producto</th>
                                <th>Tipo</th>
                                <th class="text-end">Cantidad</th>
                                <th>Observaciones</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php if ($historialReciente): ?>
                                <?php foreach ($historialReciente as $mov): ?>
                                    <tr>
                                        <td><?= escapar($mov['fecha']) ?></td>
                                        <td><?= escapar($mov['codigo'] . ' - ' . $mov['nombre']) ?></td>
                                        <td>
                                            <span class="badge <?= $mov['tipo'] === 'entrada' ? 'text-bg-success' : 'text-bg-danger' ?>">
                                                <?= escapar(ucfirst($mov['tipo'])) ?>
                                            </span>
                                        </td>
                                        <td class="text-end"><?= (int) $mov['cantidad'] ?></td>
                                        <td><?= escapar((string) $mov['observaciones']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center py-4">No hay movimientos todavía.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>
</main>
</body>
</html>
