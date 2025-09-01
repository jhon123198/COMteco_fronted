<?php
/**
 * Diagnóstico detallado del ESP32 WT32
 * Para identificar el problema con HTTP 500
 */

echo "<h2>🔧 Diagnóstico Detallado ESP32 - Error HTTP 500</h2>";
echo "<hr>";

$ip = "192.168.100.228";
$token = "Tupuraya-PRINCIPAL_WT32";

echo "<h3>📋 Información:</h3>";
echo "<ul>";
echo "<li><strong>IP ESP32:</strong> $ip</li>";
echo "<li><strong>Token:</strong> $token</li>";
echo "<li><strong>Problema:</strong> HTTP 500 Internal Server Error</li>";
echo "</ul>";

// 1. Test básico de conectividad
echo "<h3>🌐 1. Test de Conectividad</h3>";
$context = stream_context_create([
    'http' => [
        'method' => 'GET',
        'timeout' => 3,
        'ignore_errors' => true
    ]
]);

$start = microtime(true);
$response = @file_get_contents("http://$ip/", false, $context);
$time = round((microtime(true) - $start) * 1000, 2);

if ($response !== false) {
    echo "✅ <strong>ESP32 responde en {$time}ms</strong><br>";
    echo "<strong>Respuesta:</strong> " . htmlspecialchars(substr($response, 0, 200)) . "...<br>";
} else {
    echo "❌ <strong>ESP32 no responde</strong><br>";
}

// 2. Test del endpoint /status
echo "<h3>📊 2. Test /status</h3>";
$response = @file_get_contents("http://$ip/status", false, $context);
if ($response !== false) {
    echo "✅ <strong>/status funciona:</strong><br>";
    echo "<pre>" . htmlspecialchars($response) . "</pre>";
} else {
    echo "❌ <strong>/status no disponible</strong><br>";
}

// 3. Test POST /activar con token CORRECTO
echo "<h3>✅ 3. Test POST /activar con TOKEN CORRECTO</h3>";
$context_correct = stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
        'content' => "token=" . urlencode($token),
        'timeout' => 10,
        'ignore_errors' => true
    ]
]);

echo "<strong>Enviando:</strong> token=$token<br>";
$start = microtime(true);
$response = @file_get_contents("http://$ip/activar", false, $context_correct);
$time = round((microtime(true) - $start) * 1000, 2);

$httpCode = "200";
if (isset($http_response_header)) {
    foreach ($http_response_header as $header) {
        if (preg_match('/HTTP\/\d\.\d\s+(\d+)/', $header, $matches)) {
            $httpCode = $matches[1];
            break;
        }
    }
}

echo "<strong>Tiempo de respuesta:</strong> {$time}ms<br>";
echo "<strong>Código HTTP:</strong> $httpCode<br>";

if ($response !== false) {
    echo "<strong>Respuesta:</strong> " . htmlspecialchars($response) . "<br>";
    
    if ($httpCode == "500") {
        echo "🚨 <strong>ERROR 500 DETECTADO - PROBLEMA INTERNO EN ESP32</strong><br>";
    } else if (strpos($response, "✅") !== false) {
        echo "🎉 <strong>¡ACTIVACIÓN EXITOSA!</strong><br>";
    } else if (strpos($response, "🔒") !== false) {
        echo "🔒 <strong>Token rechazado</strong><br>";
    }
} else {
    $error = error_get_last();
    echo "❌ <strong>Error de conexión:</strong> " . $error['message'] . "<br>";
}

// 4. Mostrar headers completos
echo "<h4>📋 Headers de respuesta completos:</h4>";
if (isset($http_response_header)) {
    echo "<pre>";
    foreach ($http_response_header as $header) {
        echo htmlspecialchars($header) . "\n";
    }
    echo "</pre>";
} else {
    echo "No hay headers disponibles<br>";
}

echo "<hr>";

// 5. Diagnóstico final
echo "<h3>🔍 Diagnóstico y Recomendaciones:</h3>";
echo "<ol>";
echo "<li><strong>Si HTTP 500 persiste:</strong> Hay un error interno en el código del ESP32</li>";
echo "<li><strong>Posibles causas del HTTP 500:</strong>";
echo "<ul>";
echo "<li>Problema de memoria en el ESP32</li>";
echo "<li>Error en el parsing del token</li>";
echo "<li>Problema con UART entre maestro y esclavo</li>";
echo "<li>Excepción no manejada en el código</li>";
echo "</ul></li>";
echo "<li><strong>Soluciones:</strong>";
echo "<ul>";
echo "<li><strong>REINICIAR EL ESP32</strong> (desconectar/conectar alimentación)</li>";
echo "<li>Verificar el puerto serie del ESP32 para ver logs de error</li>";
echo "<li>Revisar conexión UART entre maestro y esclavo</li>";
echo "</ul></li>";
echo "</ol>";

echo "<p><strong>Test completado:</strong> " . date('Y-m-d H:i:s') . "</p>";
?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; }
h3 { color: #2c5aa0; border-bottom: 2px solid #ddd; padding-bottom: 5px; }
h4 { color: #5a7ba0; }
pre { background: #f5f5f5; padding: 10px; border-radius: 5px; overflow-x: auto; }
ul, ol { line-height: 1.6; }
</style>
