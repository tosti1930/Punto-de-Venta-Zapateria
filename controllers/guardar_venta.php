<?php
// controllers/guardar_venta.php
session_start();
require_once '../config/db.php';
header('Content-Type: application/json');

// Recibir los datos JSON desde JavaScript
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(['status' => 'error', 'message' => 'Datos no válidos']);
    exit;
}

$id_cliente = $input['id_cliente'];
$tipo_pago = $input['tipo_pago']; // 'contado' o 'credito'
$productos = $input['productos']; // Array de productos
$id_usuario = $_SESSION['id_usuario'];

try {
    // INICIAR TRANSACCIÓN (Si algo falla, no se guarda nada)
    $pdo->beginTransaction();

    // 1. Calcular el total real desde el servidor (por seguridad)
    $total_venta = 0;
    
    // Primero validamos stock y precios
    foreach ($productos as $item) {
        $stmt = $pdo->prepare("SELECT * FROM productos WHERE id_producto = ?");
        $stmt->execute([$item['id']]);
        $prod_db = $stmt->fetch();

        if ($prod_db['stock'] < $item['cantidad']) {
            throw new Exception("Stock insuficiente para: " . $prod_db['descripcion']);
        }

        // Definir precio según tipo de pago (Lógica Coppel)
        $precio_real = ($tipo_pago == 'credito') ? $prod_db['precio_credito'] : $prod_db['precio_contado'];
        $subtotal = $precio_real * $item['cantidad'];
        $total_venta += $subtotal;
    }

    // 2. Si es crédito, verificar límite del cliente
    if ($tipo_pago == 'credito') {
        $stmt = $pdo->prepare("SELECT limite_credito, saldo_actual FROM clientes WHERE id_cliente = ?");
        $stmt->execute([$id_cliente]);
        $cliente = $stmt->fetch();

        if (($cliente['saldo_actual'] + $total_venta) > $cliente['limite_credito']) {
            throw new Exception("El cliente excede su límite de crédito.");
        }

        // Actualizar saldo del cliente
        $nuevo_saldo = $cliente['saldo_actual'] + $total_venta;
        $pdo->prepare("UPDATE clientes SET saldo_actual = ? WHERE id_cliente = ?")->execute([$nuevo_saldo, $id_cliente]);
    }

    // 3. Insertar la Venta (Cabecera)
    $sql_venta = "INSERT INTO ventas (id_cliente, id_usuario, tipo_pago, total, estado) VALUES (?, ?, ?, ?, 'pagado')";
    $stmt = $pdo->prepare($sql_venta);
    $stmt->execute([$id_cliente, $id_usuario, $tipo_pago, $total_venta]);
    $id_venta = $pdo->lastInsertId();

    // 4. Insertar Detalles y Restar Stock
    foreach ($productos as $item) {
        $stmt = $pdo->prepare("SELECT * FROM productos WHERE id_producto = ?");
        $stmt->execute([$item['id']]);
        $prod_db = $stmt->fetch();
        
        $precio_real = ($tipo_pago == 'credito') ? $prod_db['precio_credito'] : $prod_db['precio_contado'];
        $subtotal = $precio_real * $item['cantidad'];

        // Insertar detalle
        $sql_det = "INSERT INTO detalle_ventas (id_venta, id_producto, cantidad, precio_unitario, subtotal) VALUES (?, ?, ?, ?, ?)";
        $pdo->prepare($sql_det)->execute([$id_venta, $item['id'], $item['cantidad'], $precio_real, $subtotal]);

        // Restar Stock
        $nuevo_stock = $prod_db['stock'] - $item['cantidad'];
        $pdo->prepare("UPDATE productos SET stock = ? WHERE id_producto = ?")->execute([$nuevo_stock, $item['id']]);
    }

    // CONFIRMAR TRANSACCIÓN
    $pdo->commit();
    echo json_encode(['status' => 'success', 'message' => 'Venta realizada correctamente', 'id_venta' => $id_venta]);

} catch (Exception $e) {
    // Si hubo error, deshacer cambios
    $pdo->rollBack();
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>