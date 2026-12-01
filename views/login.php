<?php
// views/login.php - Control de acceso de usuarios
session_start();
require_once '../config/conexion.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo'] ?? '');
    $clave  = $_POST['clave'] ?? '';

    if (!empty($correo) && !empty($clave)) {
        $stmt = $pdo->prepare('SELECT id_usuario, nombre, clave, estado FROM usuarios WHERE correo = :correo');
        $stmt->execute([':correo' => $correo]);
        $usuario = $stmt->fetch();

        if ($usuario && $usuario['estado'] === 'activo' && password_verify($clave, $usuario['clave'])) {
            $_SESSION['usuario_id'] = $usuario['id_usuario'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            header('Location: productos.php');
            exit;
        } else {
            $error = 'Credenciales inválidas o cuenta inactiva.';
        }
    } else {
        $error = 'Por favor complete todos los campos.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TecnoStock - Iniciar Sesión</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center vh-100">
<div class="container" style="max-width: 400px;">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h3 class="card-title text-center mb-4 text-primary fw-bold">TecnoStock</h3>
            <h6 class="text-center text-muted mb-4">Iniciar Sesión</h6>
            <?php if ($error): ?>
                <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" class="needs-validation" novalidate>
                <div class="mb-3">
                    <label class="form-label">Correo Electrónico</label>
                    <input type="email" name="correo" class="form-control" placeholder="ejemplo@gmail.com" required>
                    <div class="invalid-feedback">Ingrese un correo válido.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Contraseña</label>
                    <input type="password" name="clave" class="form-control" required>
                    <div class="invalid-feedback">Ingrese su contraseña.</div>
                </div>
                <button type="submit" class="btn btn-primary w-100">Ingresar</button>
            </form>
        </div>
    </div>
</div>
<script src="../assets/js/validaciones.js"></script>
</body>
</html>
