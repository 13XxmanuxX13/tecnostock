<?php
// includes/auth.php - Verificación de sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../views/login.php');
    exit;
}
