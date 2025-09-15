<?php
session_start();

if (!isset($_SESSION['order_success'])) {
    header("Location: ../index.php");
    exit;
}

$order_id = $_SESSION['order_success'];
unset($_SESSION['order_success']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedido Confirmado | Pastelería Cielito</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <div class="card">
                    <div class="card-body py-5">
                        <div class="mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" fill="#28a745" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                                <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                            </svg>
                        </div>
                        <h2 class="mb-3">¡Pedido Confirmado!</h2>
                        <p class="lead mb-4">Gracias por tu compra. Tu pedido #<?= $order_id ?> ha sido recibido y está siendo procesado.</p>
                        <p>Te enviaremos un correo electrónico con los detalles de tu pedido.</p>
                        <div class="mt-5">
                            <a href="../index.php" class="btn btn-primary me-2">Volver a la tienda</a>
                            <a href="../user/orders.php" class="btn btn-outline-secondary">Ver mis pedidos</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include '../includes/footer.php'; ?>
</body>
</html>