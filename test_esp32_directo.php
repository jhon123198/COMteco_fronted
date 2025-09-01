<?php
/**
 * Test directo con ESP32 WT32 - Tupuraya-PRINCIPAL
 * IP: 192.168.100.228
 * Token: Tupuraya-PRINCIPAL_WT32
 */

echo "<h2>🔧 Test Directo ESP32 - Tupuraya-PRINCIPAL</h2>";
echo "<hr>";

$ip = "192.168.100.228";
$token = "Tupuraya-PRINCIPAL_WT32";

echo "<h3>📋 Configuración:</h3>";
echo "<ul>";
echo "<li><strong>IP ESP32:</strong> $ip</li>";
echo "<li><strong>Token:</strong> $token</li>";
echo "<li><strong>Endpoints ESP32:</strong> /activar, /status, /stats</li>";
echo "</ul>";

// 1. Test GET raíz
echo "<h3>🌐 1. Test GET raíz (http://$ip/)</h3>";
$context = stream_context_create([
    'http' => [
        'method' => 'GET',
        'timeout' => 5,
        'ignore_errors' => true
    ]
]);

$response = @file_get_contents("http://$ip/", false, $context);
if ($response !== false) {
    echo "✅ <strong>Respuesta recibida:</strong><br>";
    echo "<pre>" . htmlspecialchars(substr($response, 0, 500)) . "</pre>";
} else {
    echo "❌ <strong>Sin respuesta del ESP32</strong><br>";
}

// 2. Test /status
echo "<h3>📊 2. Test GET /status</h3>";
$response = @file_get_contents("http://$ip/status", false, $context);
if ($response !== false) {
    echo "✅ <strong>Estado del ESP32:</strong><br>";
    echo "<pre>" . htmlspecialchars($response) . "</pre>";
    
    // Intentar decodificar JSON
    $status = json_decode($response, true);
    if ($status) {
        echo "<h4>Estado interpretado:</h4>";
        echo "<ul>";
        echo "<li>Nodo activo: " . ($status['node_active'] ? '✅ Sí' : '❌ No') . "</li>";
        echo "<li>Esclavo conectado: " . ($status['slave_connected'] ? '✅ Sí' : '❌ No') . "</li>";
        echo "<li>Ethernet conectado: " . ($status['ethernet_connected'] ? '✅ Sí' : '❌ No') . "</li>";
        echo "<li>Uptime: " . ($status['uptime'] ?? 'N/A') . " segundos</li>";
        echo "<li>Memoria libre: " . ($status['free_memory'] ?? 'N/A') . " bytes</li>";
        echo "</ul>";
    }
} else {
    echo "⚠️ <strong>Endpoint /status no disponible</strong><br>";
}

// 3. Test POST /activar con token correcto
echo "<h3>🔐 3. Test POST /activar (Token correcto)</h3>";
$postData = http_build_query(['token' => $token]);
$context = stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
        'content' => $postData,
        'timeout' => 10,
        'ignore_errors' => true
    ]
]);

echo "<strong>Enviando POST:</strong> token=$token<br>";
$response = @file_get_contents("http://$ip/activar", false, $context);

// Obtener código de respuesta
$httpCode = "200";
if (isset($http_response_header)) {
    foreach ($http_response_header as $header) {
        if (preg_match('/HTTP\/\d\.\d\s+(\d+)/', $header, $matches)) {
            $httpCode = $matches[1];
            break;
        }
    }
}

echo "<strong>Código HTTP:</strong> $httpCode<br>";

if ($response !== false) {
    echo "✅ <strong>Respuesta recibida:</strong><br>";
    echo "<pre>" . htmlspecialchars($response) . "</pre>";
    
    if (strpos($response, "✅") !== false) {
        echo "🎉 <strong>¡ACTIVACIÓN EXITOSA!</strong><br>";
    } else if (strpos($response, "🔒") !== false) {
        echo "🔒 <strong>Token rechazado</strong><br>";
    } else {
        echo "⚠️ <strong>Respuesta inesperada</strong><br>";
    }
} else {
    $error = error_get_last();
    echo "❌ <strong>Error:</strong> " . $error['message'] . "<br>";
}

