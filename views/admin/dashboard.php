<?php echo "Bienvenido Administrador"; ?>

<?php
// views/admin/dashboard.php
session_start();

// 1. SEGURIDAD: Verificar si el usuario está logueado y es Admin
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'Admin') {
    header("Location: ../../index.php");
    exit;
}

require_once '../../config/db.php';

// 2. CONSULTAS RÁPIDAS PARA EL DASHBOARD
// Total de ventas de hoy
$stmt = $pdo->query("SELECT SUM(total) as total_hoy FROM ventas WHERE DATE(fecha) = CURDATE()");
$ventas_hoy = $stmt->fetch()['total_hoy'] ?? 0;

// Total de Clientes
$stmt = $pdo->query("SELECT COUNT(*) as total FROM clientes");
$total_clientes = $stmt->fetch()['total'];

// Productos con stock bajo (menos de 5 unidades)
$stmt = $pdo->query("SELECT COUNT(*) as bajos FROM productos WHERE stock < 5");
$stock_bajo = $stmt->fetch()['bajos'];

// Cuentas por cobrar (Suma de saldos de clientes)
$stmt = $pdo->query("SELECT SUM(saldo_actual) as deuda_total FROM clientes");
$deuda_total = $stmt->fetch()['deuda_total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .navbar-custom {
            background-color: #2D68C4; /* Azul estilo Coppel/Corporativo */
        }
        .card-icon {
            font-size: 3rem;
            opacity: 0.3;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            transition: 0.3s;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#"><i class="fas fa-store me-2"></i>ZEBBESHOES</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="dashboard.php">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="usuarios.php">Usuarios</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="productos.php">Productos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="cyc.php">Clientes y Créditos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="reportes.php">Reportes</a>
                    </li>
                </ul>
                <div class="d-flex text-white align-items-center">
                    <span class="me-3"><i class="fas fa-user-circle me-1"></i> <?php echo $_SESSION['nombre']; ?></span>
                    <a href="../../logout.php" class="btn btn-outline-light btn-sm">Salir</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2 class="mb-4">Panel de Control</h2>

        <div class="row g-4">
            
            <div class="col-md-3">
                <div class="card text-white bg-success h-100 card-hover">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Ventas de Hoy</h6>
                            <h3 class="fw-bold">$ <?php echo number_format($ventas_hoy, 2); ?></h3>
                        </div>
                        <i class="fas fa-cash-register card-icon"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-white bg-warning h-100 card-hover">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-dark">Por Cobrar (Créditos)</h6>
                            <h3 class="fw-bold text-dark">$ <?php echo number_format($deuda_total, 2); ?></h3>
                        </div>
                        <i class="fas fa-hand-holding-usd card-icon text-dark"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-white bg-info h-100 card-hover">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Clientes Registrados</h6>
                            <h3 class="fw-bold"><?php echo $total_clientes; ?></h3>
                        </div>
                        <i class="fas fa-users card-icon"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-white bg-danger h-100 card-hover">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Stock Bajo</h6>
                            <h3 class="fw-bold"><?php echo $stock_bajo; ?> Prod.</h3>
                        </div>
                        <i class="fas fa-exclamation-triangle card-icon"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-white fw-bold">
                        <i class="fas fa-chart-line me-1"></i> Actividad Reciente
                    </div>
                    <div class="card-body">
                        <p class="text-muted text-center py-5">Aquí mostraremos la tabla de las últimas 10 ventas realizadas...</p>
                        </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-white fw-bold">
                        Accesos Rápidos
                    </div>
                    <div class="card-body d-grid gap-2">
                        <button class="btn btn-primary" onclick="window.location.href='productos.php'"><i class="fas fa-plus me-2"></i> Nuevo Producto</button> 
                        <button class="btn btn-outline-dark"onclick="window.location.href='cyc.php'"><i class="fas fa-user-plus me-2"></i> Registrar Cliente</button>
                        <button class="btn btn-outline-secondary"><i class="fas fa-file-invoice me-2"></i> Corte de Caja</button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>