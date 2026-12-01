<?php
// views/desactivar.php - Desactivación lógica (Soft Delete)
require_once '../includes/auth.php';
require_once '../config/conexion.php';

$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    // Soft Delete: cambiar estado a inactivo
    $stmt = $pdo->prepare('UPDATE productos SET estado = "inactivo" WHERE id_producto = :id');
    $stmt->execute([':id' => $id]);
}

header('Location: productos.php');
exit;
