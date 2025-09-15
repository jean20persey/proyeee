<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$conn = Database::getInstance()->getConnection();
$id_cliente = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT nombre, direccion, telefono, email FROM clientes WHERE id_cliente = ?");
$stmt->bind_param("i", $id_cliente);
$stmt->execute();
$resultado = $stmt->get_result();
$cliente = $resultado->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Perfil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body>

<!-- ✅ Barra de navegación integrada -->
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

<!-- Perfil del cliente -->
<div class="container mt-5">
    <h2 class="mb-4">👤 Mi Perfil</h2>

    <?php if (!$cliente): ?>
        <div class="alert alert-danger">No se encontraron datos de tu perfil.</div>
    <?php else: ?>
        <div class="card shadow-sm">
            <div class="card-body">
                <p><strong>Nombre:</strong> <?= htmlspecialchars($cliente['nombre']) ?></p>
                <p><strong>Dirección:</strong> <?= htmlspecialchars($cliente['direccion']) ?></p>
                <p><strong>Teléfono:</strong> <?= htmlspecialchars($cliente['telefono']) ?: 'No registrado' ?></p>
                <p><strong>Correo electrónico:</strong> <?= htmlspecialchars($cliente['email']) ?></p>
            </div>
        </div>

        <div class="mt-4">
            <a href="edit_profile.php" class="btn btn-warning">✏️ Editar Perfil</a>
            <a href="logout.php" class="btn btn-secondary ms-2">Cerrar Sesión</a>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
