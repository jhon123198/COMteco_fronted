# ESCADA ESP32 - Sistema de Control de Acceso y Monitoreo

ESCADA ESP32 es un sistema completo para monitoreo de temperatura, humedad y control de acceso basado en ESP32 y tecnología RFID.

## Características principales

- 🔒 Control de acceso con tarjetas RFID
- 🌡️ Monitoreo de temperatura en tiempo real
- 💧 Monitoreo de humedad en tiempo real
- 🚪 Estado de puertas (abierto/cerrado)
- 📊 Alertas configurables para umbrales
- 🔔 Notificaciones en tiempo real
- 📱 Interfaz responsiva (móvil y escritorio)
- 🔄 Actualizaciones en tiempo real con WebSockets

## Estructura del proyecto

```
/
├── api/                    # API REST para comunicación con nodos
│   ├── activar_chapa.php   # Activa la chapa electrónica de un nodo
│   ├── api.php             # API principal para datos de nodos
│   ├── detalles_nodo.php   # Detalles de nodos con paginación
│   └── listar_bases.php    # Lista bases con conteo de nodos
├── css/                    # Hojas de estilo
├── js/                     # Scripts JavaScript
│   ├── main.js             # Cliente JavaScript básico
│   ├── main_fixed.js       # Versión mejorada con soporte para estado de puertas
│   └── main_optimized.js   # Cliente JavaScript optimizado para 100+ nodos
├── src/                    # Código fuente backend
│   ├── Controllers/        # Controladores
│   ├── Middleware/         # Middleware de autenticación y CSRF
│   ├── Models/             # Modelos de datos
│   ├── Security/           # Servicios de seguridad
│   └── Services/           # Servicios auxiliares
├── templates/              # Plantillas HTML
├── tools/                  # Herramientas de mantenimiento
│   ├── diagnostico_api.php # Diagnóstico de APIs
│   └── system_check.php    # Verificación del sistema
├── ws/                     # Servidor WebSocket
│   └── ws_server.php       # Implementación del servidor WebSocket
└── vendor/                 # Dependencias de Composer
```

## Requisitos del sistema

- PHP 7.4+ con extensiones PDO, JSON, WebSocket
- MySQL 5.7+ o MariaDB 10.2+
- Servidor Web (Apache, Nginx)
- Node.js (opcional, para algunas herramientas)

## Instalación

1. Clonar este repositorio en la carpeta web:
```bash
git clone https://github.com/yourusername/ESCADA_ESP32.git
```

2. Instalar dependencias:
```bash
composer install
```

3. Configurar base de datos:
   - Crear base de datos MySQL
   - Importar estructura desde `sql/estructura.sql`
   - Configurar credenciales en `database.php`

4. Iniciar el servidor WebSocket:
```bash
php ws/ws_server.php
```

## Licencia

Este proyecto está licenciado bajo [Licencia MIT](LICENSE).

## Versión Optimizada

El sistema ahora incluye una versión optimizada (`main_optimized.js`) diseñada para manejar más de 100 nodos ESP32 con mejor rendimiento. Esta versión implementa:

- Carga diferida de datos
- Paginación de resultados
- Agrupación por bases
- Optimizaciones de rendimiento
- Mejores alertas visuales

Para implementar la versión optimizada en otras páginas, consulte la guía en `implementar_optimizado.php`.

### Uso de la versión optimizada

Para cambiar a la versión optimizada, modifique las referencias de script en su archivo HTML:

```html
<!-- Cambiar esto -->
<script src="js/main.js"></script>

<!-- Por esto -->
<script src="js/main_optimized.js"></script>
```

### Diagnóstico del Sistema

Para verificar que todas las APIs y componentes necesarios están funcionando correctamente:
```
http://localhost/ESCADA_ESP32/tools/diagnostico_api.php
```

## Estado de la Puerta

El sistema monitorea el estado de las puertas con los siguientes valores:

- `0` = Puerta cerrada
- `1` = Puerta abierta

Las alertas de puertas se muestran automáticamente cuando una puerta permanece abierta durante más de 2 minutos.

## Contacto

Para soporte o consultas, contactar a [tu-email@dominio.com](mailto:tu-email@dominio.com)
