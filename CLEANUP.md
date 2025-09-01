# Registro de Limpieza y Optimización - ESCADA ESP32

Fecha: 11 de agosto de 2025

## Archivos movidos a backup_antes_limpieza/

- `index_new.php`
- `index_secure.php`
- `index_simple.php`
- `index_working.php`
- `configuracion_respaldo.php`
- `diagnostico_alertas.php`
- `diagnostico_sistema.php`
- `.htaccess_backup`

## Archivos JavaScript reorganizados

- Archivos obsoletos movidos a `js/backup/`
- `main.js` (corrupto) renombrado a `js/backup/corrupted_main.js`
- `main_fixed.js` copiado a `main.js` (conservando ambos)
- Actualizado `index.php` para usar `main.js` en lugar de `main_fixed.js`

## API - Herramientas de diagnóstico reorganizadas

Movidos a `api/tools/`:
- `debug_puertas.php`
- `test_puertas.php`
- `test_websocket.php`
- `simular_alertas.php`
- `simular_websocket.php`
- `diagnostico.php`

## Archivos de documentación añadidos

- `README.md` - Documentación principal del proyecto
- `old_files/README.md` - Explicación de los archivos antiguos
- `.gitignore` - Para excluir archivos innecesarios en Git
- `CLEANUP.md` - Este registro de limpieza

## Archivos mantenidos para referencia histórica

Carpeta `old_files/` se ha mantenido por su valor histórico, con README explicativo.

## Consolidación de duplicados

Se han consolidado las versiones principales de varios archivos:
- JavaScript: `main.js` como versión principal
- Configuración: `database.php` y `configuracion_nueva.php` como versión principal
- Diagnóstico: Versión completa mantenida, otras movidas a backup

## API - Archivos redundantes movidos a backup

Movidos a `api/backup/`:
- `actualizar_estado_puerta.php` - Reemplazado por `update_door_status.php` 
- `actualizar_umbrales.php` - Reemplazado por la API v1
- `estado_puertas.php` - Funcionalidad integrada en `api.php`
- `obtener_umbrales.php` - Reemplazado por la API v1
- `umbrales.php` - Reemplazado por la API v1

## Siguientes pasos recomendados

1. Eliminar la carpeta `backup_antes_limpieza/` después de verificar estabilidad
2. Considerar implementación de control de versiones (Git)
3. Revisar y actualizar documentación cuando sea necesario
4. Continuar mejorando el sistema de WebSockets para mantener la conectividad
5. Considerar la migración completa a la estructura API v1
