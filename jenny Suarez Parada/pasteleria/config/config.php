<?php
// Configuración de entorno (desarrollo/producción)
define('ENVIRONMENT', 'development'); // Cambiar a 'production' en servidor real

// Configuración de sesión segura
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', ENVIRONMENT === 'production' ? 1 : 0);
ini_set('session.use_strict_mode', 1);
ini_set('session.cookie_samesite', 'Strict');

// Configuración de errores
if (ENVIRONMENT === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ini_set('log_errors', 1);
    ini_set('error_log', __DIR__ . '/../logs/php_errors.log');
} else {
    error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', __DIR__ . '/../logs/php_errors.log');
}

// Configuración de zona horaria
date_default_timezone_set('America/Mexico_City');

// Rutas base
define('BASE_URL', 'http://' . $_SERVER['HTTP_HOST'] . '/pasteleria');
define('ASSETS_URL', BASE_URL . '/assets');
define('UPLOADS_DIR', __DIR__ . '/../assets/uploads');
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB

// Configuración de correo
define('MAIL_FROM', 'no-reply@pasteleriadelicia.com');
define('MAIL_FROM_NAME', 'Pastelería Delicia');

// Configuración de seguridad
define('CSRF_TOKEN_EXPIRE', 3600); // 1 hora
define('PASSWORD_RESET_EXPIRE', 1800); // 30 minutos

// Autocargador de clases (opcional)
spl_autoload_register(function ($class_name) {
    $file = __DIR__ . '/../classes/' . str_replace('\\', '/', $class_name) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Inicialización segura de sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'name' => 'PasteleriaSessID',
        'cookie_lifetime' => 86400, // 1 día
        'cookie_httponly' => true,
        'cookie_secure' => ENVIRONMENT === 'production',
        'use_strict_mode' => true,
        'sid_length' => 128,
        'sid_bits_per_character' => 6,
        'gc_maxlifetime' => 14400 // 4 horas
    ]);
}

// Función para generar tokens CSRF
function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $_SESSION['csrf_token_time'] = time();
    }
    return $_SESSION['csrf_token'];
}

// Función para validar tokens CSRF
function validateCsrfToken($token) {
    if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        return false;
    }
    
    // Verificar expiración (opcional)
    if (time() - $_SESSION['csrf_token_time'] > CSRF_TOKEN_EXPIRE) {
        unset($_SESSION['csrf_token'], $_SESSION['csrf_token_time']);
        return false;
    }
    
    return true;
}

// Función para sanitizar datos
function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}
?>