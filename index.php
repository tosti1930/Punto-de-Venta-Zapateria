<?php
// Archivo: index.php
session_start();
require_once 'config/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $error = "Por favor, completa todos los campos.";
    } else {
        // Buscar usuario en la BD incluyendo el nombre del rol
        $sql = "SELECT u.id_usuario, u.nombre_completo, u.password, r.nombre_rol 
                FROM usuarios u 
                JOIN roles r ON u.id_rol = r.id_rol 
                WHERE u.username = :user LIMIT 1";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':user' => $username]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verificar si existe el usuario y si la contraseña coincide
        if ($usuario && password_verify($password, $usuario['password'])) {
            // ¡Login Exitoso! Guardamos datos en sesión
            $_SESSION['id_usuario'] = $usuario['id_usuario'];
            $_SESSION['nombre'] = $usuario['nombre_completo'];
            $_SESSION['rol'] = $usuario['nombre_rol'];

            // Redireccionar según el rol
            if ($usuario['nombre_rol'] == 'Admin') {
                header("Location: views/admin/dashboard.php");
            } else {
                header("Location: views/cajero/ventas.php"); // O el dashboard del cajero
            }
            exit;
        } else {
            $error = "Usuario o contraseña incorrectos.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f2f5;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            background: white;
        }
        .btn-coppel {
            background-color: #2D68C4; /* Azul similar al corporativo */
            color: white;
            font-weight: bold;
        }
        .btn-coppel:hover {
            background-color: #23529e;
            color: white;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="text-center mb-4">
            <h3 class="fw-bold">Punto de Venta ZEBBESHOES</h3>
            <p class="text-muted">Ingresa tus credenciales</p>
        </div>

        <?php if(!empty($error)): ?>
            <div class="alert alert-danger text-center p-2" role="alert">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
            <div class="mb-3">
                <label for="username" class="form-label">Usuario</label>
                <input type="text" class="form-control" id="username" name="username" placeholder="Ej: admin" required autofocus>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="********" required>
            </div>
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-coppel btn-lg">Login</button>
            </div>
        </form>
        
        <div class="mt-4 text-center">
            <small class="text-muted">Sistema v1.0 &copy; 2025</small>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>