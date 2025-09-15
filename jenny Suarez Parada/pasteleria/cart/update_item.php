<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validar si se recibió un ID y una cantidad válida
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $cantidad = isset($_POST['cantidad']) ? (int)$_POST['cantidad'] : 0;

    if ($id > 0) {
        if ($cantidad > 0) {
            // Actualizar la cantidad
            $_SESSION['cart'][$id] = $cantidad;
        } else {
            // Si la cantidad es 0 o menor, eliminar el producto del carrito
            unset($_SESSION['cart'][$id]);
        }
    }
}

// Redirigir al carrito o página que prefieras
header("Location: cart.php");
exit;
