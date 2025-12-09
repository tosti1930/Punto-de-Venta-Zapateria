<?php
// controllers/guardar_abono.php
session_start();
require_once '../config/db.php';
header('Content-Type: application/json');

// Recibir datos JSON
$input = json_decode(file_get_contents('php://input'), true);
$id_cliente = $input['id_cliente'];
$monto = floatval($input['monto']);
$id_usuario = $_SESSION['id_usuario'];

if ($monto <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'El monto debe ser mayor a 0']);
    exit;
}

try {
    $pdo->beginTransaction();

    // 1. Obtener deuda actual
    $stmt = $pdo->prepare("SELECT saldo_actual FROM clientes WHERE id_cliente = ?");
    $stmt->execute([$id_cliente]);
    $cliente = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$cliente) {
        throw new Exception("Cliente no encontrado");
    }

    if ($monto > $cliente['saldo_actual']) {
        throw new Exception("El abono ($$monto) no puede ser mayor a la deuda ($" . $cliente['saldo_actual'] . ")");
    }

    // 2. Insertar el registro del abono
    $sql_abono = "INSERT INTO abonos (id_cliente, id_venta, monto_abonado, fecha_abono) VALUES (?, NULL, ?, NOW())";
    // Nota: id_venta es NULL porque es un abono general a la cuenta, no a una venta específica (estilo Coppel)
    $stmt = $pdo->prepare($sql_abono);
    $stmt->execute([$id_cliente, $monto]);
    $id_abono = $pdo->lastInsertId();

    // 3. Actualizar el saldo del cliente (Restar deuda)
    $nuevo_saldo = $cliente['saldo_actual'] - $monto;
    $stmt = $pdo->prepare("UPDATE clientes SET saldo_actual = ? WHERE id_cliente = ?");
    $stmt->execute([$nuevo_saldo, $id_cliente]);

    $pdo->commit();
    echo json_encode([
        'status' => 'success', 
        'id_abono' => $id_abono,
        'nuevo_saldo' => $nuevo_saldo
    ]);

} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>