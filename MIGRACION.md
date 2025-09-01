# Guía de Migración al Sistema Seguro ESCADA ESP32

Este documento proporciona instrucciones paso a paso para migrar del sistema actual ESCADA ESP32 a la versión segura con autenticación, autorización y protección contra vulnerabilidades.

## Índice
1. [Preparación Previa](#1-preparación-previa)
2. [Instalación de las Tablas de Seguridad](#2-instalación-de-las-tablas-de-seguridad)
3. [Migración de Usuarios](#3-migración-de-usuarios)
4. [Configuración de Puntos de Acceso](#4-configuración-de-puntos-de-acceso)
5. [Migración de API](#5-migración-de-api)
6. [Verificación de Seguridad](#6-verificación-de-seguridad)
7. [Solución de Problemas](#7-solución-de-problemas)

## 1. Preparación Previa

Antes de iniciar la migración, realice las siguientes tareas:

### 1.1 Respaldo de Datos
```sql
-- Exportar base de datos actual
mysqldump -u [usuario] -p [nombre_base_datos] > escada_esp32_backup.sql
```

### 1.2 Verificación de Estructura
- Confirme que todos los archivos de la implementación segura están presentes
- Revise la estructura de carpetas y que las rutas sean correctas

### 1.3 Requisitos del Servidor
- PHP 7.4 o superior
- MySQL 5.7 o superior
- Módulo mysqli habilitado
- Permisos de escritura en el directorio de la aplicación

## 2. Instalación de las Tablas de Seguridad

### 2.1 Crear Tablas de Seguridad
Ejecute el script SQL de creación de tablas:

```bash
mysql -u [usuario] -p [nombre_base_datos] < sql/security_tables.sql
```

También puede importarlo desde phpMyAdmin o ejecutar manualmente el contenido del archivo `sql/security_tables.sql`.

### 2.2 Verificar Instalación
Verifique que las siguientes tablas se hayan creado correctamente:
- `usuarios`
- `login_attempts`
- `active_sessions`
- `audit_log`

## 3. Migración de Usuarios

### 3.1 Crear Usuario Administrador
Si no usó el script que crea un usuario administrador por defecto, cree uno manualmente:

```sql
INSERT INTO usuarios (username, password, email, role, active, created_at, updated_at) 
VALUES ('admin', '$2y$10$V.O3C5SZjpzr2PZI/HyeGeJHFAAJzPv0A5svNXvTu5PnJ/FcCYdPu', 'admin@localhost', 'admin', 1, NOW(), NOW());
```

La contraseña predeterminada es `admin123` (debe cambiarla después del primer inicio de sesión).

### 3.2 Migración de Usuarios Existentes
Si tiene usuarios existentes en algún sistema anterior, puede migrarlos con el siguiente script:

```php
<?php
// Guarde este código como migrate_users.php y ejecútelo una vez
require_once 'src/Security/UserService.php';
require_once 'src/Models/Database.php';

$userService = new UserService();
$db = Database::getInstance()->getConnection();

// Obtenga usuarios de su tabla antigua
$sql = "SELECT id, username, password, email FROM old_users";
$result = $db->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        try {
            // Si la contraseña no está en formato bcrypt, hashearla
            $password = $row['password'];
            if (strlen($password) != 60 || substr($password, 0, 4) !== '$2y$') {
                $password = password_hash($password, PASSWORD_BCRYPT);
            }
            
            $userService->createUser([
                'username' => $row['username'],
                'password' => $password,
                'email' => $row['email'] ?? $row['username'] . '@localhost',
                'role' => 'operador', // Asigne el rol apropiado
                'active' => 1
            ]);
            
            echo "Usuario {$row['username']} migrado correctamente<br>";
        } catch (Exception $e) {
            echo "Error al migrar usuario {$row['username']}: " . $e->getMessage() . "<br>";
        }
    }
}

echo "Migración completada";
?>
```

## 4. Configuración de Puntos de Acceso

### 4.1 Reemplazar Login
Reemplace su archivo de login actual por el nuevo sistema seguro:

1. Haga una copia de respaldo de su login actual
```bash
cp login.php login.php.bak
```

2. Copie el nuevo login seguro
```bash
cp login_secure.php login.php
```

### 4.2 Actualizar Página Principal
Actualice su página principal para incluir la verificación de autenticación:

1. Edite su `index.php` y agregue al inicio:
```php
<?php
session_start();
require_once 'src/Middleware/AuthMiddleware.php';

// Verificar autenticación
AuthMiddleware::verificarAutenticacion();

// Resto de su código...
?>
```

### 4.3 Configurar .htaccess
Cree o actualice el archivo .htaccess en la raíz:

```
# Proteger archivos críticos
<FilesMatch "^(database\.php|config\.php|.*\.sql)$">
    Order Allow,Deny
    Deny from all
</FilesMatch>

# Bloquear acceso a los directorios
Options -Indexes

# Proteger acceso a la carpeta src
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^src/ - [F,L]
</IfModule>
```

## 5. Migración de API

### 5.1 Proteger Endpoints API
Para cada archivo API, agregue el código de verificación al inicio:

```php
<?php
// Iniciar sesión
session_start();

// Incluir middleware
require_once __DIR__ . '/../src/Middleware/AuthMiddleware.php';
require_once __DIR__ . '/../src/Security/AuthorizationService.php';

// Verificar autenticación (sin redirección para API)
AuthMiddleware::verificarAutenticacion(false);

// Para endpoints que requieren permisos específicos
if (!AuthorizationService::tienePermiso('nombre_permiso')) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'No tiene permisos para esta acción']);
    exit;
}

// Resto del código de la API...
?>
```

### 5.2 Agregar Verificación CSRF para Operaciones POST
Para operaciones que modifican datos:

```php
<?php
// Verificar token CSRF para POST
require_once __DIR__ . '/../src/Security/CsrfService.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!CsrfService::verificarToken($_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        echo json_encode(['success' => false, 'error' => 'Token de seguridad inválido']);
        exit;
    }
}

// Resto del código...
?>
```

## 6. Verificación de Seguridad

### 6.1 Lista de Verificación
- [ ] Iniciar sesión como administrador
- [ ] Verificar que se puedan crear usuarios
- [ ] Verificar que las páginas requieran autenticación
- [ ] Verificar que los usuarios sin permisos no puedan acceder a áreas restringidas
- [ ] Verificar que los tokens CSRF funcionen correctamente
- [ ] Comprobar que los datos sensibles no sean accesibles directamente
- [ ] Verificar que la auditoría registre los eventos principales

### 6.2 Probar Protecciones
- Intente acceder a páginas sin autenticación
- Intente usar roles sin permisos
- Intente modificar datos sin tokens CSRF válidos

## 7. Solución de Problemas

### 7.1 Errores Comunes
- **Error de inicio de sesión**: Verifique que la tabla `usuarios` se ha creado correctamente y que contiene al menos un usuario.
- **Error en permisos**: Revise que los roles y permisos en `AuthorizationService.php` estén correctamente configurados.
- **Error en tokens CSRF**: Asegúrese de que todas las solicitudes POST incluyan el token generado por `CsrfService::generarToken()`.
- **Error en la estructura de archivos**: Revise que las rutas de inclusión (require_once) sean correctas según su estructura de directorios.

### 7.2 Obtener Ayuda
Si tiene problemas durante la migración, revise:
- El registro de errores de PHP (`php_error.log`)
- El registro de errores del servidor web
- La auditoría del sistema en la tabla `audit_log`

### 7.3 Recuperación de Emergencia
Si necesita volver al sistema anterior:
1. Restaure la base de datos desde su respaldo
2. Restaure los archivos modificados desde sus copias de respaldo

## Consideraciones de Seguridad Adicionales

- Cambie la contraseña del usuario administrador predeterminado inmediatamente después de la instalación.
- Configure correctamente los permisos de archivos en el servidor web.
- Mantenga actualizado el sistema operativo y software del servidor.
- Habilite HTTPS para todas las comunicaciones.
- Implemente límites de tasa para prevenir ataques de fuerza bruta.
