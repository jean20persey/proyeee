<?php
require_once '../../config/admin_session.php';
require_once '../../config/database.php';

$conn = Database::getInstance()->getConnection();

// Filtros
$estado = $_GET['estado'] ?? '';
$search = $_GET['search'] ?? '';
$page = max(1, $_GET['page'] ?? 1);
$limit = 10;
$offset = ($page - 1) * $limit;

// Construir consulta
$query = "SELECT p.id_pedido, u.nombre as cliente, p.total, p.fecha_pedido, p.estado 
          FROM pedidos p
          JOIN usuarios u ON p.id_cliente = u.id
          WHERE 1=1";
$params = [];
$types = '';

if (!empty($estado)) {
    $query .= " AND p.estado = ?";
    $params[] = $estado;
    $types .= 's';
}

if (!empty($search)) {
    $query .= " AND (u.nombre LIKE ? OR u.email LIKE ? OR p.id_pedido = ?)";
    $params = array_merge($params, ["%$search%", "%$search%", $search]);
    $types .= 'sss';
}

$query .= " ORDER BY p.fecha_pedido DESC LIMIT ? OFFSET ?";
$params = array_merge($params, [$limit, $offset]);
$types .= 'ii';

// Obtener pedidos
$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$pedidos = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Contar total (sin LIMIT y OFFSET)
$count_query = str_replace(" ORDER BY p.fecha_pedido DESC LIMIT ? OFFSET ?", "", $query);
$stmt = $conn->prepare($count_query);

// Extraer solo los parámetros sin LIMIT y OFFSET
$count_params = array_slice($params, 0, count($params) - 2);
$count_types = substr($types, 0, strlen($types) - 2);

if (!empty($count_params)) {
    $stmt->bind_param($count_types, ...$count_params);
}

$stmt->execute();
$count_result = $stmt->get_result();
$total = $count_result ? $count_result->num_rows : 0;
$total_pages = ceil($total / $limit);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Pedidos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include '../../includes/admin_header.php'; ?>
    
    <div class="container-fluid mt-4">
        <div class="row">
            <?php include '../../includes/admin_sidebar.php'; ?>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h2>Pedidos</h2>
                </div>

                <!-- Filtros -->
                <form method="GET" class="row g-3 mb-4">
                    <div class="col-md-4">
                        <select name="estado" class="form-select">
                            <option value="">Todos los estados</option>
                            <option value="pendiente" <?= $estado === 'pendiente' ? 'selected' : '' ?>>Pendientes</option>
                            <option value="procesando" <?= $estado === 'procesando' ? 'selected' : '' ?>>Procesando</option>
                            <option value="completado" <?= $estado === 'completado' ? 'selected' : '' ?>>Completados</option>
                            <option value="cancelado" <?= $estado === 'cancelado' ? 'selected' : '' ?>>Cancelados</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <div class="input-group">
                            <input type="text" class="form-control" name="search" placeholder="Buscar por cliente o ID..." value="<?= htmlspecialchars($search) ?>">
                            <button class="btn btn-outline-secondary" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Filtrar</button>
                    </div>
                </form>

                <!-- Tabla de pedidos -->
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Cliente</th>
                                <th>Total</th>
                                <th>Fecha</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pedidos as $pedido): ?>
                            <tr>
                                <td>#<?= $pedido['id_pedido'] ?></td>
                                <td><?= htmlspecialchars($pedido['cliente']) ?></td>
                                <td><?= 'Bs ' . number_format($pedido['total'], 2) ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($pedido['fecha_pedido'])) ?></td>
                                <td>
                                    <span class="badge bg-<?= 
                                        $pedido['estado'] === 'completado' ? 'success' : 
                                        ($pedido['estado'] === 'pendiente' ? 'warning' : 
                                        ($pedido['estado'] === 'procesando' ? 'info' : 'danger')) 
                                    ?>">
                                        <?= ucfirst($pedido['estado']) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="detalle.php?id=<?= $pedido['id_pedido'] ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Detalle
                                    </a>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                            Estado
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="cambiar_estado.php?id=<?= $pedido['id_pedido'] ?>&estado=pendiente">Pendiente</a></li>
                                            <li><a class="dropdown-item" href="cambiar_estado.php?id=<?= $pedido['id_pedido'] ?>&estado=procesando">Procesando</a></li>
                                            <li><a class="dropdown-item" href="cambiar_estado.php?id=<?= $pedido['id_pedido'] ?>&estado=completado">Completado</a></li>
                                            <li><a class="dropdown-item" href="cambiar_estado.php?id=<?= $pedido['id_pedido'] ?>&estado=cancelado">Cancelado</a></li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                <?php if ($total_pages > 1): ?>
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                            <a class="page-link" href="?page=<?= $page-1 ?>&estado=<?= $estado ?>&search=<?= urlencode($search) ?>">Anterior</a>
                        </li>
                        
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?>&estado=<?= $estado ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
                        </li>
                        <?php endfor; ?>
                        
                        <li class="page-item <?= $page >= $total_pages ? 'disabled' : '' ?>">
                            <a class="page-link" href="?page=<?= $page+1 ?>&estado=<?= $estado ?>&search=<?= urlencode($search) ?>">Siguiente</a>
                        </li>
                    </ul>
                </nav>
                <?php endif; ?>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
