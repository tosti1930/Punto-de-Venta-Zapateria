session_start();
// ... validación de usuario y contraseña ...

// Si es correcto:
$_SESSION['usuario_id'] = $user['id_usuario'];
$_SESSION['rol'] = $user['nombre_rol']; // 'Admin' o 'Cajero'

// Redirección basada en rol
if ($_SESSION['rol'] == 'Admin') {
    header("Location: views/admin/dashboard.php");
} else {
    header("Location: views/cajero/ventas.php");
}