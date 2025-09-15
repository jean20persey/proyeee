<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$conn = Database::getInstance()->getConnection();
$id_cliente = $_SESSION['user_id'];
$mensaje = '';

// Mostrar errores en desarrollo
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre    = trim($_POST['nombre']);
    $direccion = trim($_POST['direccion']);
    $telefono  = trim($_POST['telefono']);
    $email     = trim($_POST['email']);

    // Validación básica
    if (!empty($nombre) && !empty($direccion) && !empty($email)) {
        $stmt = $conn->prepare("UPDATE clientes SET nombre = ?, direccion = ?, telefono = ?, email = ? WHERE id_cliente = ?");
        $stmt->bind_param("ssssi", $nombre, $direccion, $telefono, $email, $id_cliente);

        if ($stmt->execute()) {
            $mensaje = "✅ Perfil actualizado correctamente.";
        } else {
            $mensaje = "❌ Error al actualizar el perfil: " . $conn->error;
        }
        $stmt->close();
    } else {
        $mensaje = "❌ Todos los campos obligatorios deben completarse.";
    }
}

// Obtener datos actuales del cliente
$stmt = $conn->prepare("SELECT nombre, direccion, telefono, email FROM clientes WHERE id_cliente = ?");
$stmt->bind_param("i", $id_cliente);
$stmt->execute();
$res = $stmt->get_result();
$cliente = $res->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Perfil</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>✏️ Editar Perfil</h2>

    <?php if (!empty($mensaje)): ?>
        <div class="alert alert-info mt-3"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>

    <?php if ($cliente): ?>
        <form method="POST" action="edit_profile.php" class="mt-4">
            <div class="mb-3">
                <label class="form-label">Nombre completo</label>
                <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($cliente['nombre']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Dirección</label>
                <textarea name="direccion" class="form-control" rows="3" required><?= htmlspecialchars($cliente['direccion']) ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Teléfono</label>
                <input type="text" name="telefono" class="form-control" value="<?= htmlspecialchars($cliente['telefono']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Correo electrónico</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($cliente['email']) ?>" required>
            </div>

            <button type="submit" class="btn btn-success">Guardar Cambios</button>
            <a href="profile.php" class="btn btn-secondary ms-2">← Volver al Perfil</a>
        </form>
    <?php else: ?>
        <div class="alert alert-danger">❌ No se encontró tu información de perfil.</div>
    <?php endif; ?>
</div>
</body>
</html>
