<?php
// views/admin/clientes.php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'Admin') {
    header("Location: ../../index.php"); exit;
}
require_once '../../config/db.php';

// ALTA DE CLIENTE
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $ine = $_POST['ine'];
    $limite = $_POST['limite'];

    $sql = "INSERT INTO clientes (nombre, ine_rfc, limite_credito, saldo_actual) VALUES (?, ?, ?, 0)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nombre, $ine, $limite]);
}

$clientes = $pdo->query("SELECT * FROM clientes ORDER BY nombre ASC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Clientes y Créditos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php"><i class="fas fa-arrow-left me-2"></i> Dashboard</a>
            <span class="text-white">Cartera de Clientes</span>
        </div>
    </nav>

    <div class="container">
        <div class="row mb-3">
            <div class="col-12">
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalCliente">
                    <i class="fas fa-user-plus"></i> Nuevo Cliente
                </button>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Cliente</th>
                            <th>INE / RFC</th>
                            <th>Límite de Crédito</th>
                            <th>Deuda Actual</th>
                            <th>Estado de Cuenta</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($clientes as $c): 
                            // Calcular porcentaje de deuda para la barra
                            $porcentaje = ($c['limite_credito'] > 0) ? ($c['saldo_actual'] / $c['limite_credito']) * 100 : 0;
                            $color_barra = ($porcentaje > 80) ? 'bg-danger' : 'bg-success';
                        ?>
                        <tr>
                            <td class="fw-bold"><?php echo $c['nombre']; ?></td>
                            <td><?php echo $c['ine_rfc']; ?></td>
                            <td>$<?php echo number_format($c['limite_credito'], 2); ?></td>
                            <td>
                                <div class="d-flex justify-content-between">
                                    <span>$<?php echo number_format($c['saldo_actual'], 2); ?></span>
                                    <small class="text-muted"><?php echo number_format($porcentaje, 0); ?>%</small>
                                </div>
                                <div class="progress" style="height: 5px;">
                                    <div class="progress-bar <?php echo $color_barra; ?>" style="width: <?php echo $porcentaje; ?>%"></div>
                                </div>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary">Ver Historial</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalCliente" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Registrar Cliente</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Nombre Completo</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>INE o RFC</label>
                            <input type="text" name="ine" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Límite de Crédito Autorizado ($)</label>
                            <input type="number" name="limite" class="form-control" value="5000" required>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted">Nota: El saldo inicial del cliente será $0.00</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>