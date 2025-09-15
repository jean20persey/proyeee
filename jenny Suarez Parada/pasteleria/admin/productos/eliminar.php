<?php
require_once '../../config/admin_session.php';
require_once '../../config/database.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID de producto no válido.");
}

$id = intval($_GET['id']);
$conn = Database::getInstance()->getConnection();

// Obtener la imagen del producto
$stmt = $conn->prepare("SELECT imagen FROM productos WHERE id_producto = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($imagen);
$stmt->fetch();
$stmt->close();

// Eliminar el producto
$stmt = $conn->prepare("DELETE FROM productos WHERE id_producto = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    // Verificar si la imagen está en uso por otros productos
    $check = $conn->prepare("SELECT COUNT(*) FROM productos WHERE imagen = ? AND id_producto != ?");
    $check->bind_param("si", $imagen, $id);
    $check->execute();
    $check->bind_result($conteo);
    $check->fetch();
    $check->close();

    if ($conteo == 0 && file_exists('../../' . $imagen)) {
        unlink('../../' . $imagen);
    }

    header("Location: listar.php?eliminado=1");
    exit;
} else {
    echo "<div class='alert alert-danger'>Error al eliminar el producto: " . $stmt->error . "</div>";
}

$stmt->close();
?>
