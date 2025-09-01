<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>✅ PHP funcionando correctamente</h2>";
echo "<p>Versión PHP: " . phpversion() . "</p>";
echo "<p>Servidor: " . $_SERVER['SERVER_SOFTWARE'] . "</p>";
echo "<p>Fecha: " . date('Y-m-d H:i:s') . "</p>";

// Verificar estructura de carpetas críticas
$folders = ['api', 'config', 'js', 'templates', 'database', 'vendor'];
echo "<h3>📁 Estructura de carpetas:</h3>";
foreach ($folders as $folder) {
    $exists = is_dir(__DIR__ . '/' . $folder);
    echo "<p>{$folder}/: " . ($exists ? "✅ Existe" : "❌ No existe") . "</p>";
}

// Verificar archivos críticos
$files = [
    'js/main_optimized_fixed.js',
    'config/database.php', 
    'api/listar_bases.php',
    'api/obtener_umbrales.php'
];
echo "<h3>📄 Archivos críticos:</h3>";
foreach ($files as $file) {
    $exists = file_exists(__DIR__ . '/' . $file);
    echo "<p>{$file}: " . ($exists ? "✅ Existe" : "❌ No existe") . "</p>";
}

phpinfo();
?>