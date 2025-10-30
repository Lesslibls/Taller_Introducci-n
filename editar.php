<?php
include 'db.php';
$id = $_GET['id'] ?? null;

// Si no hay ID, redirigir
if (!$id) {
    header('Location: index.php');
    exit;
}

// Lógica para ACTUALIZAR (cuando se envía el formulario)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $id_post = $_POST['id']; // Recogemos el ID del campo oculto

    try {
        $sql = "UPDATE productos SET nombre = ?, descripcion = ?, precio = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nombre, $descripcion, $precio, $id_post]);

        header("Location: index.php");
        exit;
    } catch (\PDOException $e) {
        echo "Error al actualizar: " . $e->getMessage();
    }
}

// Lógica para LEER (para rellenar el formulario)
try {
    $sql_select = "SELECT * FROM productos WHERE id = ?";
    $stmt_select = $pdo->prepare($sql_select);
    $stmt_select->execute([$id]);
    $producto = $stmt_select->fetch();

    // Si el producto no existe, redirigir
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
    <title>Editar Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    
    <div class="container mt-5">
        <h1>Editar Producto</h1>
        
        <form action="editar.php?id=<?php echo htmlspecialchars($id); ?>" method="POST">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($producto['id']); ?>">
            
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre del Producto</label>
                <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo htmlspecialchars($producto['nombre']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción</label>
                <textarea class="form-control" id="descripcion" name="descripcion" rows="3"><?php echo htmlspecialchars($producto['descripcion']); ?></textarea>
            </div>
            <div class="mb-3">
                <label for="precio" class="form-label">Precio</label>
                <input type="number" class="form-control" id="precio" name="precio" step="0.01" value="<?php echo htmlspecialchars($producto['precio']); ?>" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>