<?php
require_once '../../config/admin_session.php';
require_once '../../config/database.php';

$conn = Database::getInstance()->getConnection();

$id_pedido = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_pedido <= 0) {
    echo "<p>❌ Pedido no válido.</p>";
    exit;
}

// Consulta para traer los productos del pedido
$stmt = $conn->prepare("
    SELECT dp.id_producto, p.nombre, p.imagen, dp.cantidad, dp.precio_unitario
    FROM detalle_pedido dp
    JOIN productos p ON dp.id_producto = p.id_producto
    WHERE dp.id_pedido = ?
");
$stmt->bind_param("i", $id_pedido);
$stmt->execute();
$resultado = $stmt->get_result();
$productos = $resultado->fetch_all(MYSQLI_ASSOC);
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
    <h2 class="mb-4">🧾 Detalle del Pedido #<?= $id_pedido ?></h2>
    <a href="listar.php" class="btn btn-secondary mb-3">← Volver a Pedidos</a>

    <?php if (empty($productos)): ?>
        <div class="alert alert-info">Este pedido no tiene productos registrados.</div>
    <?php else: ?>
        <table class="table table-bordered table-hover">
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
                <?php foreach ($productos as $item): ?>
                    <?php $subtotal = $item['cantidad'] * $item['precio_unitario']; ?>
                    <?php $total += $subtotal; ?>
                    <tr>
                        <td><?= htmlspecialchars($item['nombre']) ?></td>
                        <td>
                            <?php if (!empty($item['imagen'])): ?>
                                <img src="../../<?= $item['imagen'] ?>" alt="<?= $item['nombre'] ?>" width="80">
                            <?php endif; ?>
                        </td>
                        <td><?= $item['cantidad'] ?></td>
                        <td>Bs <?= number_format($item['precio_unitario'], 2) ?></td>
                        <td><strong>Bs <?= number_format($subtotal, 2) ?></strong></td>
                    </tr>
                <?php endforeach; ?>
                <tr class="table-secondary">
                    <td colspan="4" class="text-end"><strong>Total del Pedido:</strong></td>
                    <td><strong>Bs <?= number_format($total, 2) ?></strong></td>
                </tr>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</body>
</html>
