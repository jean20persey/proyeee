<?php
session_start();

// Redirigir si el carrito está vacío
if (empty($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart_message'] = 'Tu carrito está vacío';
    header('Location: ../index.php');
    exit;
}

// Conexión a la base de datos
require_once __DIR__ . '/../config/database.php';
$conn = Database::getInstance()->getConnection();

// Obtener productos del carrito
$product_ids = array_keys($_SESSION['cart']);
$placeholders = implode(',', array_fill(0, count($product_ids), '?'));
$query = "SELECT * FROM productos WHERE id_producto IN ($placeholders)";

$stmt = $conn->prepare($query);
$stmt->bind_param(str_repeat('i', count($product_ids)), ...$product_ids);
$stmt->execute();
$result = $stmt->get_result();

$cart_items = [];
$total = 0;

while ($product = $result->fetch_assoc()) {
    $cantidad = $_SESSION['cart'][$product['id_producto']];
    $precio_total = $product['precio'] * $cantidad;
    $total += $precio_total;

    $cart_items[] = [
        'id' => $product['id_producto'],
        'nombre' => $product['nombre'],
        'precio' => $product['precio'],
        'imagen' => $product['imagen'],
        'cantidad' => $cantidad,
        'total' => $precio_total
    ];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carrito de Compras</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/estilocarrito.css" rel="stylesheet">

    <style>
        .product-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
        }
    </style>
</head>
<body>
    <!-- ✅ Encabezado -->
    <div class="bg-dark">
        <nav class="navbar navbar-expand-lg navbar-dark" style="max-width: 1100px; margin: 0 auto;">
            <div class="container-fluid justify-content-between">
                <h1 class="navbar-brand mb-0" style="font-size: 1.8rem;">
                    <i class="fas fa-birthday-cake me-2 text-pink"></i> Pastelería Cielito
                </h1>
                <div>
                    <a href="../index.php" class="btn btn-outline-light me-2">
                        <i class="fas fa-home me-1"></i> Inicio
                    </a>
                    <a href="../public/contacto.php" class="btn btn-outline-light">
                        <i class="fas fa-envelope me-1"></i> Contacto
                    </a>
                </div>
            </div>
        </nav>
    </div>

    <div class="container my-4">
        <h2 class="mb-4">Tu Carrito de Compras</h2>

        <?php if (isset($_SESSION['cart_message'])): ?>
            <div class="alert alert-info alert-dismissible fade show" role="alert" id="alerta-carrito">
                <?= $_SESSION['cart_message'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
            <?php unset($_SESSION['cart_message']); ?>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Precio Unitario</th>
                        <th>Cantidad</th>
                        <th>Total</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_items as $item): ?>
                    <tr>
                        <td>
                            <img src="../<?= $item['imagen'] ?>" alt="<?= htmlspecialchars($item['nombre']) ?>" class="product-img me-2">
                            <?= htmlspecialchars($item['nombre']) ?>
                        </td>
                        <td>Bs <?= number_format($item['precio'], 2) ?></td>
                        <td>
                            <form action="update_item.php" method="POST" class="d-inline">
                                <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                <input type="number" name="cantidad" value="<?= $item['cantidad'] ?>" min="1" max="10" class="form-control d-inline" style="width: 70px;">
                                <button type="submit" class="btn btn-sm btn-outline-primary" title="Actualizar cantidad">
                                    <i class="fas fa-sync"></i>
                                </button>
                            </form>
                        </td>
                        <td>Bs <?= number_format($item['total'], 2) ?></td>
                        <td>
                            <a href="remove_item.php?id=<?= $item['id'] ?>" 
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('¿Estás seguro de que deseas eliminar este producto del carrito?');">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="row mt-4">
            <div class="col-md-5 offset-md-7">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Resumen</h5>
                        <div class="d-flex justify-content-between fw-bold">
                            <span>Total:</span>
                            <span>Bs <?= number_format($total, 2) ?></span>
                        </div>
                        <a href="checkout.php" class="btn btn-primary w-100 mt-3">Finalizar Compra</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        setTimeout(() => {
            const alerta = document.getElementById('alerta-carrito');
            if (alerta) {
                alerta.classList.remove('show');
                alerta.classList.add('fade');
            }
        }, 4000);
    </script>
</body>
</html>
