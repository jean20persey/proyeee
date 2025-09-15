<?php
// Configuración de la base de datos
define('DB_HOST', 'localhost');      // Servidor de la base de datos
define('DB_USER', 'pasteleria_user'); // Usuario con permisos limitados
define('DB_PASS', 'jenny_12'); // Reemplaza con la contraseña que configuraste
define('DB_NAME', 'pasteleria');   // Nombre de la base de datos
define('DB_CHARSET', 'utf8mb4');     // Codificación de caracteres

class Database {
    private static $instance = null;
    private $connection;
    
    private function __construct() {
        // Crear conexión usando MySQLi
        $this->connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        // Verificar errores
        if ($this->connection->connect_error) {
            error_log("Error de conexión a la base de datos: " . $this->connection->connect_error);
            die("Error en el sistema. Por favor intente más tarde.");
        }
        
        // Establecer charset
        $this->connection->set_charset(DB_CHARSET);
    }
    
    public static function getInstance() {
        if (!self::$instance) {
            self::$instance = new Database();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->connection;
    }
    
    public function __destruct() {
        if ($this->connection) {
            $this->connection->close();
        }
    }
    
    // Método para consultas preparadas
    public function preparedQuery($sql, $params = [], $types = '') {
        $stmt = $this->connection->prepare($sql);
        if (!$stmt) {
            error_log("Error en preparación de consulta: " . $this->connection->error);
            return false;
        }
        
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        
        return $stmt;
    }
}

// Uso recomendado:
// $db = Database::getInstance()->getConnection();
?>