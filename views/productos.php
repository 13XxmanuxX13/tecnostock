<?php
// views/productos.php - Catálogo de productos y alerta de stock bajo con filtro en tiempo real
require_once '../includes/auth.php';
require_once '../config/conexion.php';
require_once '../includes/header.php';

$busqueda = trim($_GET['b'] ?? '');

if ($busqueda !== '') {
    $stmt = $pdo->prepare('SELECT p.*, c.nombre AS categoria 
                           FROM productos p 
                           JOIN categorias c ON p.id_categoria = c.id_categoria 
                           WHERE (p.nombre LIKE :b OR p.codigo LIKE :b) AND p.estado = "activo"
                           ORDER BY p.id_producto DESC');
    $stmt->execute([':b' => "%$busqueda%"]);
} else {
    $stmt = $pdo->query('SELECT p.*, c.nombre AS categoria 
                         FROM productos p 
                         JOIN categorias c ON p.id_categoria = c.id_categoria 
                         WHERE p.estado = "activo" 
                         ORDER BY p.id_producto DESC');
}
$productos = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Catálogo de Productos</h2>
    <a href="producto_form.php" class="btn btn-success">+ Nuevo Producto</a>
</div>

<!-- Barra de búsqueda y filtro dinámico en tiempo real -->
<div class="card shadow-sm mb-4">
    <div class="card-body bg-light">
        <form method="GET" action="productos.php" id="formBuscar" onsubmit="return false;">
            <div class="row g-2 align-items-center">
                <div class="col-md-9">
                    <div class="input-group">
                        <span class="input-group-text bg-white text-muted">🔍</span>
                        <input type="text" 
                               id="inputFiltro" 
                               name="b" 
                               class="form-control" 
                               placeholder="Filtrar por código o nombre del producto en tiempo real..." 
                               value="<?= htmlspecialchars($busqueda) ?>"
                               autocomplete="off">
                        <button type="button" id="btnLimpiar" class="btn btn-outline-secondary" style="display: none;">Limpiar</button>
                    </div>
                </div>
                <div class="col-md-3 text-end">
                    <span id="contadorProductos" class="badge bg-primary fs-6">
                        <?= count($productos) ?> producto(s)
                    </span>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0" id="tablaProductos">
                <thead class="table-dark">
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Stock Actual</th>
                        <th>Stock Mín.</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tbodyProductos">
                <?php if (empty($productos)): ?>
                    <tr id="rowSinProductos">
                        <td colspan="7" class="text-center text-muted py-4">
                            No se encontraron productos registrados.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($productos as $p): ?>
                        <?php $stockBajo = $p['stock_actual'] < $p['stock_minimo']; ?>
                        <tr class="fila-producto <?= $stockBajo ? 'table-danger' : '' ?>" 
                            data-codigo="<?= strtolower(htmlspecialchars($p['codigo'])) ?>" 
                            data-nombre="<?= strtolower(htmlspecialchars($p['nombre'])) ?>">
                            <td><strong class="col-codigo"><?= htmlspecialchars($p['codigo']) ?></strong></td>
                            <td class="col-nombre"><?= htmlspecialchars($p['nombre']) ?></td>
                            <td><?= htmlspecialchars($p['categoria']) ?></td>
                            <td>$<?= number_format($p['precio'], 0) ?></td>
                            <td>
                                <strong><?= $p['stock_actual'] ?></strong>
                                <?php if ($stockBajo): ?>
                                    <span class="badge bg-danger ms-1">Stock Bajo</span>
                                <?php endif; ?>
                            </td>
                            <td><?= $p['stock_minimo'] ?></td>
                            <td>
                                <a href="producto_form.php?id=<?= $p['id_producto'] ?>" class="btn btn-sm btn-warning">Editar</a>
                                <a href="desactivar.php?id=<?= $p['id_producto'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Desactivar producto?')">Desactivar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <tr id="rowNoCoincidencias" style="display: none;">
                        <td colspan="7" class="text-center text-muted py-4">
                            ⚠️ No se encontraron productos que coincidan con la búsqueda.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputFiltro = document.getElementById('inputFiltro');
    const btnLimpiar = document.getElementById('btnLimpiar');
    const contadorProductos = document.getElementById('contadorProductos');
    const filas = document.querySelectorAll('.fila-producto');
    const rowNoCoincidencias = document.getElementById('rowNoCoincidencias');

    function aplicarFiltro() {
        const query = inputFiltro.value.trim().toLowerCase();
        let visibles = 0;

        if (query.length > 0) {
            btnLimpiar.style.display = 'block';
        } else {
            btnLimpiar.style.display = 'none';
        }

        filas.forEach(fila => {
            const codigo = fila.getAttribute('data-codigo') || '';
            const nombre = fila.getAttribute('data-nombre') || '';

            // Filtrar si el código O el nombre contienen el texto ingresado
            if (codigo.includes(query) || nombre.includes(query)) {
                fila.style.display = '';
                visibles++;
            } else {
                fila.style.display = 'none';
            }
        });

        if (rowNoCoincidencias) {
            rowNoCoincidencias.style.display = (visibles === 0 && filas.length > 0) ? '' : 'none';
        }

        if (contadorProductos) {
            contadorProductos.textContent = `${visibles} producto(s)`;
        }
    }

    // Filtrar dinámicamente con cada tecla que escribe el usuario
    inputFiltro.addEventListener('input', aplicarFiltro);

    // Botón para limpiar la búsqueda rápidamente
    if (btnLimpiar) {
        btnLimpiar.addEventListener('click', function () {
            inputFiltro.value = '';
            aplicarFiltro();
            inputFiltro.focus();
        });
    }

    // Aplicar filtro inicial si el input viene con valor
    if (inputFiltro.value.trim() !== '') {
        aplicarFiltro();
    }
});
</script>

<?php require_once '../includes/footer.php'; ?>
