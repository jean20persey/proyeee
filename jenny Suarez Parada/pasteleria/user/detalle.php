<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$conn = Database::getInstance()->getConnection();
$id_cliente = $_SESSION['user_id'];
$id_pedido = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Traer datos del pedido y del cliente
$stmt = $conn->prepare("
    SELECT p.id_pedido, p.fecha_pedido, p.estado, p.total,
           c.nombre AS nombre_cliente
    FROM pedidos p
    JOIN clientes c ON p.id_cliente = c.id_cliente
    WHERE p.id_pedido = ? AND p.id_cliente = ?
");
$stmt->bind_param("ii", $id_pedido, $id_cliente);
$stmt->execute();
$resultado = $stmt->get_result();
$pedido = $resultado->fetch_assoc();
$stmt->close();

if (!$pedido) {
    echo "<div class='alert alert-danger'>❌ Pedido no encontrado o no corresponde al usuario.</div>";
    exit;
}

// Traer productos comprados
$stmt = $conn->prepare("
    SELECT dp.id_producto, p.nombre, p.imagen, dp.cantidad, dp.precio_unitario
    FROM detalle_pedido dp
    JOIN productos p ON dp.id_producto = p.id_producto
    WHERE dp.id_pedido = ?
");
$stmt->bind_param("i", $id_pedido);
$stmt->execute();
$res = $stmt->get_result();
$items = $res->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle del Pedido</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>🧾 Detalle del Pedido #<?= $pedido['id_pedido'] ?></h2>
    <p><strong>Cliente:</strong> <?= htmlspecialchars($pedido['nombre_cliente']) ?></p>
    <p><strong>Fecha:</strong> <?= date('d/m/Y H:i', strtotime($pedido['fecha_pedido'])) ?></p>
    <p><strong>Estado:</strong> <span class="badge bg-secondary"><?= ucfirst($pedido['estado']) ?></span></p>

    <?php if (empty($items)): ?>
        <div class="alert alert-info">Este pedido no tiene productos registrados.</div>
    <?php else: ?>
        <table class="table table-bordered mt-3">
            <thead class="table-dark">
                <tr>
                    <th>Producto</th>
                    <th>Imagen</th>
                    <th>Cantidad</th>
                    <th>Precio Unitario</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php $total = 0; ?>
                <?php foreach ($items as $item): ?>
                    <?php $subtotal = $item['cantidad'] * $item['precio_unitario']; ?>
                    <?php $total += $subtotal; ?>
                    <tr>
                        <td><?= htmlspecialchars($item['nombre']) ?></td>
                        <td>
                            <?php if (!empty($item['imagen'])): ?>
                                <img src="../<?= $item['imagen'] ?>" alt="<?= $item['nombre'] ?>" width="80">
                            <?php else: ?>
                                <span>No disponible</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $item['cantidad'] ?></td>
                        <td>Bs <?= number_format($item['precio_unitario'], 2) ?></td>
                        <td><strong>Bs <?= number_format($subtotal, 2) ?></strong></td>
                    </tr>
                <?php endforeach; ?>
                <tr class="table-light">
                    <td colspan="4" class="text-end"><strong>Total del Pedido</strong></td>
                    <td><strong>Bs <?= number_format($total, 2) ?></strong></td>
                </tr>
            </tbody>
        </table>
    <?php endif; ?>
    <a href="orders.php" class="btn btn-secondary mt-3">← Volver a mis pedidos</a>
</div>
</body>
</html>
