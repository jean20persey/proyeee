<?php
// No requiere session_start() porque ya se inició en index.php
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">Pastelería Cielito</a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Inicio</a>
                </li>
                <li class="nav-item">
                    
                    <a class="nav-link" href="public/contacto.php">Contacto</a>
                </li>
            </ul>
            
            <div class="d-flex">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- Usuario logueado -->
                    <div class="dropdown me-3">
                        <button class="btn btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i>
                            <?= htmlspecialchars($_SESSION['user_name'] ?? 'Mi cuenta') ?>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="user/profile.php">Mi perfil</a></li>
                            <li><a class="dropdown-item" href="user/orders.php">Mis pedidos</a></li>
                            <?php if ($_SESSION['user_role'] === 'admin'): ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-warning" href="admin/dashboard.php">Panel Admin</a></li>
                            <?php endif; ?>
                            <li><a class="dropdown-item text-danger" href="auth/logout.php">Cerrar sesión</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <!-- Usuario no logueado -->
                    <a href="auth/login.php" class="btn btn-outline-light me-2">
                        <i class="fas fa-sign-in-alt"></i> Iniciar sesión
                    </a>
                    <a href="auth/register.php" class="btn btn-primary me-2">
                        <i class="fas fa-user-plus"></i> Registrarse
                    </a>
                <?php endif; ?>
                
                <!-- Carrito -->
                <a href="cart/cart.php" class="btn btn-outline-light position-relative">
                    <i class="fas fa-shopping-cart"></i>
                    <span id="cart-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        <?= isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0 ?>
                    </span>
                </a>
            </div>
        </div>
    </div>
</nav>
