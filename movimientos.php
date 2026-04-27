<?php
require_once __DIR__ . '/config.php';

$sql = "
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
";
$movimientos = $pdo->query($sql)->fetchAll();
$tipoMensaje = (string) ($_GET['tipo'] ?? '');
$mensaje = (string) ($_GET['mensaje'] ?? '');
$claseMensaje = $tipoMensaje === 'ok' ? 'success' : ($tipoMensaje === 'error' ? 'danger' : 'secondary');
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Movimientos | Almacén Local</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">Almacén Local</a>
        <div class="navbar-nav">
            <a class="nav-link" href="productos.php">Productos</a>
            <a class="nav-link active" href="movimientos.php">Movimientos</a>
        </div>
    </div>
</nav>

<main class="container pb-4">
    <?php if ($mensaje !== '' && in_array($tipoMensaje, ['ok', 'error'], true)): ?>
        <div class="alert alert-<?= escapar($claseMensaje) ?>" role="alert"><?= escapar($mensaje) ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h1 class="h5 mb-0">Historial de movimientos</h1>
            <a href="movimiento_form.php" class="btn btn-primary btn-sm">Nuevo movimiento</a>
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
                    <?php if ($movimientos): ?>
                        <?php foreach ($movimientos as $mov): ?>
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
                        <tr><td colspan="5" class="text-center py-4">No hay movimientos registrados.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
</body>
</html>
