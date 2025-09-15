<?php
require_once '../../config/admin_session.php';
require_once '../../config/database.php';

$conn = Database::getInstance()->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $precio = $_POST['precio'] ?? 0;
    $descripcion = $_POST['descripcion'] ?? '';
    $tipo = $_POST['tipo'] ?? '';
    $stock = $_POST['stock'] ?? 0;

    $imagen = $_FILES['imagen'] ?? null;
    $ruta_imagen = '';

    if ($imagen && $imagen['error'] === 0) {
        $nombre_archivo = basename($imagen['name']);
        $ruta_servidor = '../../uploads/' . $nombre_archivo;
        $ruta_imagen = 'uploads/' . $nombre_archivo;
        move_uploaded_file($imagen['tmp_name'], $ruta_servidor);
    }

    if ($nombre && $precio > 0 && $descripcion && $tipo && $stock > 0 && $ruta_imagen) {
        $stmt = $conn->prepare("INSERT INTO productos (nombre, precio, descripcion, tipo, imagen, stock) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sdsssi", $nombre, $precio, $descripcion, $tipo, $ruta_imagen, $stock);

        if ($stmt->execute()) {
            header("Location: listar.php?agregado=1");
            exit;
        } else {
            $error = "Error al agregar el producto: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $error = "Por favor, completa todos los campos correctamente.";
    }
}

$productos = $conn->query("SELECT * FROM productos")->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lista de Productos - Pastelería</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../../assets/css/campoformu.css" rel="stylesheet">

    
</head>
<body>
    <div class="container-fluid px-3 mt-4">
        <h2 class="text-center mb-3">Lista de Productos</h2>

        <?php if (isset($_GET['eliminado'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert" id="alerta-eliminado">
                🗑️ <strong>¡Producto eliminado!</strong> El pastel fue retirado del catálogo con éxito.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['agregado'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert" id="alerta-agregado">
                🎂 <strong>¡Producto agregado!</strong> El pastel fue añadido al catálogo con éxito.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                ⚠️ <?= htmlspecialchars($error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        <?php endif; ?>

        <a href="../dashboard.php" class="btn btn-secondary mb-3">Regresar al Panel de Administración</a>

        <!-- Formulario para agregar productos -->
        <form method="post" action="" enctype="multipart/form-data">
            <div class="mb-3 campo-ajustado">
                <label for="nombre" class="form-label">Nombre del Producto</label>
                <input type="text" class="form-control" id="nombre" name="nombre" required>
            </div>
            <div class="mb-3 campo-ajustado">
                <label for="precio" class="form-label">Precio (Bs)</label>
                <input type="number" class="form-control" id="precio" name="precio" step="0.01" required>
            </div>
            <div class="mb-3 campo-ajustado">
                <label for="descripcion" class="form-label">Descripción</label>
                <textarea class="form-control" id="descripcion" name="descripcion" required></textarea>
            </div>
            <div class="mb-3 campo-ajustado">
                <label for="tipo" class="form-label">Tipo de Producto</label>
                <select class="form-select" id="tipo" name="tipo" required>
                    <option value="" disabled selected>Selecciona un tipo...</option>
                    <option value="torta">Torta</option>
                    <option value="galleta">Galleta</option>
                    <option value="pastelito">Pastelito</option>
                    <option value="pan">Pan</option>
                </select>
            </div>
            <div class="mb-3 campo-ajustado">
                <label for="stock" class="form-label">Stock</label>
                <input type="number" class="form-control" id="stock" name="stock" min="1" required>
            </div>
            <div class="mb-3 campo-ajustado">
                <label for="imagen" class="form-label">Imagen del Producto</label>
                <input type="file" class="form-control" id="imagen" name="imagen" accept="image/*" required>
            </div>
            <div class="campo-ajustado">
                <button type="submit" class="btn btn-primary w-100">Agregar Producto</button>
            </div>
        </form>

        <!-- 🧁 Tabla de productos -->
        <table class="table mt-4 table-responsive">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Precio (Bs)</th>
                    <th>Descripción</th>
                    <th>Tipo</th>
                    <th>Stock</th>
                    <th>Imagen</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productos as $producto): ?>
                <tr>
                    <td><?= $producto['id_producto'] ?></td>
                    <td><?= htmlspecialchars($producto['nombre']) ?></td>
                    <td>Bs <?= number_format($producto['precio'], 2) ?></td>
                    <td><?= htmlspecialchars($producto['descripcion']) ?></td>
                    <td><?= htmlspecialchars($producto['tipo']) ?></td>
                    <td><?= $producto['stock'] ?></td>
                    <td>
                        <?php if ($producto['imagen']): ?>
                            <img src="../../<?= $producto['imagen'] ?>" alt="<?= htmlspecialchars($producto['nombre']) ?>" style="width: 100px;">
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="editar.php?id=<?= $producto['id_producto'] ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="eliminar.php?id=<?= $producto['id_producto'] ?>" class="btn btn-danger btn-sm">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- 🚀 JS Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        setTimeout(() => {
            const alertaEliminado = document.getElementById('alerta-eliminado');
            if (alertaEliminado) {
                alertaEliminado.classList.remove('show');
                alertaEliminado.classList.add('fade');
            }

            const alertaAgregado = document.getElementById('alerta-agregado');
            if (alertaAgregado) {
                alertaAgregado.classList.remove('show');
                alertaAgregado.classList.add('fade');
            }
        }, 4000);
