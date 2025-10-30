<?php
include 'db.php';
$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: index.php');
    exit;
}

try {
    $sql = "SELECT * FROM productos WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $producto = $stmt->fetch();

    if (!$producto) {
        header('Location: index.php');
        exit;
    }
} catch (\PDOException $e) {
    echo "Error al cargar el producto: " . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    
    <div class="container mt-5">
        <div class="card">
            <div class="card-header">
                <h1>Detalle del Producto</h1>
            </div>
            <div class="card-body">
                <h5 class="card-title"><?php echo htmlspecialchars($producto['nombre']); ?></h5>
                <p class="card-text"><?php echo htmlspecialchars($producto['descripcion']); ?></p>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><strong>ID:</strong> <?php echo htmlspecialchars($producto['id']); ?></li>
                    <li class="list-group-item"><strong>Precio:</strong> $<?php echo number_format($producto['precio'], 2); ?></li>
                    <li class="list-group-item"><strong>Creado:</strong> <?php echo htmlspecialchars($producto['fecha_creacion']); ?></li>
                </ul>
            </div>
            <div class="card-footer">
                <a href="index.php" class="btn btn-primary">Volver a la lista</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>