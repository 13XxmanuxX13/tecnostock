<?php
// views/eliminar.php - Eliminar producto (borrado físico si no tiene movimientos, lógico si tiene historial)
require_once '../includes/auth.php';
require_once '../config/conexion.php';

$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    // Verificar si el producto tiene movimientos registrados
    $stmtMov = $pdo->prepare('SELECT COUNT(*) FROM movimientos WHERE id_producto = :id');
    $stmtMov->execute([':id' => $id]);
    $tieneMovimientos = $stmtMov->fetchColumn() > 0;

    if ($tieneMovimientos) {
        // Desactivación lógica para preservar integridad referencial con movimientos
        $stmt = $pdo->prepare('UPDATE productos SET estado = "inactivo" WHERE id_producto = :id');
        $stmt->execute([':id' => $id]);
    } else {
        // Eliminación física si no tiene movimientos asociados
        $stmt = $pdo->prepare('DELETE FROM productos WHERE id_producto = :id');
        $stmt->execute([':id' => $id]);
    }
}

header('Location: productos.php');
exit;
