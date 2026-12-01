# Sistema de Inventario TecnoStock (v2.0)

Sistema web ligero para gestión de inventarios con PHP 8 (PDO), MySQL y Bootstrap 5.

## Estructura del Proyecto
- `assets/`: Estilos CSS y validaciones JS.
- `config/`: Conexión segura PDO a MySQL (`conexion.php`).
- `database/`: Script SQL relacional (`tecnostock_db.sql`).
- `includes/`: Componentes reutilizables (`header.php`, `footer.php`, `auth.php`).
- `views/`: Vistas del sistema (`login.php`, `productos.php`, `movimientos.php`, `usuarios.php`, etc.).

## Instalación en XAMPP
1. Copiar esta carpeta en `C:\xampp\htdocs\tecnostock`.
2. Importar `database/tecnostock_db.sql` en phpMyAdmin.
3. Iniciar Apache y MySQL en XAMPP.
4. Abrir en el navegador: `http://localhost/tecnostock/`.
