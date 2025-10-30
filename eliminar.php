<?php
// 1. Incluir la conexión
include 'db.php';

// 2. Obtener el ID de la URL
$id = $_GET['id'] ?? null;

// Si no hay ID, simplemente redirigir
if (!$id) {
    header('Location: index.php');
    exit;
}

// 3. Preparar y ejecutar la consulta DELETE
try {
    $sql = "DELETE FROM productos WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    // 4. Redirigir al inicio
    header('Location: index.php');
    exit;

} catch (\PDOException $e) {
    echo "Error al eliminar el producto: " . $e->getMessage();
}
?>