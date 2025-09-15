<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contacto | Pastelería Cielito</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/estilocontacto.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Barra de navegación -->
    <div class="bg-dark">
        <nav class="navbar navbar-expand-lg navbar-dark" style="max-width: 1100px; margin: 0 auto;">
            <div class="container-fluid justify-content-between">
                <h1 class="navbar-brand mb-0" style="font-size: 1.8rem;">
                    <i class="fas fa-birthday-cake me-2 text-pink"></i> Pastelería Cielito
                </h1>
                <div>
                    <a href="../index.php" class="btn btn-outline-light me-2">
                        <i class="fas fa-home me-1"></i> Inicio
                    </a>
                    <a href="contacto.php" class="btn btn-outline-light active">
                        <i class="fas fa-envelope me-1"></i> Contacto
                    </a>
                </div>
            </div>
        </nav>
    </div>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow">
                    <div class="card-body p-4">
                        <h3 class="card-title text-center mb-4">Contáctanos</h3>
                        <form method="POST" action="enviar_contacto.php">
                            <div class="mb-3">
                                <label for="nombre" class="form-label">Nombre</label>
                                <input type="text" class="form-control" name="nombre" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Correo Electrónico</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="telefono" class="form-label">Número de Celular</label>
                                <input type="tel" class="form-control" name="telefono" required pattern="[0-9]{8}" placeholder="Ej: 72832640">
                            </div>
                            <div class="mb-3">
                                <label for="mensaje" class="form-label">Mensaje</label>
                                <textarea class="form-control" name="mensaje" rows="4" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-paper-plane me-1"></i> Enviar Mensaje
                            </button>
                        </form>
                    </div>
                </div>
                <p class="text-center mt-4 text-muted">📍 Visítanos en la Av. Principal #123, Trinidad, Beni</p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
