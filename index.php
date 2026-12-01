<?php
// index.php - Redirección al módulo principal o login
session_start();
if (isset($_SESSION['usuario_id'])) {
    header('Location: views/productos.php');
} else {
    header('Location: views/login.php');
}
exit;
