<?php
// views/cajero/ticket.php
session_start();
require_once '../../config/db.php';

if (!isset($_GET['id'])) {
    echo "No se especificó una venta.";
    exit;
}

$id_venta = $_GET['id'];

// 1. Obtener datos de la cabecera (Venta, Cliente, Usuario)
$sql = "SELECT v.*, c.nombre as cliente, u.nombre_completo as vendedor 
        FROM ventas v 
        JOIN clientes c ON v.id_cliente = c.id_cliente
        JOIN usuarios u ON v.id_usuario = u.id_usuario
        WHERE v.id_venta = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id_venta]);
$venta = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$venta) {
    echo "Venta no encontrada.";
    exit;
}

// 2. Obtener los productos vendidos
$sql_det = "SELECT d.*, p.descripcion 
            FROM detalle_ventas d 
            JOIN productos p ON d.id_producto = p.id_producto 
            WHERE d.id_venta = ?";
$stmt_det = $pdo->prepare($sql_det);
$stmt_det->execute([$id_venta]);
$detalles = $stmt_det->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket #<?php echo $id_venta; ?></title>
    <style>
        /* Estilos para simular ticket (58mm o 80mm) */
        body {
            font-family: 'Courier New', Courier, monospace; /* Fuente tipo máquina */
            font-size: 12px;
            width: 58mm; /* Ancho estándar de impresora térmica pequeña */
            margin: 0;
            padding: 5px;
        }
        .centrado { text-align: center; }
        .linea { border-top: 1px dashed #000; margin: 5px 0; }
        .tabla-productos { width: 100%; border-collapse: collapse; }
        .tabla-productos td { padding: 2px 0; }
        .texto-derecha { text-align: right; }
        
        /* Ocultar botón de imprimir en el papel */
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<div class="centrado" style="margin-top: 20px;">
        <p>¡Gracias por su compra!<br>
        <?php if($venta['tipo_pago'] == 'credito'): ?>
            <strong>* CUENTA CON DEUDA PENDIENTE *</strong>
        <?php endif; ?>
        </p>

        <img src="https://quickchart.io/qr?text=Ticket-<?php echo $id_venta; ?>-Monto-<?php echo $venta['total']; ?>&size=120" alt="QR Code">
        
        <p style="font-size: 10px;">Escanee para validar garantía</p>
    </div>
    
    </body>
<body onload="window.print()"> <div class="centrado">
        <h3>ZAPATERÍA ZEBBESHOES</h3>
        <p>Sucursal Centro<br>
        RFC: XAXX010101000<br>
        Tel: 555-123-4567</p>
    </div>

    <div class="linea"></div>

    <p>
        <strong>Ticket:</strong> #<?php echo str_pad($venta['id_venta'], 6, "0", STR_PAD_LEFT); ?><br>
        <strong>Fecha:</strong> <?php echo $venta['fecha']; ?><br>
        <strong>Cajero:</strong> <?php echo $venta['vendedor']; ?><br>
        <strong>Cliente:</strong> <?php echo $venta['cliente']; ?>
    </p>

    <div class="linea"></div>

    <table class="tabla-productos">
        <thead>
            <tr>
                <th align="left">Cant.</th>
                <th align="left">Desc.</th>
                <th align="right">Importe</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($detalles as $d): ?>
            <tr>
                <td><?php echo $d['cantidad']; ?></td>
                <td><?php echo substr($d['descripcion'], 0, 15); ?>...</td> <td class="texto-derecha">$<?php echo number_format($d['subtotal'], 2); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="linea"></div>

    <table width="100%">
        <tr>
            <td align="right"><strong>TOTAL:</strong></td>
            <td align="right" style="font-size: 14px;"><strong>$<?php echo number_format($venta['total'], 2); ?></strong></td>
        </tr>
        <tr>
            <td align="right">Tipo Pago:</td>
            <td align="right"><?php echo strtoupper($venta['tipo_pago']); ?></td>
        </tr>
    </table>

    <div class="centrado" style="margin-top: 20px;">
        <p>¡Gracias por su compra!<br>
        <?php if($venta['tipo_pago'] == 'credito'): ?>
            <strong>* CUENTA CON DEUDA PENDIENTE *</strong>
        <?php endif; ?>
        </p>
    </div>

    <button class="no-print" onclick="window.print()" style="width:100%; padding:10px; margin-top:10px;">IMPRIMIR TICKET</button>

</body>
</html>