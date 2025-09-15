<?php
require_once '../../config/admin_session.php';
require_once '../../config/database.php';

$conn = Database::getInstance()->getConnection();

// Validar ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID de producto no válido.");
}

$id = intval($_GET['id']);
$mensaje = '';
$error = '';

// Obtener datos del producto
$stmt = $conn->prepare("SELECT nombre, descripcion, precio, stock, imagen FROM productos WHERE id_producto = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($nombre, $descripcion, $precio, $stock, $imagen);
$stmt->fetch();
$stmt->close();

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nuevoNombre = trim($_POST['nombre']);
    $nuevaDescripcion = trim($_POST['descripcion']);
    $nuevoPrecio = floatval($_POST['precio']);
    $nuevoStock = intval($_POST['stock']);
    $nuevaImagen = $imagen; // Por defecto, mantener la imagen actual

    // Validar campos
    if (empty($nuevoNombre) || empty($nuevaDescripcion) || $nuevoPrecio <= 0 || $nuevoStock < 0) {
        $error = "Todos los campos son obligatorios y deben ser válidos.";
    } else {
        // Procesar imagen si se sube una nueva
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $rutaDestino = 'uploads/' . basename($_FILES['imagen']['name']);
            if (move_uploaded_file($_FILES['imagen']['tmp_name'], '../../' . $rutaDestino)) {
                // Eliminar imagen anterior si no está en uso
                if ($imagen !== $rutaDestino && file_exists('../../' . $imagen)) {
                    unlink('../../' . $imagen);
                }
                $nuevaImagen = $rutaDestino;
            } else {
                $error = "Error al subir la nueva imagen.";
            }
        }

        // Actualizar en la base de datos
        if (empty($error)) {
            $stmt = $conn->prepare("UPDATE productos SET nombre = ?, descripcion = ?, precio = ?, stock = ?, imagen = ? WHERE id_producto = ?");
            $stmt->bind_param("ssdisi", $nuevoNombre, $nuevaDescripcion, $nuevoPrecio, $nuevoStock, $nuevaImagen, $id);

            if ($stmt->execute()) {
                $mensaje = "✅ Producto actualizado correctamente.";
                $nombre = $nuevoNombre;
                $descripcion = $nuevaDescripcion;
                $precio = $nuevoPrecio;
                $stock = $nuevoStock;
                $imagen = $nuevaImagen;
            } else {
                $error = "Error al actualizar: " . $stmt->error;
            }

            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="mb-4">Editar Producto</h2>

    <?php if ($mensaje): ?>
        <div class="alert alert-success"><?= htmlspecialchars($mensaje) ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($nombre) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control" rows="4" required><?= htmlspecialchars($descripcion) ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Precio</label>
            <input type="number" step="0.01" name="precio" class="form-control" value="<?= htmlspecialchars($precio) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Stock</label>
            <input type="number" name="stock" class="form-control" value="<?= htmlspecialchars($stock) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Imagen actual</label><br>
            <img src="../../<?= htmlspecialchars($imagen) ?>" alt="Imagen actual" style="max-width: 200px;">
        </div>

        <div class="mb-3">
            <label class="form-label">Nueva imagen (opcional)</label>
            <input type="file" name="imagen" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
        <a href="listar.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
</body>
</html>