// 4. Mostrar headers de respuesta
echo "<h4>📋 Headers de respuesta:</h4>";
if (isset($http_response_header)) {
    echo "<pre>";
    foreach ($http_response_header as $header) {
        echo htmlspecialchars($header) . "\n";
    }
    echo "</pre>";
} else {
    echo "No hay headers disponibles<br>";
}

// 5. Test POST /activar con token incorrecto
echo "<h3>🔒 4. Test POST /activar (Token incorrecto)</h3>";
$wrongToken = "token_incorrecto";
$postData = http_build_query(['token' => $wrongToken]);
$context = stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
        'content' => $postData,
        'timeout' => 5,
        'ignore_errors' => true
    ]
]);

$response = @file_get_contents("http://$ip/activar", false, $context);
if ($response !== false) {
    echo "✅ <strong>Respuesta (token incorrecto):</strong><br>";
    echo "<pre>" . htmlspecialchars($response) . "</pre>";
} else {
    echo "❌ <strong>Sin respuesta con token incorrecto</strong><br>";
}

// 6. Test /stats si está disponible
echo "<h3>📈 5. Test GET /stats</h3>";
$response = @file_get_contents("http://$ip/stats", false, $context);
if ($response !== false) {
    echo "✅ <strong>Estadísticas del ESP32:</strong><br>";
    echo "<pre>" . htmlspecialchars($response) . "</pre>";
} else {
    echo "⚠️ <strong>Endpoint /stats no disponible</strong><br>";
}

// 7. Test método GET en /activar (no debería funcionar)
echo "<h3>🚫 6. Test GET /activar (no debería funcionar)</h3>";
$response = @file_get_contents("http://$ip/activar?token=$token", false, $context);
if ($response !== false) {
    echo "⚠️ <strong>GET funciona (inesperado):</strong><br>";
    echo "<pre>" . htmlspecialchars($response) . "</pre>";
} else {
    echo "✅ <strong>GET rechazado correctamente</strong><br>";
}

echo "<hr>";

// 8. Resumen de diagnóstico
echo "<h3>📋 Resumen del Diagnóstico:</h3>";
echo "<ol>";

// Verificar si el ESP32 responde
$esp32_responds = @file_get_contents("http://$ip/", false, $context) !== false;
echo "<li><strong>ESP32 responde:</strong> " . ($esp32_responds ? "✅ Sí" : "❌ No") . "</li>";

// Verificar si /activar acepta POST
echo "<li><strong>Endpoint /activar disponible:</strong> ";
$activar_works = @file_get_contents("http://$ip/activar", false, stream_context_create([
    'http' => ['method' => 'POST', 'content' => 'token=test', 'timeout' => 3, 'ignore_errors' => true]
])) !== false;
echo ($activar_works ? "✅ Sí" : "❌ No") . "</li>";

// Verificar token
echo "<li><strong>Token configurado:</strong> $token</li>";

echo "</ol>";

echo "<h3>💡 Recomendaciones:</h3>";
echo "<ol>";
echo "<li>Si el ESP32 no responde, verificar que esté encendido y conectado</li>";
echo "<li>Si responde pero /activar no funciona, revisar el código del ESP32</li>";
echo "<li>Si todo funciona aquí pero no desde la web, el problema está en la configuración de la web</li>";
echo "<li>Verificar que la base de datos tenga el registro correcto con IP y token exactos</li>";
echo "</ol>";

echo "<p><strong>Test completado:</strong> " . date('Y-m-d H:i:s') . "</p>";
?>

<script>
// Auto-refrescar cada 30 segundos para monitoreo continuo
setTimeout(function() {
    window.location.reload();
}, 30000);
</script>
