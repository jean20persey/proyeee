<?php
session_start();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: cart.php");
    exit;
}

$product_id = intval($_GET['id']);

if (isset($_SESSION['cart'][$product_id])) {
    unset($_SESSION['cart'][$product_id]);
    $_SESSION['cart_message'] = 'Producto eliminado del carrito.';
}

header("Location: cart.php");
exit;
