<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$pagina_actual = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TecnoStock - Sistema de Inventario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>
<body>

<!-- Barra de navegación superior con menú desplegable a la izquierda -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm">
  <div class="container-fluid">
    
    <!-- Botón de apertura para la barra lateral desplegable (izquierda) -->
    <button class="btn btn-outline-light me-2 me-md-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" title="Abrir Menú Lateral">
      ☰ <span class="d-none d-sm-inline ms-1">Menú</span>
    </button>

    <!-- Marca / Logotipo TecnoStock -->
    <a class="navbar-brand fw-bold text-primary me-2 me-md-3" href="productos.php">
      📦 TecnoStock
    </a>

    <!-- Información de usuario y botón salir a la derecha -->
    <div class="d-flex align-items-center ms-auto">
      <span class="navbar-text me-3 text-light d-none d-md-inline">
        Hola, <strong><?= htmlspecialchars($_SESSION['usuario_nombre'] ?? 'Usuario') ?></strong>
      </span>
      <a href="logout.php" class="btn btn-outline-danger btn-sm">Cerrar Sesión</a>
    </div>

  </div>
</nav>

<!-- Panel Desplegable Lateral Izquierdo (Offcanvas Sidebar) -->
<div class="offcanvas offcanvas-start bg-dark text-white" tabindex="-1" id="sidebarMenu" aria-labelledby="sidebarMenuLabel">
  <div class="offcanvas-header border-bottom border-secondary">
    <h5 class="offcanvas-title fw-bold text-primary" id="sidebarMenuLabel">📦 TecnoStock</h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body d-flex flex-column justify-content-between">
    <div>
      <p class="text-muted small text-uppercase fw-bold mb-3">Módulos del Sistema</p>
      <div class="list-group list-group-flush">
        <a href="productos.php" class="list-group-item list-group-item-action bg-dark text-white border-0 rounded mb-2 py-2 fs-5 <?= ($pagina_actual == 'productos.php' || $pagina_actual == 'producto_form.php') ? 'active fw-bold bg-primary text-white' : '' ?>">
          📦 Productos
        </a>
        <a href="movimientos.php" class="list-group-item list-group-item-action bg-dark text-white border-0 rounded mb-2 py-2 fs-5 <?= ($pagina_actual == 'movimientos.php') ? 'active fw-bold bg-primary text-white' : '' ?>">
          🔄 Movimientos
        </a>
        <a href="usuarios.php" class="list-group-item list-group-item-action bg-dark text-white border-0 rounded mb-2 py-2 fs-5 <?= ($pagina_actual == 'usuarios.php') ? 'active fw-bold bg-primary text-white' : '' ?>">
          👥 Usuarios
        </a>
      </div>
    </div>
    <div class="border-top border-secondary pt-3">
      <div class="d-flex align-items-center mb-3">
        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px; font-size: 1.2rem;">
          👤
        </div>
        <div>
          <div class="fw-bold"><?= htmlspecialchars($_SESSION['usuario_nombre'] ?? 'Usuario') ?></div>
          <small class="text-success">● En línea</small>
        </div>
      </div>
      <a href="logout.php" class="btn btn-outline-danger w-100">Cerrar Sesión</a>
    </div>
  </div>
</div>

<div class="container mb-5">
