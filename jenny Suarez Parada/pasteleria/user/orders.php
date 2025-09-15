<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$conn = Database::getInstance()->getConnection();
$id_cliente = $_SESSION['user_id'];

// 🗑️ Eliminar pedido (si viene por URL)
if (isset($_GET['delete'])) {
    $id_borrar = intval($_GET['delete']);

    // Verificar que el pedido pertenezca al usuario
    $verifica = $conn->prepare("SELECT id_pedido FROM pedidos WHERE id_pedido = ? AND id_cliente = ?");
    if ($verifica) {
        $verifica->bind_param("ii", $id_borrar, $id_cliente);
        $verifica->execute();
        $res = $verifica->get_result();
        $verifica->close();

        if ($res->num_rows > 0) {
            // Eliminar de detalle_pedido
            $delDetalle = $conn->prepare("DELETE FROM detalle_pedido WHERE id_pedido = ?");
            if ($delDetalle) {
                $delDetalle->bind_param("i", $id_borrar);
                $delDetalle->execute();
                $delDetalle->close();
            }

            // Eliminar de pedidos
            $delPedido = $conn->prepare("DELETE FROM pedidos WHERE id_pedido = ?");
            if ($delPedido) {
                $delPedido->bind_param("i", $id_borrar);
                $delPedido->execute();
                $delPedido->close();
            }
        }
    }
}

// 📦 Consultar historial de pedidos del cliente
$stmt = $conn->prepare("
    SELECT p.id_pedido, p.fecha_pedido, p.estado, p.total, c.nombre AS cliente
    FROM pedidos p
    JOIN clientes c ON p.id_cliente = c.id_cliente
    WHERE p.id_cliente = ?
    ORDER BY p.fecha_pedido DESC
");
$stmt->bind_param("i", $id_cliente);
$stmt->execute();
$resultado = $stmt->get_result();
$pedidos = $resultado->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Pedidos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script>
        function confirmarEliminacion(id) {
            if (confirm("¿Estás seguro de que deseas eliminar este pedido? Esta acción no se puede deshacer.")) {
                window.location.href = "orders.php?delete=" + id;
            }
        }
    </script>
</head>
<body>

<!-- ✅ Barra de navegación insertada -->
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
                
            </div>
        </div>
    </nav>
</div>

<!-- Contenido -->
<div class="container mt-5">
    <h2 class="mb-4">📋 Historial de Pedidos</h2>

    <?php if (empty($pedidos)): ?>
        <div class="alert alert-info">Todavía no realizaste ningún pedido.</div>
    <?php else: ?>
        <table class="table table-striped">
            <thead class="table-dark">
                <tr>
                    <th># Pedido</th>
                    <th>Cliente</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Total (Bs)</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pedidos as $pedido): ?>
                    <tr>
                        <td><?= $pedido['id_pedido'] ?></td>
                        <td><?= htmlspecialchars($pedido['cliente']) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($pedido['fecha_pedido'])) ?></td>
                        <td><span class="badge bg-secondary"><?= ucfirst($pedido['estado']) ?></span></td>
                        <td><?= number_format($pedido['total'], 2) ?></td>
                        <td>
                            <a href="detalle.php?id=<?= $pedido['id_pedido'] ?>" class="btn btn-sm btn-primary">Ver Detalle</a>
                            <button onclick="confirmarEliminacion(<?= $pedido['id_pedido'] ?>)" class="btn btn-sm btn-danger ms-1">
                                Eliminar
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
