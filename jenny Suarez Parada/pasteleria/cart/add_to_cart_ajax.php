<?php
session_start();
header('Content-Type: application/json');

// Verificar si el usuario ha iniciado sesión y tiene el rol correcto
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'user') {
    echo json_encode([
        'status' => 'error',
        'message' => '🔒 Debes iniciar sesión como usuario para añadir productos al carrito.'
    ]);
    exit;
}

// Obtener y validar los datos del producto
$product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
$quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

if ($product_id > 0 && $quantity > 0) {
    // Inicializar el carrito si no existe
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Añadir o actualizar la cantidad del producto en el carrito
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }

    // ✅ Calcular el total actualizado del carrito
    $total_items = array_sum($_SESSION['cart']);

    echo json_encode([
        'status' => 'success',
        'message' => '🛒 Producto añadido al carrito.',
        'cart_total' => $total_items // ✅ Esto es lo que actualiza el contador
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => '❌ Datos inválidos. No se pudo añadir el producto.'
    ]);
}
