<?php
// views/cajero/ticket_abono.php
require_once '../../config/db.php';
$id_abono = $_GET['id'];

// Obtener datos del abono y del cliente
$sql = "SELECT a.*, c.nombre, c.saldo_actual 
        FROM abonos a 
        JOIN clientes c ON a.id_cliente = c.id_cliente 
        WHERE a.id_abono = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id_abono]);
$dato = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$dato) die("Abono no encontrado");

// Calculamos el saldo anterior (Saldo actual + lo que acaba de pagar)
$saldo_anterior = $dato['saldo_actual'] + $dato['monto_abonado'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recibo de Pago #<?php echo $id_abono; ?></title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 58mm;
            margin: 0; padding: 5px;
            font-size: 12px;
        }
        .center { text-align: center; }
        .linea { border-top: 1px dashed #000; margin: 10px 0; }
        .flex { display: flex; justify-content: space-between; }
        .bold { font-weight: bold; }
        .grande { font-size: 16px; }
    </style>
</head>
<body onload="window.print()">
    
    <div class="center">
        <h3>COMPROBANTE DE PAGO</h3>
        <p>ZAPATERÍA POS</p>
    </div>
    
    <div class="linea"></div>
    
    <p>
        <strong>Folio Abono:</strong> #<?php echo $id_abono; ?><br>
        <strong>Fecha:</strong> <?php echo $dato['fecha_abono']; ?><br>
        <strong>Cliente:</strong> <?php echo $dato['nombre']; ?>
    </p>

    <div class="linea"></div>

    <div class="flex">
        <span>Saldo Anterior:</span>
        <span>$<?php echo number_format($saldo_anterior, 2); ?></span>
    </div>
    
    <div class="flex bold grande" style="margin: 10px 0;">
        <span>ABONO:</span>
        <span>$<?php echo number_format($dato['monto_abonado'], 2); ?></span>
    </div>

    <div class="flex">
        <span>Nuevo Saldo:</span>
        <span>$<?php echo number_format($dato['saldo_actual'], 2); ?></span>
    </div>

    <div class="linea"></div>

    <div class="center">
        <p>¡Gracias por su pago!</p>
        <p style="font-size: 10px;">Conserve este ticket para cualquier aclaración sobre su estado de cuenta.</p>
    </div>

</body>
</html>