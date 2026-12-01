<?php
// views/usuarios.php - Gestión y Registro de Usuarios
require_once '../includes/auth.php';
require_once '../config/conexion.php';

$mensaje = '';
$error = '';

// Procesar Registro de Nuevo Usuario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'crear') {
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $clave  = $_POST['clave'] ?? '';

    if (!empty($nombre) && !empty($correo) && !empty($clave)) {
        // Verificar si el correo ya existe
        $stmtCheck = $pdo->prepare('SELECT id_usuario FROM usuarios WHERE correo = :correo');
        $stmtCheck->execute([':correo' => $correo]);
        if ($stmtCheck->fetch()) {
            $error = 'El correo electrónico ya se encuentra registrado.';
        } else {
            // Hash seguro de la contraseña
            $claveHash = password_hash($clave, PASSWORD_DEFAULT);
            $stmtInsert = $pdo->prepare('INSERT INTO usuarios (nombre, correo, clave, estado) VALUES (:nombre, :correo, :clave, "activo")');
            $stmtInsert->execute([
                ':nombre' => $nombre,
                ':correo' => $correo,
                ':clave'  => $claveHash
            ]);
            $mensaje = 'Usuario registrado con éxito.';
        }
    } else {
        $error = 'Por favor complete todos los campos obligatorios.';
    }
}

// Obtener lista de usuarios activos e inactivos
$stmtUsuarios = $pdo->query('SELECT id_usuario, nombre, correo, estado FROM usuarios ORDER BY id_usuario DESC');
$usuarios = $stmtUsuarios->fetchAll();

require_once '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Gestión de Usuarios</h2>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCrearUsuario">
        + Registrar Nuevo Usuario
    </button>
</div>

<?php if ($mensaje): ?><div class="alert alert-success"><?= htmlspecialchars($mensaje) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<!-- Tabla de Usuarios -->
<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo Electrónico</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($usuarios as $u): ?>
                <tr>
                    <td><?= $u['id_usuario'] ?></td>
                    <td><strong><?= htmlspecialchars($u['nombre']) ?></strong></td>
                    <td><?= htmlspecialchars($u['correo']) ?></td>
                    <td>
                        <?php if ($u['estado'] === 'activo'): ?>
                            <span class="badge bg-success">Activo</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Inactivo</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($u['id_usuario'] != $_SESSION['usuario_id']): ?>
                            <a href="usuario_eliminar.php?id=<?= $u['id_usuario'] ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('¿Seguro que deseas desactivar/borrar este usuario?')">
                               Desactivar/Borrar
                            </a>
                        <?php else: ?>
                            <span class="text-muted small">Sesión Actual</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal para Crear Usuario -->
<div class="modal fade" id="modalCrearUsuario" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" class="needs-validation" novalidate>
        <input type="hidden" name="accion" value="crear">
        <div class="modal-header">
          <h5 class="modal-title">Registrar Nuevo Usuario</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Nombre Completo</label>
            <input type="text" name="nombre" class="form-control" required>
            <div class="invalid-feedback">Ingrese el nombre del usuario.</div>
          </div>
          <div class="mb-3">
            <label class="form-label">Correo Electrónico (Gmail u otro)</label>
            <input type="email" name="correo" class="form-control" required>
            <div class="invalid-feedback">Ingrese un correo válido.</div>
          </div>
          <div class="mb-3">
            <label class="form-label">Contraseña</label>
            <input type="password" name="clave" class="form-control" minlength="4" required>
            <div class="invalid-feedback">Ingrese una contraseña válida.</div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-success">Guardar Usuario</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>
