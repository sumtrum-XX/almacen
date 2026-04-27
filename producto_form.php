<?php
require_once __DIR__ . '/config.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$producto = [
    'id' => 0,
    'codigo' => '',
    'nombre' => '',
    'categoria' => '',
    'ubicacion' => '',
];

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT id, codigo, nombre, categoria, ubicacion FROM productos WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $resultado = $stmt->fetch();

    if (!$resultado) {
        header('Location: productos.php');
        exit;
    }
    $producto = $resultado;
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $id > 0 ? 'Editar' : 'Nuevo' ?> producto | Almacén Local</title>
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
            <h1 class="h5 mb-0"><?= $id > 0 ? 'Editar producto' : 'Nuevo producto' ?></h1>
        </div>
        <div class="card-body">
            <form action="producto_guardar.php" method="post" class="row g-3">
                <input type="hidden" name="id" value="<?= (int) $producto['id'] ?>">

                <div class="col-md-6">
                    <label class="form-label" for="codigo">Código</label>
                    <input class="form-control" type="text" id="codigo" name="codigo" maxlength="50" required value="<?= escapar($producto['codigo']) ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="nombre">Nombre</label>
                    <input class="form-control" type="text" id="nombre" name="nombre" maxlength="120" required value="<?= escapar($producto['nombre']) ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="categoria">Categoría</label>
                    <input class="form-control" type="text" id="categoria" name="categoria" maxlength="80" required value="<?= escapar($producto['categoria']) ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="ubicacion">Ubicación</label>
                    <input class="form-control" type="text" id="ubicacion" name="ubicacion" maxlength="80" required value="<?= escapar($producto['ubicacion']) ?>">
                </div>

                <div class="col-12 d-flex gap-2">
                    <button class="btn btn-primary" type="submit">Guardar</button>
                    <a href="productos.php" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</main>
</body>
</html>
