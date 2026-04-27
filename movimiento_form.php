<?php
require_once __DIR__ . '/config.php';

$productos = $pdo->query('SELECT id, codigo, nombre FROM productos ORDER BY nombre ASC')->fetchAll();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nuevo movimiento | Almacén Local</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">Almacén Local</a>
    </div>
</nav>

<main class="container pb-4">
    <div class="card shadow-sm mx-auto" style="max-width: 720px;">
        <div class="card-header">
            <h1 class="h5 mb-0">Registrar movimiento</h1>
        </div>
        <div class="card-body">
            <?php if (!$productos): ?>
                <div class="alert alert-warning mb-0">Primero debes crear al menos un producto en <a href="productos.php" class="alert-link">Productos</a>.</div>
            <?php else: ?>
                <form action="movimiento_guardar.php" method="post" class="row g-3">
                    <div class="col-12">
                        <label class="form-label" for="producto_id">Producto</label>
                        <select class="form-select" id="producto_id" name="producto_id" required>
                            <option value="">Selecciona un producto...</option>
                            <?php foreach ($productos as $producto): ?>
                                <option value="<?= (int) $producto['id'] ?>"><?= escapar($producto['codigo'] . ' - ' . $producto['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="tipo">Tipo</label>
                        <select class="form-select" id="tipo" name="tipo" required>
                            <option value="entrada">Entrada</option>
                            <option value="salida">Salida</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="cantidad">Cantidad</label>
                        <input class="form-control" type="number" id="cantidad" name="cantidad" min="1" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label" for="observaciones">Observaciones</label>
                        <textarea class="form-control" id="observaciones" name="observaciones" rows="3" maxlength="255" placeholder="Opcional"></textarea>
                    </div>

                    <div class="col-12 d-flex gap-2">
                        <button class="btn btn-primary" type="submit">Guardar movimiento</button>
                        <a href="movimientos.php" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</main>
</body>
</html>
