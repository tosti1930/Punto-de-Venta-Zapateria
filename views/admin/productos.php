<?php
// views/admin/productos.php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'Admin') {
    header("Location: ../../index.php"); exit;
}
require_once '../../config/db.php';

// PROCESAR FORMULARIO (ALTA)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $codigo = $_POST['codigo'];
    $desc = $_POST['descripcion'];
    $p_contado = $_POST['p_contado'];
    $p_credito = $_POST['p_credito'];
    $stock = $_POST['stock'];

    $sql = "INSERT INTO productos (codigo_barras, descripcion, precio_contado, precio_credito, stock) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    try {
        $stmt->execute([$codigo, $desc, $p_contado, $p_credito, $stock]);
        $mensaje = "Producto agregado correctamente.";
    } catch (PDOException $e) {
        $mensaje = "Error: El código de barras ya existe.";
    }
}

// ELIMINAR
if (isset($_GET['borrar'])) {
    $stmt = $pdo->prepare("DELETE FROM productos WHERE id_producto = ?");
    $stmt->execute([$_GET['borrar']]);
}

// LISTADO
$productos = $pdo->query("SELECT * FROM productos ORDER BY id_producto DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos - Inventario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php"><i class="fas fa-arrow-left me-2"></i> Dashboard</a>
            <span class="text-white">Inventario y Precios</span>
        </div>
    </nav>

    <div class="container">
        <?php if(isset($mensaje)) echo "<div class='alert alert-info'>$mensaje</div>"; ?>
        
        <div class="row">
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white">Nuevo Producto</div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-2">
                                <label>Código de Barras</label>
                                <input type="text" name="codigo" class="form-control" required autofocus>
                            </div>
                            <div class="mb-2">
                                <label>Descripción</label>
                                <input type="text" name="descripcion" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label>Tallas</label>
                                <input type="text" name="tallas" class="form-control" placeholder="Ej: 22, 23, 24" required>
                            </div>
                            <div class="mb-2">
                                <label>Colores</label>
                                <input type="text" name="colores" class="form-control" placeholder="Ej: Rojo, Azul, Verde" required>
                            </div>
                            <div class="row">
                                <div class="col-6 mb-2">
                                    <label>P. Contado</label>
                                    <input type="number" step="0.50" name="p_contado" class="form-control" required>
                                </div>
                                <div class="col-6 mb-2">
                                    <label class="text-primary fw-bold">P. Crédito</label>
                                    <input type="number" step="0.50" name="p_credito" class="form-control" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label>Stock Inicial</label>
                                <input type="number" name="stock" class="form-control" value="10" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Guardar</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Código</th>
                                    <th>Descripción</th>
                                    <th>Contado</th>
                                    <th>Crédito</th>
                                    <th>Tallas</th>
                                    <th>Borrar</th>
                                    <th>Stock</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($productos as $p): ?>
                                <tr>
                                    <td><small><?php echo $p['codigo_barras']; ?></small></td>
                                    <td><?php echo $p['descripcion']; ?></td>
                                    <td>$<?php echo $p['precio_contado']; ?></td>
                                    <td class="text-primary fw-bold">$<?php echo $p['precio_credito']; ?></td>
                                    <td>
                                        <?php if($p['stock'] < 5): ?>
                                            <span class="badge bg-danger"><?php echo $p['stock']; ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-success"><?php echo $p['stock']; ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td><a href="productos.php?borrar=<?php echo $p['id_producto']; ?>" class="text-danger"><i class="fas fa-trash"></i></a></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>