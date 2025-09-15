<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require_once '../config/database.php';

    $nombre   = trim($_POST['nombre']);
    $email    = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);
    $mensaje  = trim($_POST['mensaje']);

    // Validar básico
    if ($nombre && $email && $telefono && $mensaje) {
        // Guardar en la base de datos
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("INSERT INTO mensajes_contacto (nombre, email, telefono, mensaje) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nombre, $email, $telefono, $mensaje);
        $stmt->execute();

        // Enviar correo
        $destinatario = "pastecielito12@gmail.com";
        $asunto = "Nuevo mensaje de contacto";
        $cuerpo = "📩 Nuevo mensaje desde Pastelería Cielito:\n\n"
                . "👤 Nombre: $nombre\n"
                . "📧 Correo: $email\n"
                . "📱 Celular: $telefono\n"
                . "📝 Mensaje:\n$mensaje";

        // Enviar con mail()
        $headers = "From: contacto@pasteleriacielito.com";
        @mail($destinatario, $asunto, $cuerpo, $headers);

        // Redirigir con éxito
        header("Location: contacto.php?enviado=1");
        exit();
    } else {
        header("Location: contacto.php?error=1");
        exit();
    }
} else {
    header("Location: contacto.php");
    exit();
}
?>
