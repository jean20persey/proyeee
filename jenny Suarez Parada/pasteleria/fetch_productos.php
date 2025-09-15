<?php
require_once 'config/database.php';

$db = Database::getInstance()->getConnection();
$tipo = $_GET['tipo'] ?? '';

if ($tipo) {
    $stmt = $db->prepare("SELECT * FROM productos WHERE stock > 0 AND tipo = ?");
    $stmt->bind_param("s", $tipo);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $db->query("SELECT * FROM productos WHERE stock > 0");
}

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $imagenRuta = htmlspecialchars($row['imagen']);
        $imagenVisible = file_exists($imagenRuta) ? $imagenRuta : 'assets/images/default.jpg';

        echo '
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="' . $imagenVisible . '" class="card-img-top" alt="' . htmlspecialchars($row['nombre']) . '">
                <div class="card-body">
                    <h5 class="card-title">' . htmlspecialchars($row['nombre']) . '</h5>
                    <p class="card-text">' . htmlspecialchars($row['descripcion']) . '</p>
                    <p class="text-success fw-bold">Bs ' . number_format($row['precio'], 2) . '</p>
                </div>
                <div class="card-footer bg-white border-top-0">
                    <form class="add-to-cart-form" data-product-id="' . $row['id_producto'] . '">
                        <div class="input-group">
                            <input type="number" name="quantity" class="form-control" value="1" min="1" max="' . $row['stock'] . '">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-cart-plus"></i> Añadir
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>';
    }
} else {
    echo '<div class="col-12"><div class="alert alert-warning">No hay productos disponibles para este tipo.</div></div>';
}
?>
