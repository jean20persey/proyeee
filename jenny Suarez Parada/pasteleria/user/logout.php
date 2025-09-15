<?php
session_start();

// Limpiar todas las variables de sesión
$_SESSION = [];

// Destruir la sesión completamente
session_destroy();

// Redireccionar al inicio o login
header("Location: ../index.php");
exit;
