<?php
// Intenta incluir el archivo de sesión admin
require_once 'C:/xampp/htdocs/pasteleria/config/admin_session.php'; // Verifica sesión admin

// Conexión a la base de datos
require_once 'C:/xampp/htdocs/pasteleria/config/database.php'; // Asegúrate de que este archivo esté configurado correctamente

// Obtener la conexión a la base de datos
$conn = Database::getInstance()->getConnection();

// Obtener estadísticas
$stats = [
    'productos' => $conn->query("SELECT COUNT(*) FROM productos")->fetch_row()[0],
    'pedidos' => $conn->query("SELECT COUNT(*) FROM pedidos")->fetch_row()[0],
    'clientes' => $conn->query("SELECT COUNT(*) FROM usuarios")->fetch_row()[0], // Cambiado a usuarios
    'ventas' => $conn->query("SELECT SUM(total) FROM pedidos WHERE estado = 'completado'")->fetch_row()[0] ?? 0
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Administrativo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="../assets/css/estilodashboard.css" rel="stylesheet">

    <style>
        .stat-card {
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../includes/admin_header.php'; ?>
    
    <div class="container-fluid mt-4">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 d-md-block bg-dark sidebar collapse">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="dashboard.php">
                                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="productos/listar.php">
                                <i class="fas fa-cookie me-2"></i> Productos
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="pedidos/listar.php">
                                <i class="fas fa-shopping-bag me-2"></i> Pedidos
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../auth/logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i> Cerrar Sesión
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <h2 class="h3 mb-4">Dashboard</h2>
                
                <!-- Stats Cards -->
                <div class="row row-cols-1 row-cols-md-4 g-4 mb-4">
                    <div class="col">
                        <div class="card stat-card bg-primary text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h5 class="card-title">Productos</h5>
                                        <h2 class="mb-0"><?= $stats['productos'] ?></h2>
                                    </div>
                                    <i class="fas fa-cookie fa-3x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card stat-card bg-success text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h5 class="card-title">Pedidos</h5>
                                        <h2 class="mb-0"><?= $stats['pedidos'] ?></h2>
                                    </div>
                                    <i class="fas fa-shopping-bag fa-3x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card stat-card bg-warning text-dark">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h5 class="card-title">Clientes</h5>
                                        <h2 class="mb-0"><?= $stats['clientes'] ?></h2>
                                    </div>
                                    <i class="fas fa-users fa-3x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card stat-card bg-info text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h5 class="card-title">Ventas</h5>
                                        <h2 class="mb-0"><?= 'Bs ' . number_format($stats['ventas'], 2) ?></h2>
                                    </div>
                                    <i class="fas fa-dollar-sign fa-3x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Orders -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Pedidos Recientes</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        $pedidos = $conn->query("
                            SELECT p.id_pedido, u.nombre as cliente, p.total, p.fecha_pedido, p.estado 
                            FROM pedidos p
                            JOIN usuarios u ON p.id_cliente = u.id
                            ORDER BY p.fecha_pedido DESC LIMIT 5
                        ")->fetch_all(MYSQLI_ASSOC);
                        ?>
                        
                        <div class="table-responsive">
                            <table class="table table-hover">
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
                                        <td><?= $pedido['id_pedido'] ?></td>
                                        <td><?= htmlspecialchars($pedido['cliente']) ?></td>
                                        <td><?= 'Bs ' . number_format($pedido['total'], 2) ?></td>
                                        <td><?= date('d/m/Y', strtotime($pedido['fecha_pedido'])) ?></td>
                                        <td>
                                            <span class="badge bg-<?= 
                                                $pedido['estado'] === 'completado' ? 'success' : 
                                                ($pedido['estado'] === 'pendiente' ? 'warning' : 'secondary') 
                                            ?>">
                                                <?= ucfirst($pedido['estado']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="pedidos/detalle.php?id=<?= $pedido['id_pedido'] ?>" class="btn btn-sm btn-outline-primary">
                                                Ver
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Contact Messages Button 👇 -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Mensajes de Contacto</h5>
                    </div>
                    <div class="card-body text-center">
                        <a href="panel_contacto.php" class="btn btn-outline-secondary">
                            <i class="fas fa-envelope me-2"></i> Ver Mensajes
                        </a>
                    </div>
                </div>

            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
