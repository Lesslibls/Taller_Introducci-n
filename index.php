<?php
// Incluimos nuestro archivo de conexión
include 'db.php';

// Preparamos la consulta SQL para seleccionar todos los productos
$stmt = $pdo->query('SELECT * FROM productos ORDER BY id DESC');
// No necesitamos "prepare" aquí porque no hay variables del usuario
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD de Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body>
    
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1>Lista de Productos</h1>
            <a href="crear.php" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Agregar Producto
            </a>
        </div>

        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Precio</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Iteramos sobre los resultados de la consulta
                while ($row = $stmt->fetch()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['nombre']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['descripcion']) . "</td>";
                    echo "<td>$" . number_format($row['precio'], 2) . "</td>";
                    echo "<td>";
                    // Botones de acción con iconos
                    echo "<a href='ver.php?id=" . $row['id'] . "' class='btn btn-info btn-sm me-1' title='Ver'><i class='bi bi-eye'></i></a>";
                    echo "<a href='editar.php?id=" . $row['id'] . "' class='btn btn-warning btn-sm me-1' title='Editar'><i class='bi bi-pencil'></i></a>";
                    // Este es el enlace de eliminar con la confirmación JS
                    echo "<a href='eliminar.php?id=" . $row['id'] . "' class='btn btn-danger btn-sm' title='Eliminar' onclick='return confirmarEliminacion()'><i class='bi bi-trash'></i></a>";
                    echo "</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    
    
    <script>
        function confirmarEliminacion() {
            // "confirm" es una función nativa del navegador
            return confirm('¿Estás seguro de que deseas eliminar este producto?');
        }
    </script>
</body>
</html>