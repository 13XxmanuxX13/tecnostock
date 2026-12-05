<?php
// views/producto_form.php - Crear y Editar Producto
require_once '../includes/auth.php';
require_once '../config/conexion.php';
require_once '../includes/header.php';

$id = (int)($_GET['id'] ?? 0);
$producto = ['codigo' => '', 'nombre' => '', 'descripcion' => '', 'precio' => '', 'stock_actual' => 0, 'stock_minimo' => 5, 'id_categoria' => ''];
$esEdicion = false;
$error = '';

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM productos WHERE id_producto = :id');
    $stmt->execute([':id' => $id]);
    $prodDb = $stmt->fetch();
    if ($prodDb) {
        $producto = $prodDb;
        $esEdicion = true;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo       = trim($_POST['codigo'] ?? '');
    $nombre       = trim($_POST['nombre'] ?? '');
    $descripcion  = trim($_POST['descripcion'] ?? '');
    $precio       = (int)round((float)($_POST['precio'] ?? 0));
    $stock_actual = (int)($_POST['stock_actual'] ?? 0);
    $stock_minimo = (int)($_POST['stock_minimo'] ?? 0);
    $id_categoria = (int)($_POST['id_categoria'] ?? 0);

    if (!empty($codigo) && !empty($nombre) && $precio >= 0 && $stock_actual >= 0 && $stock_minimo >= 0 && $id_categoria > 0) {
        try {
            if ($esEdicion) {
                $stmt = $pdo->prepare('UPDATE productos SET codigo = :c, nombre = :n, descripcion = :d, precio = :p, stock_actual = :sa, stock_minimo = :sm, id_categoria = :cat WHERE id_producto = :id');
                $stmt->execute([':c' => $codigo, ':n' => $nombre, ':d' => $descripcion, ':p' => $precio, ':sa' => $stock_actual, ':sm' => $stock_minimo, ':cat' => $id_categoria, ':id' => $id]);
            } else {
                $stmt = $pdo->prepare('INSERT INTO productos (codigo, nombre, descripcion, precio, stock_actual, stock_minimo, id_categoria, estado) VALUES (:c, :n, :d, :p, :sa, :sm, :cat, "activo")');
                $stmt->execute([':c' => $codigo, ':n' => $nombre, ':d' => $descripcion, ':p' => $precio, ':sa' => $stock_actual, ':sm' => $stock_minimo, ':cat' => $id_categoria]);
            }
            header('Location: productos.php');
            exit;
        } catch (PDOException $e) {
            $error = 'Error al guardar el producto. Verifique que el código no esté duplicado.';
        }
    } else {
        $error = 'Por favor verifique que los campos obligatorios y valores no sean negativos.';
    }
}

$categorias = $pdo->query('SELECT * FROM categorias WHERE estado = "activo"')->fetchAll();
?>

<h2><?= $esEdicion ? 'Editar Producto' : 'Nuevo Producto' ?></h2>

<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<form method="POST" class="needs-validation card p-4 shadow-sm mb-4" novalidate>
    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label">Código Único</label>
            <input type="text" name="codigo" class="form-control" value="<?= htmlspecialchars($producto['codigo']) ?>" required>
            <div class="invalid-feedback">Ingrese un código único.</div>
        </div>
        <div class="col-md-8 mb-3">
            <label class="form-label">Nombre del Producto</label>
            <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($producto['nombre']) ?>" required>
            <div class="invalid-feedback">Ingrese el nombre del producto.</div>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label">Descripción</label>
        <textarea name="descripcion" class="form-control" rows="2"><?= htmlspecialchars($producto['descripcion']) ?></textarea>
    </div>
    <div class="row">
        <div class="col-md-3 mb-3">
            <label class="form-label">Precio ($)</label>
            <input type="number" step="1" min="0" name="precio" class="form-control" value="<?= $producto['precio'] !== '' ? (int)round((float)$producto['precio']) : '' ?>" required>
            <div class="invalid-feedback">Ingrese un precio válido (>=0).</div>
        </div>
        <div class="col-md-3 mb-3">
            <label class="form-label">Stock Actual</label>
            <input type="number" min="0" name="stock_actual" class="form-control" value="<?= $producto['stock_actual'] ?>" required>
            <div class="invalid-feedback">Ingrese un stock válido (>=0).</div>
        </div>
        <div class="col-md-3 mb-3">
            <label class="form-label">Stock Mínimo</label>
            <input type="number" min="0" name="stock_minimo" class="form-control" value="<?= $producto['stock_minimo'] ?>" required>
            <div class="invalid-feedback">Ingrese el stock mínimo (>=0).</div>
        </div>
        <div class="col-md-3 mb-3">
            <label class="form-label">Categoría</label>
            <select name="id_categoria" class="form-select" required>
                <option value="">Seleccione...</option>
                <?php foreach ($categorias as $cat): ?>
                    <option value="<?= $cat['id_categoria'] ?>" <?= $producto['id_categoria'] == $cat['id_categoria'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <div class="invalid-feedback">Seleccione una categoría.</div>
        </div>
    </div>
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary"><?= $esEdicion ? 'Actualizar' : 'Guardar' ?></button>
        <a href="productos.php" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once '../includes/footer.php'; ?>
