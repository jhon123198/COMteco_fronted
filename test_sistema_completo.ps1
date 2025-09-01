#!/usr/bin/env powershell
# Script de pruebas completas para ESCADA ESP32
# Uso: .\test_sistema_completo.ps1

Write-Host "🧪 INICIANDO PRUEBAS COMPLETAS DEL SISTEMA ESCADA ESP32" -ForegroundColor Green
Write-Host "============================================================" -ForegroundColor Green
Write-Host ""

# Función para mostrar resultados
function Show-TestResult {
    param(
        [string]$TestName,
        [bool]$Success,
        [string]$Details = ""
    )
    
    if ($Success) {
        Write-Host "✅ $TestName" -ForegroundColor Green
    } else {
        Write-Host "❌ $TestName" -ForegroundColor Red
    }
    
    if ($Details) {
        Write-Host "   → $Details" -ForegroundColor Gray
    }
}

# Test 1: Verificar Apache
Write-Host "🔧 TEST 1: CONFIGURACIÓN APACHE" -ForegroundColor Cyan
Write-Host "--------------------------------" -ForegroundColor Cyan

try {
    $apacheTest = & "C:\xampp\apache\bin\httpd.exe" -t 2>&1
    if ($apacheTest -like "*Syntax OK*") {
        Show-TestResult "Apache Syntax" $true "Configuración válida"
    } else {
        Show-TestResult "Apache Syntax" $false $apacheTest
    }
} catch {
    Show-TestResult "Apache Syntax" $false "No se pudo ejecutar httpd.exe"
}

Write-Host ""

# Test 2: Verificar sitio principal
Write-Host "🌐 TEST 2: SITIO PRINCIPAL" -ForegroundColor Cyan
Write-Host "---------------------------" -ForegroundColor Cyan

try {
    $response = Invoke-WebRequest -Uri "http://localhost/ESCADA_ESP32/" -Method Head -TimeoutSec 10
    Show-TestResult "Sitio Principal" ($response.StatusCode -eq 200) "HTTP $($response.StatusCode)"
    
    # Verificar headers de seguridad
    $securityHeaders = @{
        "X-Content-Type-Options" = "nosniff"
        "X-Frame-Options" = "DENY"
        "X-XSS-Protection" = "1; mode=block"
    }
    
    foreach ($header in $securityHeaders.GetEnumerator()) {
        if ($response.Headers[$header.Key] -eq $header.Value) {
            Show-TestResult "Header $($header.Key)" $true $header.Value
        } else {
            Show-TestResult "Header $($header.Key)" $false "No encontrado o incorrecto"
        }
    }
} catch {
    Show-TestResult "Sitio Principal" $false $_.Exception.Message
}

Write-Host ""

# Test 3: APIs críticas
Write-Host "🔗 TEST 3: APIs CRÍTICAS" -ForegroundColor Cyan
Write-Host "-------------------------" -ForegroundColor Cyan

$apis = @(
    @{ Url = "http://localhost/ESCADA_ESP32/api/obtener_umbrales.php"; Name = "Obtener Umbrales" },
    @{ Url = "http://localhost/ESCADA_ESP32/api/listar_bases.php"; Name = "Listar Bases" },
    @{ Url = "http://localhost/ESCADA_ESP32/api/api.php"; Name = "API Principal" },
    @{ Url = "http://localhost/ESCADA_ESP32/api/debug_puertas.php"; Name = "Debug Puertas" }
)

foreach ($api in $apis) {
    try {
        $response = Invoke-WebRequest -Uri $api.Url -Method Head -TimeoutSec 5
        Show-TestResult $api.Name ($response.StatusCode -eq 200) "HTTP $($response.StatusCode)"
    } catch {
        Show-TestResult $api.Name $false $_.Exception.Message
    }
}

Write-Host ""

# Test 4: Archivos críticos del frontend
Write-Host "📱 TEST 4: ARCHIVOS FRONTEND" -ForegroundColor Cyan
Write-Host "-----------------------------" -ForegroundColor Cyan

$frontendFiles = @(
    @{ Path = "c:\xampp\htdocs\ESCADA_ESP32\js\main_optimized_fixed.js"; Name = "Main JS" },
    @{ Path = "c:\xampp\htdocs\ESCADA_ESP32\css\style.css"; Name = "CSS Principal" },
    @{ Path = "c:\xampp\htdocs\ESCADA_ESP32\index.php"; Name = "Index PHP" }
)

foreach ($file in $frontendFiles) {
    if (Test-Path $file.Path) {
        Show-TestResult $file.Name $true "Archivo existe"
    } else {
        Show-TestResult $file.Name $false "Archivo no encontrado"
    }
}

Write-Host ""

# Test 5: Validación PHP
Write-Host "🐘 TEST 5: VALIDACIÓN PHP" -ForegroundColor Cyan
Write-Host "--------------------------" -ForegroundColor Cyan

$phpFiles = @(
    "c:\xampp\htdocs\ESCADA_ESP32\index.php",
    "c:\xampp\htdocs\ESCADA_ESP32\api\api.php",
    "c:\xampp\htdocs\ESCADA_ESP32\api\obtener_umbrales.php",
    "c:\xampp\htdocs\ESCADA_ESP32\api\listar_bases.php"
)

foreach ($phpFile in $phpFiles) {
    if (Test-Path $phpFile) {
        try {
            $result = php -l $phpFile 2>&1
            if ($result -like "*No syntax errors*") {
                Show-TestResult "PHP $(Split-Path $phpFile -Leaf)" $true "Sintaxis válida"
            } else {
                Show-TestResult "PHP $(Split-Path $phpFile -Leaf)" $false $result
            }
        } catch {
            Show-TestResult "PHP $(Split-Path $phpFile -Leaf)" $false "Error ejecutando php -l"
        }
    }
}

Write-Host ""

# Test 6: WebSocket (opcional)
Write-Host "🔄 TEST 6: WEBSOCKET (OPCIONAL)" -ForegroundColor Cyan
Write-Host "--------------------------------" -ForegroundColor Cyan

try {
    $wsTest = Test-NetConnection -ComputerName "localhost" -Port 8080 -WarningAction SilentlyContinue
    if ($wsTest.TcpTestSucceeded) {
        Show-TestResult "WebSocket Puerto 8080" $true "Puerto abierto"
    } else {
        Show-TestResult "WebSocket Puerto 8080" $false "Puerto cerrado (ejecuta iniciar_websocket.bat)"
    }
} catch {
    Show-TestResult "WebSocket Puerto 8080" $false "No se pudo verificar"
}

Write-Host ""

# Resumen final
Write-Host "📊 RESUMEN DE PRUEBAS" -ForegroundColor Yellow
Write-Host "=====================" -ForegroundColor Yellow
Write-Host ""
Write-Host "Para abrir las pruebas interactivas, visita:" -ForegroundColor White
Write-Host "http://localhost/ESCADA_ESP32/test_completo_sistema.html" -ForegroundColor Cyan
Write-Host ""
Write-Host "Para iniciar WebSocket (opcional):" -ForegroundColor White
Write-Host ".\iniciar_websocket.bat" -ForegroundColor Cyan
Write-Host ""
Write-Host "🎉 PRUEBAS COMPLETADAS" -ForegroundColor Green
