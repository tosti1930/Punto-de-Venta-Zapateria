<?php
// views/admin/reportes.php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'Admin') {
    header("Location: ../../index.php"); exit;
}
require_once '../../config/db.php';

// FILTRO DE FECHAS (Por defecto: Hoy)
$fecha_inicio = $_GET['inicio'] ?? date('Y-m-d');
$fecha_fin = $_GET['fin'] ?? date('Y-m-d');

// Consulta de ventas filtradas
$sql = "SELECT v.*, u.username, c.nombre as cliente 
        FROM ventas v 
        LEFT JOIN usuarios u ON v.id_usuario = u.id_usuario
        LEFT JOIN clientes c ON v.id_cliente = c.id_cliente
        WHERE DATE(v.fecha) BETWEEN ? AND ? 
        ORDER BY v.id_venta DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$fecha_inicio, $fecha_fin]);
$ventas = $stmt->fetchAll();

// Totales para las tarjetas
$total_contado = 0;
$total_credito = 0;

foreach($ventas as $v) {
    if($v['tipo_pago'] == 'contado') $total_contado += $v['total'];
    if($v['tipo_pago'] == 'credito') $total_credito += $v['total'];
}
$total_general = $total_contado + $total_credito;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reportes de Venta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php"><i class="fas fa-arrow-left me-2"></i> Dashboard</a>
            <span class="text-white">Reportes Financieros</span>
        </div>
    </nav>

    <div class="container">
        
        <form class="row g-3 mb-4 bg-white p-3 shadow-sm rounded align-items-end">
            <div class="col-md-4">
                <label class="form-label">Fecha Inicio</label>
                <input type="date" name="inicio" class="form-control" value="<?php echo $fecha_inicio; ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Fecha Fin</label>
                <input type="date" name="fin" class="form-control" value="<?php echo $fecha_fin; ?>">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-dark w-100"><i class="fas fa-filter"></i> Filtrar</button>
            </div>
        </form>

        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-white bg-success">
                    <div class="card-body text-center">
                        <h6>VENTA CONTADO (Efectivo en Caja)</h6>
                        <h3>$<?php echo number_format($total_contado, 2); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-warning">
                    <div class="card-body text-center">
                        <h6 class="text-dark">VENTA CRÉDITO (Por Cobrar)</h6>
                        <h3 class="text-dark">$<?php echo number_format($total_credito, 2); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-primary">
                    <div class="card-body text-center">
                        <h6>VENTA TOTAL</h6>
                        <h3>$<?php echo number_format($total_general, 2); ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header">Detalle de Transacciones</div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Folio</th>
                            <th>Fecha</th>
                            <th>Cliente</th>
                            <th>Vendedor</th>
                            <th>Tipo</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($ventas as $v): ?>
                        <tr>
                            <td>#<?php echo $v['id_venta']; ?></td>
                            <td><?php echo $v['fecha']; ?></td>
                            <td><?php echo $v['cliente'] ?? 'Público General'; ?></td>
                            <td><?php echo $v['username']; ?></td>
                            <td>
                                <?php if($v['tipo_pago'] == 'credito'): ?>
                                    <span class="badge bg-warning text-dark">Crédito</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Contado</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end fw-bold">$<?php echo number_format($v['total'], 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(count($ventas) == 0): ?>
                            <tr><td colspan="6" class="text-center text-muted">No hay ventas en este rango de fechas.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</body>
</html>