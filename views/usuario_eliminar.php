<?php
// views/usuario_eliminar.php - Eliminar / Desactivar Usuario
require_once '../includes/auth.php';
require_once '../config/conexion.php';

$id = (int)($_GET['id'] ?? 0);

if ($id > 0 && $id != $_SESSION['usuario_id']) {
    // Verificamos si tiene movimientos registrados en la base de datos
    $stmtMov = $pdo->prepare('SELECT COUNT(*) FROM movimientos WHERE id_usuario = :id');
    $stmtMov->execute([':id' => $id]);
    $tieneMovimientos = $stmtMov->fetchColumn() > 0;

    if ($tieneMovimientos) {
        // Desactivación lógica si tiene historial para preservar integridad
        $stmt = $pdo->prepare('UPDATE usuarios SET estado = "inactivo" WHERE id_usuario = :id');
        $stmt->execute([':id' => $id]);
    } else {
        // Borrado físico si es un usuario recién creado sin movimientos
        $stmt = $pdo->prepare('DELETE FROM usuarios WHERE id_usuario = :id');
        $stmt->execute([':id' => $id]);
    }
}

header('Location: usuarios.php');
exit;
