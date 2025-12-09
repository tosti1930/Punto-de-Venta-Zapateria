<?php echo "Bienvenido Cajero"; ?>

<?php
// views/cajero/ventas.php
session_start();

// 1. SEGURIDAD
if (!isset($_SESSION['rol'])) {
    header("Location: ../../index.php");
    exit;
}
require_once '../../config/db.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Punto de Venta - Cajero</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        body { background-color: #f4f6f9; }
        .total-display {
            background-color: #000;
            color: #0f0; /* Verde estilo terminal antiguo o led */
            font-family: 'Courier New', Courier, monospace;
            font-size: 2.5rem;
            text-align: right;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .product-search { height: 50px; font-size: 1.2rem; }
        .cliente-card {
            background-color: #fff3cd; /* Amarillo tenue para resaltar cliente */
            border: 1px solid #ffecb5;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark bg-dark mb-3">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1"><i class="fas fa-cash-register me-2"></i>Caja 01</span>
            <span class="text-white">
                Cajero: <strong><?php echo $_SESSION['nombre']; ?></strong>
                <div>
            <a href="abonos.php" class="btn btn-warning btn-sm me-2 fw-bold text-dark">
                <i class="fas fa-hand-holding-usd"></i> RECIBIR ABONOS
            </a>
                <a href="../../logout.php" class="btn btn-sm btn-danger ms-3">Cerrar Caja</a>
            </span>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            
            <div class="col-md-8">
                <div class="card shadow-sm mb-3">
                    <div class="card-body">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-barcode"></i></span>
                            <input type="text" id="codigo" class="form-control product-search" placeholder="Escanear código de barras o escribir nombre..." autofocus>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm" style="min-height: 500px;">
                    <div class="card-body p-0">
                        <table class="table table-striped table-hover mb-0">
                            <thead class="table-primary">
                                <tr>
                                    <th>Descripción</th>
                                    <th width="15%">Precio</th>
                                    <th width="15%">Cant.</th>
                                    <th width="15%">Subtotal</th>
                                    <th width="5%"></th>
                                </tr>
                            </thead>
                            <tbody id="lista-productos">
                                </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                
                <div class="total-display">
                    $<span id="total-pagar">0.00</span>
                </div>

                <div class="card cliente-card mb-3">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-user me-2"></i>Cliente</h5>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0 fw-bold" id="nombre-cliente">Público General</h6>
                                <small class="text-muted" id="info-credito">Venta de Contado</small>
                            </div>
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalClientes">
                                <i class="fas fa-search"></i> Cambiar
                            </button>
                        </div>
                        <input type="hidden" id="id_cliente" value="1"> </div>
                </div>

                <div id="zona-impresion" class="mb-3"></div>
                <div class="d-grid gap-2" id="botones-venta">
                    <button class="btn btn-success btn-lg py-3 fw-bold" onclick="abrirCobro()">
                        <i class="fas fa-money-bill-wave me-2"></i> COBRAR
                    </button>
                    <button class="btn btn-danger" onclick="cancelarVenta()">
                        <i class="fas fa-trash me-2"></i> Cancelar Venta
                    </button>
                </div>

                <div class="card mt-3">
                    <div class="card-header bg-light">Detalle</div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Artículos:</span> <strong id="cant-articulos">0</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Impuestos:</span> <strong>Incluidos</strong>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalClientes" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Buscar Cliente (Para Crédito)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="text" class="form-control mb-3" placeholder="Nombre o RFC..." id="buscar-cliente-input">
                    <div class="list-group" id="resultados-clientes">
                        <a href="#" class="list-group-item list-group-item-action active" onclick="seleccionarCliente(1, 'Público General', 0)">
                            Público General (Solo Contado)
                        </a>
                        </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Array para guardar los productos en memoria antes de vender
        let carrito = []; 
        let totalVenta = 0;

        // 1. BUSCAR PRODUCTO
        $('#codigo').on('keypress', function(e) {
            if(e.which == 13) {
                let codigo = $(this).val();
                if(codigo != '') {
                    $.ajax({
                        url: '../../controllers/buscar_producto.php',
                        type: 'POST',
                        data: { codigo: codigo },
                        success: function(response) {
                            if(response.status == 'success') {
                                agregarAlCarrito(response.data);
                                $('#codigo').val(''); // Limpiar input
                            } else {
                                alert(response.message);
                                $('#codigo').val('');
                            }
                        }
                    });
                }
            }
        });

        // 2. AGREGAR AL CARRITO (Visual y Lógico)
        function agregarAlCarrito(prod) {
            // Verificar si ya está en el carrito
            let existe = carrito.find(p => p.id == prod.id_producto);
            if(existe) {
                existe.cantidad++;
            } else {
                carrito.push({
                    id: prod.id_producto,
                    nombre: prod.descripcion,
                    precio_contado: parseFloat(prod.precio_contado),
                    precio_credito: parseFloat(prod.precio_credito),
                    cantidad: 1
                });
            }
            renderizarTabla();
        }

        // 3. RENDERIZAR TABLA (Considera si es crédito o contado)
        function renderizarTabla() {
            $('#lista-productos').empty();
            totalVenta = 0;
            
            // Detectar si es crédito para mostrar el precio correcto
            let esCredito = $('#id_cliente').val() != '1'; 

            carrito.forEach((prod, index) => {
                let precio = esCredito ? prod.precio_credito : prod.precio_contado;
                let subtotal = precio * prod.cantidad;
                totalVenta += subtotal;

                let html = `
                    <tr>
                        <td>${prod.nombre}</td>
                        <td>$${precio.toFixed(2)} ${esCredito ? '<span class="badge bg-warning text-dark">C</span>' : ''}</td>
                        <td>${prod.cantidad}</td>
                        <td class="fw-bold">$${subtotal.toFixed(2)}</td>
                        <td><button class="btn btn-danger btn-sm" onclick="eliminarDelCarrito(${index})"><i class="fas fa-times"></i></button></td>
                    </tr>
                `;
                $('#lista-productos').append(html);
            });

            $('#total-pagar').text(totalVenta.toFixed(2));
            $('#cant-articulos').text(carrito.length);
        }

        // 4. ELIMINAR ITEM
        function eliminarDelCarrito(index) {
            carrito.splice(index, 1);
            renderizarTabla();
        }

        // 5. SELECCIÓN DE CLIENTE (Actualiza precios si cambia a crédito)
        function seleccionarCliente(id, nombre, saldo) {
            $('#id_cliente').val(id);
            $('#nombre-cliente').text(nombre);
            
            if(id == 1) {
                $('#info-credito').text('Venta de Contado').removeClass('text-danger');
                $('.cliente-card').css('background-color', '#fff3cd');
            } else {
                $('#info-credito').text('Crédito Disp. | Deuda actual: $' + saldo).addClass('text-danger');
                $('.cliente-card').css('background-color', '#d1e7dd');
            }
            
            $('#modalClientes').modal('hide');
            renderizarTabla(); // Recalcular precios al cambiar cliente
        }

        // 6. COBRAR (Enviar a PHP)
        function abrirCobro() {
            if(carrito.length === 0) {
                alert("Carrito vacío"); return;
            }

            let idCliente = $('#id_cliente').val();
            let tipoPago = (idCliente == 1) ? 'contado' : 'credito';
            
            let mensaje = `Total a cobrar: $${totalVenta.toFixed(2)}\nMetodo: ${tipoPago.toUpperCase()}`;
            if(!confirm(mensaje + "\n¿Procesar venta?")) return;

            // Datos a enviar
            let datosVenta = {
                id_cliente: idCliente,
                tipo_pago: tipoPago,
                productos: carrito
            };

            $.ajax({
                url: '../../controllers/guardar_venta.php',
                type: 'POST',
                contentType: 'application/json',
                data: JSON.stringify(datosVenta),
                success: function(resp) {
                    if(resp.status == 'success') {
                        // Ocultar botones de cobro para evitar doble venta
                        $('#botones-venta').hide();
                        // 2. Mostrar botón de Imprimir Ticket y Botón de Nueva Venta
        let htmlExito = `
            <div class="alert alert-success text-center">
                <h3><i class="fas fa-check-circle"></i> ¡Venta Exitosa!</h3>
                <p class="fw-bold">Ticket #${resp.id_venta}</p>
                
                <a href="ticket.php?id=${resp.id_venta}" 
                    target="_blank" 
                    class="btn btn-dark btn-lg w-100 mb-2"
                    onclick="window.open(this.href, 'Ticket', 'width=400,height=600'); return false;">
                    <i class="fas fa-print"></i> IMPRIMIR TICKET
                </a>

                <button class="btn btn-outline-primary w-100" onclick="location.reload()">
                    <i class="fas fa-shopping-basket"></i> Nueva Venta
                </button>
            </div>
        `;
        $('#zona-impresion').html(htmlExito);

        // 3. Limpiar carrito visualmente
        $('#lista-productos').empty();
        $('#total-pagar').text('0.00');
        carrito = []; 

        // 4. Intentar abrirlo automáticamente (si el navegador deja)
        let urlTicket = 'ticket.php?id=' + resp.id_venta;
        // Usamos un pequeño truco con setTimeout para intentar evadir bloqueos simples
        setTimeout(() => {
            window.open(urlTicket, 'Ticket', 'width=400,height=600');
        }, 500);

    } else {
        alert("Error: " + resp.message);
    }
}
            });
        }

        function cancelarVenta() {
            if(confirm("¿Borrar todo?")) {
                location.reload();
            }
        }
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>