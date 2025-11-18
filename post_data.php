<?php
// post_data.php - Script receptor de datos del ESP32

// Incluir la configuración y la conexión a la base de datos ($pdo)
// También define la constante API_KEY_SENSOR
include 'config.php'; 

// 1. Verificar el método de la petición: Solo aceptamos POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // Error 405: Método no permitido
    echo "Método no permitido. Usa POST.";
    exit();
}

// 2. Recoger y validar los datos que envía el ESP32
// El ESP32 envía 'litros' (como float) y 'key' (como string)
$litros = $_POST['litros'] ?? null;
$sensor_key = $_POST['key'] ?? null;

if (empty($litros) || empty($sensor_key)) {
    http_response_code(400); // Error 400: Solicitud incorrecta
    echo "Faltan datos (litros o key).";
    exit();
}

// 3. Verificar la clave de seguridad (API Key)
// Compara la clave enviada por el sensor con la definida en config.php
if ($sensor_key !== API_KEY_SENSOR) {
    http_response_code(401); // Error 401: No autorizado
    echo "Clave de API incorrecta.";
    exit();
}

// 4. Guardar los datos en la base de datos
try {
    // Consulta preparada para insertar en la tabla datos_sensor
    $stmt = $pdo->prepare("INSERT INTO datos_sensor (litros_gastados, api_key) VALUES (?, ?)");
    
    // Ejecutar la consulta, asegurando que $litros sea un número flotante
    $stmt->execute([
        (float)$litros,
        $sensor_key
    ]);

    // ÉXITO: Enviar respuesta "OK" que el ESP32 espera
    http_response_code(200);
    echo "OK";

} catch (PDOException $e) {
    // Si hay un error de base de datos
    http_response_code(500); // Error 500: Error interno del servidor
    echo "Error al guardar en BD: " . $e->getMessage();
}
?>