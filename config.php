<?php
// config.php - Configuración completa para MySQL

try {
    // 1. Crear la base de datos 'sistema_login' si no existe
    $pdo_temp = new PDO("mysql:host=localhost", "root", "");
    $pdo_temp->exec("CREATE DATABASE IF NOT EXISTS sistema_login");
    $pdo_temp = null;
    
    // 2. Conectar a la base de datos específica
    $pdo = new PDO(
        "mysql:host=localhost;dbname=sistema_login;charset=utf8", 
        "root", 
        "",
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );

    // 3. Crear tabla 'usuarios' si no existe (Necesaria para login.php/register.php)
    $pdo->exec("CREATE TABLE IF NOT EXISTS usuarios (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(100) NOT NULL,
        email VARCHAR(150) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // 4. Crear tabla 'datos_sensor' si no existe (Donde se guardan los datos del ESP32)
    // El campo 'api_key' guardará el '123456' que nos sirve para identificar la fuente.
    $pdo->exec("CREATE TABLE IF NOT EXISTS datos_sensor (
        id INT AUTO_INCREMENT PRIMARY KEY,
        litros_gastados FLOAT NOT NULL,
        api_key VARCHAR(50) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // 5. Definir la clave de seguridad (API KEY) para el ESP32
    // Esta clave es lo único que el sistema necesita para aceptar el POST del sensor.
    define('API_KEY_SENSOR', '123456'); 

} catch(PDOException $e) {
    // Si hay un error de conexión, se detiene la ejecución.
    http_response_code(500);
    echo "Error de conexión a la base de datos: " . $e->getMessage();
    exit();
}
?>