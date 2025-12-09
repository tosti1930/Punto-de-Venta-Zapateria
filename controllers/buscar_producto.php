<?php
// controllers/buscar_producto.php
require_once '../config/db.php';

header('Content-Type: application/json');

if (isset($_POST['codigo'])) {
    $codigo = $_POST['codigo'];

    // Buscamos el producto por código de barras
    $stmt = $pdo->prepare("SELECT * FROM productos WHERE codigo_barras = ? LIMIT 1");
    $stmt->execute([$codigo]);
    $producto = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($producto) {
        if ($producto['stock'] > 0) {
            echo json_encode(['status' => 'success', 'data' => $producto]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Producto agotado (Stock 0)']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Producto no encontrado']);
    }
}
?>