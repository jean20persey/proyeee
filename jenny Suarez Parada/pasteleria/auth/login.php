<?php
session_start();
require_once '../config/database.php';

if (isset($_SESSION['user_id'])) {
    header("Location: http://localhost/pasteleria/index.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $rol = trim($_POST['rol']);

    if (!empty($email) && !empty($password) && !empty($rol)) {
        $conn = Database::getInstance()->getConnection();

        $stmt = $conn->prepare("SELECT id, nombre, password, rol FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if ($user['rol'] === $rol && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['nombre'];
                $_SESSION['user_role'] = $user['rol'];

                if ($rol === 'admin') {
                    header("Location: http://localhost/pasteleria/admin/dashboard.php");
                } else {
                    header("Location: http://localhost/pasteleria/index.php");
                }
                exit;
            } else {
                $error = "Rol o contraseña incorrectos";
            }
        } else {
            $error = "Usuario no encontrado";
        }
    } else {
        $error = "Todos los campos son requeridos";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- ✅ Vista móvil -->
    <title>Iniciar Sesión | Pastelería Delicia</title>
    
    <!-- ✅ Estilos -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/estilologin.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- ✅ Ajustes responsivos extra -->
    <style>
        @media (max-width: 576px) {
            .navbar-brand {
                font-size: 1.5rem !important;
            }
            .card-body {
                padding: 1.5rem !important;
            }
            .card-title {
                font-size: 1.4rem;
            }
            .btn-primary {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- ✅ Encabezado con barra centrada -->
    <div class="bg-dark">
        <nav class="navbar navbar-expand-lg navbar-dark" style="max-width: 1100px; margin: 0 auto;">
            <div class="container-fluid justify-content-between">
                <h1 class="navbar-brand mb-0" style="font-size: 1.8rem;">
                    <i class="fas fa-birthday-cake me-2 text-pink"></i> Pastelería Delicia
                </h1>
                <div>
                    <a href="../index.php" class="btn btn-outline-light me-2">
                        <i class="fas fa-home me-1"></i> Inicio
                    </a>
                    <a href="../public/contacto.php" class="btn btn-outline-light">
                        <i class="fas fa-envelope me-1"></i> Contacto
                    </a>
                </div>
            </div>
        </nav>
    </div>

    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-12 col-md-6 col-lg-5"> <!-- ✅ Ajustado para móviles -->
                <div class="card shadow animated-card">
                    <div class="card-body p-5">
                        <h2 class="card-title text-center mb-4">Iniciar Sesión</h2>

                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label for="email" class="form-label">Correo Electrónico</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>

                            <div class="mb-3">
                                <label for="rol" class="form-label">Rol</label>
                                <select class="form-select" id="rol" name="rol" required>
                                    <option value="" disabled selected>Seleccione su rol</option>
                                    <option value="admin">Administrador</option>
                                    <option value="user">Usuario</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label">Contraseña</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-2">Ingresar</button>
                        </form>

                        <div class="text-center mt-3">
                            <a href="register.php" class="text-decoration-none">¿No tienes cuenta? Regístrate</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ✅ Scripts Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
