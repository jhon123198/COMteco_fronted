<?php
/**
 * Diagnóstico ESP32 WT32 - Tupuraya-PRINCIPAL
 * IP: 192.168.100.228
 * Token: Tupuraya-PRINCIPAL_WT32
 */
require_once 'database.php';

echo "<h2>🔧 Diagnóstico ESP32 WT32 - Tupuraya-PRINCIPAL</h2>";
echo "<hr>";

// Datos del ESP32
$ip = "192.168.100.228";
$token = "Tupuraya-PRINCIPAL_WT32";

echo "<h3>📋 Información del Nodo:</h3>";
echo "<ul>";
echo "<li><strong>IP:</strong> $ip</li>";
echo "<li><strong>Token:</strong> $token</li>";
echo "<li><strong>Ubicación:</strong> Tupuraya-PRINCIPAL</li>";
echo "</ul>";

// 1. Verificar conectividad básica
echo "<h3>🌐 1. Prueba de Conectividad Básica</h3>";
$ping = shell_exec("ping -n 4 $ip 2>&1");
if (strpos($ping, "TTL=") !== false) {
    echo "✅ <strong>PING EXITOSO</strong> - El ESP32 está accesible en la red<br>";
} else {
    echo "❌ <strong>PING FALLIDO</strong> - El ESP32 no responde a ping<br>";
    echo "<pre>$ping</pre>";
}

// 2. Verificar base de datos
echo "<h3>🗄️ 2. Verificación en Base de Datos</h3>";
try {
    $pdo = Database::connect();
    $stmt = $pdo->prepare("SELECT * FROM nodos WHERE ip = ? AND token = ?");
    $stmt->execute([$ip, $token]);
    $nodo = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($nodo) {
        echo "✅ <strong>NODO ENCONTRADO EN BD</strong><br>";
        echo "<ul>";
        echo "<li>Ubicación: {$nodo['ubicacion']}</li>";
        echo "<li>Puerta: {$nodo['puerta']}</li>";
        echo "<li>Estado: {$nodo['estado']}</li>";
        echo "<li>Última actualización: {$nodo['actualizado']}</li>";
        echo "</ul>";
    } else {
        echo "❌ <strong>NODO NO ENCONTRADO EN BD</strong><br>";
    }
    Database::disconnect();
} catch (Exception $e) {
    echo "❌ <strong>ERROR DE BD:</strong> " . $e->getMessage() . "<br>";
}

// 3. Probar endpoints del ESP32
echo "<h3>🔌 3. Prueba de Endpoints ESP32</h3>";

// Probar endpoint raíz
echo "<h4>📡 Probando GET /</h4>";
$context = stream_context_create([
    'http' => [
        'timeout' => 5,
        'ignore_errors' => true
    ]
]);

$response = @file_get_contents("http://$ip/", false, $context);
if ($response !== false) {
    echo "✅ <strong>Endpoint raíz accesible</strong><br>";
    echo "<strong>Respuesta:</strong> " . htmlspecialchars(substr($response, 0, 200)) . "...<br>";
} else {
    echo "❌ <strong>Endpoint raíz no accesible</strong><br>";
    $error = error_get_last();
    echo "<strong>Error:</strong> " . $error['message'] . "<br>";
}

// Probar endpoint /status si existe
echo "<h4>📊 Probando GET /status</h4>";
$response = @file_get_contents("http://$ip/status", false, $context);
if ($response !== false) {
    echo "✅ <strong>Endpoint /status accesible</strong><br>";
    echo "<strong>Respuesta:</strong> " . htmlspecialchars($response) . "<br>";
} else {
    echo "⚠️ <strong>Endpoint /status no disponible</strong><br>";
}

// 4. Probar activación con diferentes métodos
echo "<h3>🔐 4. Pruebas de Activación</h3>";

// Método 1: POST con token (método actual)
echo "<h4>🔑 Método 1: POST /activar con token</h4>";
$postData = http_build_query(['token' => $token]);
$context1 = stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
        'content' => $postData,
        'timeout' => 10,
        'ignore_errors' => true
    ]
]);

$response1 = @file_get_contents("http://$ip/activar", false, $context1);
$httpCode1 = "200";
if (isset($http_response_header)) {
    foreach ($http_response_header as $header) {
        if (preg_match('/HTTP\/\d\.\d\s+(\d+)/', $header, $matches)) {
            $httpCode1 = $matches[1];
            break;
        }
    }
}

echo "<strong>Código HTTP:</strong> $httpCode1<br>";
if ($response1 !== false) {
    echo "<strong>Respuesta:</strong> " . htmlspecialchars($response1) . "<br>";
    if (strpos($response1, "✅") !== false) {
        echo "🎉 <strong>¡ACTIVACIÓN EXITOSA!</strong><br>";
    } else {
        echo "⚠️ <strong>Respuesta inesperada</strong><br>";
    }
} else {
    $error1 = error_get_last();
    echo "❌ <strong>Error:</strong> " . $error1['message'] . "<br>";
}

// Método 2: GET con token en URL
echo "<h4>🔗 Método 2: GET /activar?token=...</h4>";
$response2 = @file_get_contents("http://$ip/activar?token=" . urlencode($token), false, $context);
if ($response2 !== false) {
    echo "<strong>Respuesta GET:</strong> " . htmlspecialchars($response2) . "<br>";
} else {
    echo "❌ <strong>Método GET no funciona</strong><br>";
}

// Método 3: POST sin datos
echo "<h4>📤 Método 3: POST /activar sin datos</h4>";
$context3 = stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
        'content' => '',
        'timeout' => 5,
        'ignore_errors' => true
    ]
]);

$response3 = @file_get_contents("http://$ip/activar", false, $context3);
if ($response3 !== false) {
    echo "<strong>Respuesta POST vacío:</strong> " . htmlspecialchars($response3) . "<br>";
} else {
    echo "❌ <strong>POST vacío no funciona</strong><br>";
}

// 5. Información adicional
echo "<h3>ℹ️ 5. Información Adicional</h3>";
echo "<h4>🔧 Headers de respuesta del último intento:</h4>";
if (isset($http_response_header)) {
    echo "<pre>";
    foreach ($http_response_header as $header) {
        echo htmlspecialchars($header) . "\n";
    }
    echo "</pre>";
} else {
    echo "No hay headers disponibles<br>";
}

// 6. Recomendaciones
echo "<h3>💡 6. Recomendaciones de Depuración</h3>";
echo "<ol>";
echo "<li><strong>Verificar log del ESP32:</strong> Revisar el puerto serie del ESP32 para ver errores internos</li>";
echo "<li><strong>Verificar código ESP32:</strong> Asegurarse de que el endpoint /activar maneje correctamente el token</li>";
echo "<li><strong>Verificar memoria ESP32:</strong> El error 500 puede ser por falta de memoria</li>";
echo "<li><strong>Revisar validación de token:</strong> Verificar que el ESP32 compare correctamente el token</li>";
echo "<li><strong>Probar reinicio ESP32:</strong> Un reinicio puede resolver problemas temporales</li>";
echo "</ol>";

echo "<hr>";
echo "<p><strong>Diagnóstico completado:</strong> " . date('Y-m-d H:i:s') . "</p>";
?>
