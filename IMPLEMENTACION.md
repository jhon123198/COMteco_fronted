# Implementación del Sistema ESCADA ESP32

## Pasos de Instalación para Escalar a 100+ ESP32

1. **Aplicar cambios de base de datos:**
   ```bash
   mysql -u root -p nodemcu_rfid_iot_projects < db_optimize.sql
   ```

2. **Configurar el código ESP32**

   Añadir al código del ESP32 la siguiente línea en el JSON que envía:
   ```cpp
   json += "\"estado_puerta\":\"" + (digitalRead(DOOR_SENSOR_PIN) == HIGH ? "abierto" : "cerrado") + "\",";
   ```

3. **Optimización de WebSocket**
   
   - Aumentar el número de conexiones simultáneas en ws_server.php:
   ```php
   // Aumentar límites de memoria y tiempo
   ini_set('memory_limit', '256M');
   set_time_limit(0);
   ```

4. **Puesta en producción**
   
   - Usar un servicio como PM2 para mantener el servidor WebSocket activo:
   ```bash
   npm install -g pm2
   pm2 start ws_server.php --name "escada-websocket" --interpreter php
   ```

## Configuración para Alta Disponibilidad

1. **Distribución de carga**
   
   Para sistemas con muchos ESP32, considera usar múltiples servidores WebSocket:
   
   - Servidor principal: 172.16.29.3:8080
   - Servidor secundario: 172.16.29.4:8080
   
   Configurar cada ESP32 para conectarse a un servidor específico basado en su ubicación.

2. **Monitoreo del sistema**
   
   Configurar alertas si:
   - El servidor WebSocket se cae
   - Más de 10 puertas están abiertas simultáneamente
   - La temperatura de cualquier nodo supera 35°C

## Mantenimiento

1. **Limpieza de datos antiguos**
   
   Crear un cron job para eliminar registros antiguos:
   ```bash
   # Ejecutar cada semana, el domingo a las 2am
   0 2 * * 0 php /ruta/a/limpiar_datos.php
   ```

2. **Backups**
   
   Configurar copia de seguridad diaria:
   ```bash
   # Ejecutar diariamente a las 3am
   0 3 * * * mysqldump -u root -p nodemcu_rfid_iot_projects > /backups/escada_$(date +\%Y\%m\%d).sql
   ```

3. **Rotación de logs**
   
   Crear archivo de configuración logrotate:
   ```
   /var/log/apache2/escada*.log {
       daily
       rotate 14
       compress
       delaycompress
       notifempty
       create 640 root adm
   }
   ```

## Consejos de Uso

- Para visualizar correctamente más de 100 nodos, usar el sistema de paginación
- Las alertas solo muestran eventos activos
- Para un análisis histórico, utilizar los reportes
- Revisar periódicamente el espacio en disco para evitar problemas de almacenamiento
