<?php
// views/movimientos.php - Registro de Entradas y Salidas
require_once '../includes/auth.php';
require_once '../config/conexion.php';
require_once '../includes/header.php';

$mensaje = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_producto = (int)($_POST['id_producto'] ?? 0);
    $tipo        = $_POST['tipo'] ?? '';
    $cantidad    = (int)($_POST['cantidad'] ?? 0);
    $observation = trim($_POST['observacion'] ?? '');
    $id_usuario  = $_SESSION['usuario_id'];

    if ($id_producto > 0 && $cantidad > 0 && in_array($tipo, ['Entrada', 'Salida'])) {
        try {
            $pdo->beginTransaction();

            $stmtProd = $pdo->prepare('SELECT stock_actual FROM productos WHERE id_producto = :id FOR UPDATE');
            $stmtProd->execute([':id' => $id_producto]);
            $producto = $stmtProd->fetch();

            if (!$producto) {
                throw new Exception('El producto seleccionado no existe.');
            }

            if ($tipo === 'Salida' && $cantidad > $producto['stock_actual']) {
                throw new Exception('Operación rechazada: La cantidad a retirar supera el stock disponible.');
            }

            $stmtMov = $pdo->prepare('INSERT INTO movimientos (fecha_hora, tipo, cantidad, observacion, id_producto, id_usuario) 
                                       VALUES (NOW(), :tipo, :cantidad, :obs, :id_prod, :id_user)');
            $stmtMov->execute([
                ':tipo'    => $tipo,
                ':cantidad'=> $cantidad,
                ':obs'     => $observation,
                ':id_prod' => $id_producto,
                ':id_user' => $id_usuario
            ]);

            $operador = ($tipo === 'Entrada') ? '+' : '-';
            $stmtUpdate = $pdo->prepare("UPDATE productos SET stock_actual = stock_actual $operador :cantidad WHERE id_producto = :id");
            $stmtUpdate->execute([':cantidad' => $cantidad, ':id' => $id_producto]);

            $pdo->commit();
            $mensaje = 'Movimiento registrado correctamente.';
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = $e->getMessage();
        }
    } else {
        $error = 'Por favor ingrese valores válidos en el formulario.';
    }
}

$productosActivos = $pdo->query('SELECT id_producto, codigo, nombre, stock_actual FROM productos WHERE estado = "activo"')->fetchAll();
?>

<h2>Registrar Movimiento de Inventario</h2>

<?php if ($mensaje): ?><div class="alert alert-success"><?= htmlspecialchars($mensaje) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<form method="POST" class="needs-validation card p-4 shadow-sm mb-4" novalidate>
    <div class="mb-3">
        <label class="form-label">Producto</label>
        <select name="id_producto" class="form-select" required>
            <option value="">Seleccione un producto...</option>
            <?php foreach ($productosActivos as $p): ?>
                <option value="<?= $p['id_producto'] ?>">
                    [<?= htmlspecialchars($p['codigo']) ?>] <?= htmlspecialchars($p['nombre']) ?> (Stock actual: <?= $p['stock_actual'] ?>)
                </option>
            <?php endforeach; ?>
        </select>
        <div class="invalid-feedback">Seleccione un producto.</div>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Tipo de Movimiento</label>
            <select name="tipo" class="form-select" required>
                <option value="Entrada">Entrada (+)</option>
                <option value="Salida">Salida (-)</option>
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Cantidad</label>
            <input type="number" name="cantidad" class="form-control" min="1" required>
            <div class="invalid-feedback">Ingrese una cantidad mayor a cero.</div>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label">Observación</label>
        <textarea name="observacion" class="form-control" rows="2"></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Guardar Movimiento</button>
</form>

<?php require_once '../includes/footer.php'; ?>
