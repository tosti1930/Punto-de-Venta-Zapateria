<?php
// views/cajero/abonos.php
session_start();
if (!isset($_SESSION['rol'])) { header("Location: ../../index.php"); exit; }
require_once '../../config/db.php';

// Búsqueda simple de clientes (si se envió el formulario)
$cliente_selec = null;
if (isset($_GET['buscar'])) {
    $busqueda = $_GET['buscar'];
    // Busca por nombre o ID
    $sql = "SELECT * FROM clientes WHERE nombre LIKE ? OR id_cliente = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(["%$busqueda%", $busqueda]);
    $resultados = $stmt->fetchAll();
}

// Si se seleccionó un cliente específico para abonar
if (isset($_GET['id_cliente'])) {
    $stmt = $pdo->prepare("SELECT * FROM clientes WHERE id_cliente = ?");
    $stmt->execute([$_GET['id_cliente']]);
    $cliente_selec = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Caja de Abonos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="ventas.php"><i class="fas fa-arrow-left"></i> Ir a Ventas</a>
            <span class="text-white">Módulo de Abonos y Pagos</span>
        </div>
    </nav>
        <style>
        .container-fluid {
            background-color: #2D68C4; /* Azul estilo Coppel/Corporativo */
        }
    </style>

    <div class="container">
        
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" class="row g-2">
                    <div class="col-md-10">
                        <input type="text" name="buscar" class="form-control" placeholder="Buscar cliente por nombre..." value="<?php echo $_GET['buscar'] ?? ''; ?>" autofocus>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i> Buscar</button>
                    </div>
                </form>

                <?php if (isset($resultados)): ?>
                    <div class="list-group mt-3">
                        <?php foreach($resultados as $r): ?>
                            <a href="abonos.php?id_cliente=<?php echo $r['id_cliente']; ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                <div>
                                    <strong><?php echo $r['nombre']; ?></strong>
                                    <br><small class="text-muted">ID: <?php echo $r['id_cliente']; ?></small>
                                </div>
                                <span class="badge bg-danger rounded-pill">Deuda: $<?php echo number_format($r['saldo_actual'], 2); ?></span>
                            </a>
                        <?php endforeach; ?>
                        <?php if(count($resultados)==0) echo "<p class='text-muted mt-2'>No se encontraron clientes.</p>"; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($cliente_selec): ?>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow border-primary">
                    <div class="card-header bg-primary text-white text-center">
                        <h4 class="mb-0">Registrar Pago</h4>
                    </div>
                    <div class="card-body text-center">
                        <h5 class="text-muted">Cliente:</h5>
                        <h3><?php echo $cliente_selec['nombre']; ?></h3>
                        <hr>
                        
                        <div class="row mb-3">
                            <div class="col-6">
                                <small>Saldo Actual (Deuda)</small>
                                <h2 class="text-danger fw-bold">$<?php echo number_format($cliente_selec['saldo_actual'], 2); ?></h2>
                            </div>
                            <div class="col-6">
                                <small>Límite de Crédito</small>
                                <h4 class="text-secondary">$<?php echo number_format($cliente_selec['limite_credito'], 2); ?></h4>
                            </div>
                        </div>

                        <div class="mb-3 text-start">
                            <label class="form-label fw-bold">Monto a Abonar ($)</label>
                            <input type="number" id="monto" class="form-control form-control-lg" step="0.50" placeholder="0.00">
                        </div>

                        <div class="d-grid gap-2">
                            <button class="btn btn-success btn-lg" onclick="procesarAbono(<?php echo $cliente_selec['id_cliente']; ?>)">
                                <i class="fas fa-check-circle me-2"></i> CONFIRMAR ABONO
                            </button>
                            <a href="abonos.php" class="btn btn-outline-secondary">Cancelar</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

    </div>

    <script>
    function procesarAbono(idCliente) {
        let monto = document.getElementById('monto').value;
        
        if(monto <= 0 || monto == '') {
            alert("Ingresa un monto válido");
            return;
        }

        if(!confirm("¿Confirmar abono de $" + monto + "?")) return;

        fetch('../../controllers/guardar_abono.php', {
            method: 'POST',
            body: JSON.stringify({ id_cliente: idCliente, monto: monto }),
            headers: { 'Content-Type': 'application/json' }
        })
        .then(res => res.json())
        .then(data => {
            if(data.status == 'success') {
                // Abrir ticket de abono
                let urlTicket = 'ticket_abono.php?id=' + data.id_abono;
                window.open(urlTicket, 'TicketAbono', 'width=400,height=600');
                
                // Recargar página
                alert("¡Abono registrado! Nuevo saldo: $" + data.nuevo_saldo);
                window.location.href = 'abonos.php'; 
            } else {
                alert("Error: " + data.message);
            }
        });
    }
    </script>
</body>
</html>