# 🔐 GUÍA DE PRUEBAS - ACTIVACIÓN REMOTA DE CHAPAS
## Sistema ESCADA ESP32

### 🎯 **¿Cómo probar la apertura remota?**

## **OPCIÓN 1: SIMULADOR LOCAL (Recomendado para desarrollo)**

### 1️⃣ **Iniciar el Simulador**
```powershell
# Terminal 1 - Simulador ESP32
cd "c:\xampp\htdocs\ESCADA_ESP32\tools"
php -S 127.0.0.1:8000 esp32_simulator.php
```

### 2️⃣ **Abrir página de pruebas**
Visita: `http://localhost/ESCADA_ESP32/test_activacion_chapas.html`

### 3️⃣ **Configurar y probar**
1. **Configuración**:
   - IP: `127.0.0.1:8000`
   - Token: `abc123`
   - Modo: **Simulador Local**

2. **Hacer pruebas**:
   - Clic en "🚀 Iniciar Simulador"
   - Clic en "🔍 Test Conectividad" 
   - Clic en "🔓 Activar Chapa"

### 4️⃣ **Resultado esperado**
```
✅ CHAPA ACTIVADA - ESP32 SIMULATOR
Token: abc123...
Timestamp: 2025-08-17 21:52:15
Relé activado por 3 segundos
```

---

## **OPCIÓN 2: ESP32 REAL (Para dispositivos físicos)**

### 1️⃣ **Verificar conectividad**
```powershell
# Probar ping al ESP32
ping 192.168.100.20

# O usar diagnóstico web
http://localhost/ESCADA_ESP32/tools/test_esp32_connection.php?ip=192.168.100.20
```

### 2️⃣ **Configurar en página de pruebas**
1. **Configuración**:
   - IP: `192.168.100.X` (IP real del ESP32)
   - Token: (token real del dispositivo)
   - Modo: **ESP32 Real**

2. **Probar conectividad** antes de activar chapa

### 3️⃣ **Activar desde la interfaz principal**
1. Ve a: `http://localhost/ESCADA_ESP32/`
2. Clic en "Ver Nodo" de cualquier base
3. Busca un nodo y clic en "🔐 Abrir Chapa"

---

## **OPCIÓN 3: MANUAL/POSTMAN (Para debugging)**

### 1️⃣ **Test con cURL/PowerShell**
```powershell
# Probar API directamente
$body = @{
    ip = "127.0.0.1:8000"
    token = "abc123"
}

Invoke-WebRequest -Uri "http://localhost/ESCADA_ESP32/api/activar_chapa.php" -Method POST -Body $body
```

### 2️⃣ **Test con Postman**
- **URL**: `http://localhost/ESCADA_ESP32/api/activar_chapa.php`
- **Método**: POST
- **Body** (form-data):
  - `ip`: `127.0.0.1:8000`
  - `token`: `abc123`

---

## **🔧 DEBUGGING Y SOLUCIÓN DE PROBLEMAS**

### **Errores Comunes**

#### ❌ Error 400: "Parámetros faltantes"
**Causa**: No se enviaron ip o token  
**Solución**: Verificar que el formulario tenga ambos campos

#### ❌ Error 403: "Nodo no autorizado"
**Causa**: IP o token no están en la base de datos  
**Solución**: Verificar datos en tabla `nodos`

#### ❌ Error 503: "No se pudo conectar"
**Causa**: ESP32 no responde  
**Solución**: 
- Verificar que esté encendido
- Comprobar conectividad de red
- Usar simulador para desarrollo

### **Logs para debugging**

#### 1️⃣ **Logs de PHP**
```powershell
# Ver logs de Apache
Get-Content "C:\xampp\apache\logs\error.log" -Tail 10
```

#### 2️⃣ **Logs del simulador**
Los logs del simulador aparecen en la terminal donde lo ejecutaste

#### 3️⃣ **Logs del navegador**
Abrir DevTools (F12) → Console para ver logs JavaScript

---

## **📊 VERIFICACIÓN DE ESTADO**

### **Base de datos**
```sql
-- Ver nodos registrados
SELECT ubicacion, ip, token, estado_puerta, actualizado FROM nodos LIMIT 10;

-- Ver activaciones recientes (si existe la tabla)
SELECT * FROM log_activaciones ORDER BY timestamp DESC LIMIT 5;
```

### **Conectividad de red**
```powershell
# Test rápido de conectividad
Test-NetConnection -ComputerName "192.168.100.20" -Port 80
```

---

## **🚀 PASOS RECOMENDADOS PARA PRIMERA PRUEBA**

### **Para Desarrollo (Simulador)**
1. ✅ Abrir terminal e iniciar simulador
2. ✅ Ir a página de pruebas 
3. ✅ Configurar simulador (IP: 127.0.0.1:8000, Token: abc123)
4. ✅ Test conectividad
5. ✅ Activar chapa
6. ✅ Verificar respuesta exitosa

### **Para Producción (ESP32 Real)**
1. ✅ Verificar ESP32 conectado a red
2. ✅ Hacer ping al dispositivo
3. ✅ Usar tool de diagnóstico web
4. ✅ Probar desde interfaz principal
5. ✅ Verificar en base de datos el cambio de estado

---

## **📁 ARCHIVOS RELACIONADOS**

- **API Principal**: `api/activar_chapa.php`
- **JavaScript**: `js/main_optimized_fixed.js` (función `activarChapa`)
- **Simulador**: `tools/esp32_simulator.php`
- **Diagnóstico**: `tools/test_esp32_connection.php`
- **Página de pruebas**: `test_activacion_chapas.html`

---

## **💡 PRÓXIMOS PASOS**

1. **Crear historial de activaciones** (tabla log_activaciones)
2. **Implementar notificaciones en tiempo real** via WebSocket
3. **Agregar métricas de tiempo de respuesta**
4. **Sistema de alarmas por fallos de conectividad**

---
**🎉 ¡SISTEMA DE ACTIVACIÓN DE CHAPAS FUNCIONANDO!**

Usa el simulador para desarrollo y el ESP32 real para producción.
