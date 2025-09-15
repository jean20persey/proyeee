<?php
session_start();

// Verificar si el usuario es un administrador
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../auth/login.php"); // Redirigir a inicio de sesión si no es admin
    exit;
}
?>