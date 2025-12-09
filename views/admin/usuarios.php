<?php
// views/admin/usuarios.php
session_start();

// 1. SEGURIDAD: Solo Admin
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'Admin') {
    header("Location: ../../index.php");
    exit;
}

require_once '../../config/db.php';

$mensaje = "";
$tipo_mensaje = "";

// 2. LÓGICA: PROCESAR FORMULARIO DE ALTA (POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['accion']) && $_POST['accion'] == 'crear') {
    $nombre = trim($_POST['nombre']);
    $user = trim($_POST['username']);
    $pass = trim($_POST['password']);
    $rol = $_POST['rol'];

    if (empty($nombre) || empty($user) || empty($pass)) {
        $mensaje = "Todos los campos son obligatorios";
        $tipo_mensaje = "danger";
    } else {
        // Verificar si el usuario ya existe
        $stmt = $pdo->prepare("SELECT id_usuario FROM usuarios WHERE username = ?");
        $stmt->execute([$user]);
        
        if ($stmt->rowCount() > 0) {
            $mensaje = "El nombre de usuario '$user' ya existe.";
            $tipo_mensaje = "warning";
        } else {
            // Encriptar contraseña
            $pass_hash = password_hash($pass, PASSWORD_DEFAULT);
            
            $sql = "INSERT INTO usuarios (nombre_completo, username, password, id_rol) VALUES (?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            if ($stmt->execute([$nombre, $user, $pass_hash, $rol])) {
                $mensaje = "Usuario creado correctamente.";
                $tipo_mensaje = "success";
            } else {
                $mensaje = "Error al registrar en la BD.";
                $tipo_mensaje = "danger";
            }
        }
    }
}

// 3. LÓGICA: ELIMINAR USUARIO (GET)
if (isset($_GET['borrar'])) {
    $id_borrar = $_GET['borrar'];
    // Evitar que el admin se borre a sí mismo
    if ($id_borrar == $_SESSION['id_usuario']) {
        $mensaje = "No puedes eliminar tu propia cuenta mientras estás logueado.";
        $tipo_mensaje = "danger";
    } else {
        $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id_usuario = ?");
        $stmt->execute([$id_borrar]);
        $mensaje = "Usuario eliminado.";
        $tipo_mensaje = "success";
    }
}

// 4. CONSULTA: OBTENER TODOS LOS USUARIOS
// Usamos JOIN para traer el nombre del rol en lugar del número
$sql_listado = "SELECT u.id_usuario, u.nombre_completo, u.username, r.nombre_rol 
                FROM usuarios u 
                JOIN roles r ON u.id_rol = r.id_rol
                ORDER BY u.id_usuario ASC";
$usuarios = $pdo->query($sql_listado)->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php"><i class="fas fa-arrow-left me-2"></i> Volver al Dashboard</a>
            <span class="text-white">Gestión de Personal</span>
        </div>
    </nav>

    <div class="container">
        
        <?php if (!empty($mensaje)): ?>
            <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-dismissible fade show" role="alert">
                <?php echo $mensaje; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white">
                        <i class="fas fa-user-plus me-2"></i> Nuevo Usuario
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <input type="hidden" name="accion" value="crear">
                            
                            <div class="mb-3">
                                <label class="form-label">Nombre Completo</label>
                                <input type="text" name="nombre" class="form-control" placeholder="Ej: Juan Pérez" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Usuario (Login)</label>
                                <input type="text" name="username" class="form-control" placeholder="Ej: jperez" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Contraseña</label>
                                <input type="password" name="password" class="form-control" placeholder="******" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Rol</label>
                                <select name="rol" class="form-select">
                                    <option value="2">Cajero</option>
                                    <option value="1">Administrador</option>
                                </select>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Guardar Usuario</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <i class="fas fa-users me-2"></i> Lista de Empleados
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-striped table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Usuario</th>
                                    <th>Rol</th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($usuarios as $usr): ?>
                                <tr>
                                    <td><?php echo $usr['id_usuario']; ?></td>
                                    <td><?php echo $usr['nombre_completo']; ?></td>
                                    <td><span class="badge bg-secondary"><?php echo $usr['username']; ?></span></td>
                                    <td>
                                        <?php if ($usr['nombre_rol'] == 'Admin'): ?>
                                            <span class="badge bg-primary">Admin</span>
                                        <?php else: ?>
                                            <span class="badge bg-success">Cajero</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <a href="usuarios.php?borrar=<?php echo $usr['id_usuario']; ?>" 
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('¿Estás seguro de eliminar a este usuario?');">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>