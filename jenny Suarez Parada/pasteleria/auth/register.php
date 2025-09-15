<?php
session_start();
require_once '../config/database.php';

// Obtener conexión
$conn = Database::getInstance()->getConnection();

// Redirigir si ya está logueado
if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Validaciones
    if (empty($nombre)) {
        $errors['nombre'] = "El nombre es requerido";
    }

    if (empty($email)) {
        $errors['email'] = "El email es requerido";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Email no válido";
    } else {
        $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $errors['email'] = "Este email ya está registrado";
        }
    }

    if (empty($password)) {
        $errors['password'] = "La contraseña es requerida";
    } elseif (strlen($password) < 8) {
        $errors['password'] = "Mínimo 8 caracteres";
    }

    if ($password !== $confirm_password) {
        $errors['confirm_password'] = "Las contraseñas no coinciden";
    }

    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $rol = 'user';

        $stmt = $conn->prepare("INSERT INTO usuarios (nombre, email, password, rol) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nombre, $email, $hashed_password, $rol);

        if ($stmt->execute()) {
            $success = "¡Registro exitoso! Ahora puedes iniciar sesión.";
            $_POST = [];
        } else {
            $errors['general'] = "Error al registrar: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- ✅ Vista móvil -->
    <title>Registro | Pastelería Delicia</title>
    
    <!-- Estilos -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/estiloregistro.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- Responsividad adicional -->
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
    <!-- 🧁 Barra de navegación estilizada y centrada -->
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

    <!-- 📱 Cuerpo del registro, responsivo -->
    <div class="container my-5">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-12 col-md-6 col-lg-5"> <!-- ✅ Ajuste para celular -->
                <div class="card shadow">
                    <div class="card-body p-5">
                        <h2 class="card-title text-center mb-4">Crear Cuenta</h2>

                        <?php if ($success): ?>
                            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
                            <div class="text-center">
                                <a href="login.php" class="btn btn-primary">Iniciar Sesión</a>
                            </div>
                        <?php else: ?>
                            <?php if (!empty($errors['general'])): ?>
                                <div class="alert alert-danger"><?= htmlspecialchars($errors['general']) ?></div>
                            <?php endif; ?>

                            <form method="POST" novalidate>
                                <div class="mb-3">
                                    <label for="nombre" class="form-label">Nombre Completo</label>
                                    <input type="text" class="form-control <?= isset($errors['nombre']) ? 'is-invalid' : '' ?>"
                                           id="nombre" name="nombre" value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>">
                                    <?php if (isset($errors['nombre'])): ?>
                                        <div class="invalid-feedback"><?= htmlspecialchars($errors['nombre']) ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Correo Electrónico</label>
                                    <input type="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                                           id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                                    <?php if (isset($errors['email'])): ?>
                                        <div class="invalid-feedback"><?= htmlspecialchars($errors['email']) ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label">Contraseña</label>
                                    <input type="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                                           id="password" name="password">
                                    <?php if (isset($errors['password'])): ?>
                                        <div class="invalid-feedback"><?= htmlspecialchars($errors['password']) ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="mb-4">
                                    <label for="confirm_password" class="form-label">Confirmar Contraseña</label>
                                    <input type="password" class="form-control <?= isset($errors['confirm_password']) ? 'is-invalid' : '' ?>"
                                           id="confirm_password" name="confirm_password">
                                    <?php if (isset($errors['confirm_password'])): ?>
                                        <div class="invalid-feedback"><?= htmlspecialchars($errors['confirm_password']) ?></div>
                                    <?php endif; ?>
                                </div>

                                <button type="submit" class="btn btn-primary w-100">Registrarse</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 🚀 Scripts Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
