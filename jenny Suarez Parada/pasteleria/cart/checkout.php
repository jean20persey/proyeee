<?php
session_start();
require_once '../config/database.php';

if (empty($_SESSION['cart']) || !isset($_SESSION['user_id'])) {
    header("Location: cart.php");
    exit;
}

$conn = Database::getInstance()->getConnection();
$productos = [];
$total = 0;

$ids = implode(',', array_keys($_SESSION['cart']));
$sql = "SELECT id_producto, nombre, precio FROM productos WHERE id_producto IN ($ids)";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    $id = $row['id_producto'];
    $cantidad = $_SESSION['cart'][$id];
    $subtotal = $row['precio'] * $cantidad;
    $total += $subtotal;

    $productos[] = [
        'id_producto' => $id,
        'nombre' => $row['nombre'],
        'precio' => $row['precio'],
        'cantidad' => $cantidad,
        'subtotal' => $subtotal
    ];
}

$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre    = trim($_POST['nombre']);
    $direccion = trim($_POST['direccion']);
    $email     = isset($_POST['email']) ? trim($_POST['email']) : '';
    $pago      = trim($_POST['pago']);
    $id_cliente = $_SESSION['user_id'];

    if (empty($email)) {
        $mensaje = "❌ El correo electrónico es obligatorio.";
    } else {
        // Verificar si el cliente existe
        $check = $conn->prepare("SELECT id_cliente FROM clientes WHERE id_cliente = ?");
        $check->bind_param("i", $id_cliente);
        $check->execute();
        $resultado = $check->get_result();

        if ($resultado->num_rows === 0) {
            // Crear cliente con email
            $crear = $conn->prepare("INSERT INTO clientes (id_cliente, nombre, direccion, telefono, email) VALUES (?, ?, ?, '', ?)");
            $crear->bind_param("isss", $id_cliente, $nombre, $direccion, $email);
            $crear->execute();
            $crear->close();
        }
        $check->close();

        // Registrar pedido
        $stmt = $conn->prepare("INSERT INTO pedidos (id_cliente, total, fecha_pedido, estado, direccion_envio, metodo_pago) VALUES (?, ?, NOW(), 'pendiente', ?, ?)");
        $stmt->bind_param("idss", $id_cliente, $total, $direccion, $pago);
        $stmt->execute();
        $id_pedido = $stmt->insert_id;
        $stmt->close();

        // Registrar detalle de productos
        $stmt = $conn->prepare("INSERT INTO detalle_pedido (id_pedido, id_producto, cantidad, precio_unitario) VALUES (?, ?, ?, ?)");
        foreach ($productos as $item) {
            $stmt->bind_param("iiid", $id_pedido, $item['id_producto'], $item['cantidad'], $item['precio']);
            $stmt->execute();
        }
        $stmt->close();

        $_SESSION['cart'] = [];
        $mensaje = "✅ ¡Gracias por tu compra! Tu pedido ha sido recibido.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Finalizar Compra</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/estilocheckout.css" rel="stylesheet">
</head>
<body>
<div class="checkout-wrapper">
    <div class="container">
        <h2 class="mb-4">Finalizar Compra</h2>

        <?php if ($mensaje): ?>
            <div class="alert alert-success"><?= htmlspecialchars($mensaje) ?></div>
            <a href="../index.php" class="btn btn-primary">Volver al inicio</a>
        <?php else: ?>
            <div class="row">
                <div class="col-md-6">
                    <h4>Datos del Cliente</h4>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Nombre completo</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Dirección de envío</label>
                            <textarea name="direccion" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Correo electrónico</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Método de pago</label>
                            <select name="pago" id="metodo-pago" class="form-select" required>
                                <option value="efectivo">Pago en efectivo</option>
                                <option value="tarjeta">Tarjeta de crédito</option>
                                <option value="transferencia">Transferencia bancaria</option>
                            </select>
                        </div>

                        <!-- Formulario flotante tarjeta -->
                        <div id="form-tarjeta" class="payment-form" style="display: none;">
                            <h5>Datos de la Tarjeta</h5>
                            <div class="mb-3">
                                <label class="form-label">Nombre del Titular</label>
                                <input type="text" name="titular" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Número de Tarjeta</label>
                                <input type="text" name="numero_tarjeta" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Fecha de Vencimiento</label>
                                <input type="month" name="vencimiento" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">CVV</label>
                                <input type="text" name="cvv" class="form-control">
                            </div>
                        </div>

                        <!-- Formulario flotante transferencia -->
                        <div id="form-transferencia" class="payment-form" style="display: none;">
                            <h5>Datos de Transferencia</h5>
                            <div class="mb-3">
                                <label class="form-label">Banco</label>
                                <input type="text" name="banco" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Número de Cuenta</label>
                                <input type="text" name="cuenta" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Comprobante</label>
                                <input type="file" name="comprobante" class="form-control">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success">Confirmar Pedido</button>
                    </form>
                </div>

                <div class="col-md-6">
                    <h4>Resumen del Pedido</h4>
                    <ul class="list-group mb-3">
                        <?php foreach ($productos as $item): ?>
                            <li class="list-group-item d-flex justify-content-between">
                                <div>
                                    <h6 class="my-0"><?= htmlspecialchars($item['nombre']) ?> x<?= $item['cantidad'] ?></h6>
                                </div>
                                <span class="text-muted"><?= 'Bs ' . number_format($item['subtotal'], 2) ?></span>
                            </li>
                        <?php endforeach; ?>
                        <li class="list-group-item d-flex justify-content-between">
                            <strong>Total</strong>
                            <strong><?= 'Bs ' . number_format($total, 2) ?></strong>
                        </li>
                    </ul>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const selectPago = document.getElementById('metodo-pago');
    const formTarjeta = document.getElementById('form-tarjeta');
    const formTransferencia = document.getElementById('form-transferencia');

    selectPago.addEventListener('change', () => {
        const metodo = selectPago.value;
        formTarjeta.style.display = metodo === 'tarjeta' ? 'block' : 'none';
        formTransferencia.style.display = metodo === 'transferencia' ? 'block' : 'none';
    });
</script>
</body>
