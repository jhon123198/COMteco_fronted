<?php
/**
 * Script para implementar main_optimizado.js en otras páginas
 * Este archivo proporciona instrucciones y código necesario para 
 * integrar la versión optimizada del cliente JavaScript
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Implementación de main_optimizado.js</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', Arial, sans-serif;
      background-color: #1c2234;
      color: #e8fcff;
      line-height: 1.6;
      padding: 20px;
    }
    .container {
      max-width: 1200px;
      margin: 0 auto;
    }
    h1, h2, h3 {
      color: #03e3ff;
    }
    pre {
      background: #131b2e;
      color: #e1f5fe;
      padding: 15px;
      border-radius: 8px;
      overflow-x: auto;
    }
    .code-block {
      font-family: 'Consolas', 'Courier New', monospace;
      margin: 15px 0;
    }
    .card {
      background: #1e2d44;
      border: none;
      border-radius: 10px;
      margin-bottom: 20px;
    }
    .card-header {
      background: #2a3f5f;
      color: #03e3ff;
      font-weight: bold;
      border-radius: 10px 10px 0 0;
    }
    .btn-primary {
      background: #03e3ff;
      border: none;
      color: #1c2234;
    }
    .btn-primary:hover {
      background: #00b8d4;
      color: #1c2234;
    }
    .alert {
      border-radius: 8px;
    }
  </style>
</head>
<body>
  <div class="container my-4">
    <h1>Implementación de main_optimizado.js</h1>
    <p class="lead">Este documento explica cómo implementar la versión optimizada del sistema en diferentes páginas.</p>
    
    <div class="alert alert-info">
      <strong>Importante:</strong> El archivo main_optimizado.js está diseñado para manejar sistemas con más de 100 nodos ESP32 
      de manera eficiente. Implementa carga diferida, paginación y optimizaciones de rendimiento.
    </div>
    
    <div class="card mb-4">
      <div class="card-header">1. Requisitos del sistema</div>
      <div class="card-body">
        <p>Para implementar correctamente main_optimizado.js, necesitas:</p>
        <ul>
          <li>Archivos API en funcionamiento:
            <ul>
              <li><code>api/listar_bases.php</code> - Lista bases con conteo de nodos</li>
              <li><code>api/detalles_nodo.php</code> - Detalles de nodos con paginación</li>
              <li><code>api/activar_chapa.php</code> - Para activar chapas remotamente</li>
            </ul>
          </li>
          <li>Estructura HTML compatible como se muestra abajo</li>
          <li>Bibliotecas frontend requeridas: Bootstrap 5.3+, SweetAlert2, Animate.css</li>
        </ul>
      </div>
    </div>
    
    <div class="card mb-4">
      <div class="card-header">2. Estructura HTML necesaria</div>
      <div class="card-body">
        <p>Para que main_optimizado.js funcione correctamente, necesitas estos elementos HTML:</p>
        
        <h5>Alertas separadas por tipo</h5>
        <pre class="code-block">
&lt;!-- Contenedor de alertas dividido en secciones --&gt;
&lt;div class="alert-container mb-4"&gt;
  &lt;h5 class="text-info mb-2"&gt;&lt;i class="bi bi-thermometer-half"&gt;&lt;/i&gt; Alertas de Temperatura/Humedad&lt;/h5&gt;
  &lt;div id="alertZone" class="mb-3"&gt;&lt;/div&gt;
  
  &lt;h5 class="text-warning mb-2"&gt;&lt;i class="bi bi-door-open"&gt;&lt;/i&gt; Alertas de Puertas&lt;/h5&gt;
  &lt;div id="alertZonePuertas" class="mb-3"&gt;&lt;/div&gt;
&lt;/div&gt;</pre>

        <h5>Tabla de bases con soporte para contador de activos</h5>
        <pre class="code-block">
&lt;div class="table-responsive"&gt;
  &lt;table class="table table-bordered text-center align-middle"&gt;
    &lt;thead class="table-success text-dark"&gt;
      &lt;tr&gt;
        &lt;th&gt;📍 URA Base&lt;/th&gt;
        &lt;th&gt;⚙️ Estado y Acciones&lt;/th&gt;
      &lt;/tr&gt;
    &lt;/thead&gt;
    &lt;tbody id="tablaNodos"&gt;
      &lt;!-- Generado dinámicamente por main_optimizado.js --&gt;
    &lt;/tbody&gt;
  &lt;/table&gt;
&lt;/div&gt;</pre>

        <h5>Modal para ver detalles de nodos</h5>
        <pre class="code-block">
&lt;div class="modal fade" id="modalNodo" tabindex="-1" aria-labelledby="modalNodoLabel" aria-hidden="true"&gt;
  &lt;div class="modal-dialog modal-xl modal-dialog-scrollable"&gt;
    &lt;div class="modal-content text-white"&gt;
      &lt;div class="modal-header border-info"&gt;
        &lt;h5 class="modal-title" id="modalNodoLabel"&gt;
          &lt;i class="bi bi-hdd-network text-info"&gt;&lt;/i&gt; Detalles de URA
        &lt;/h5&gt;
        &lt;button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"&gt;&lt;/button&gt;
      &lt;/div&gt;
      &lt;div class="modal-body pb-1"&gt;
        &lt;h6 id="nodoUbicacion" class="text-info"&gt;&lt;/h6&gt;
        &lt;div class="row g-3" id="nodoDetalle"&gt;
          &lt;!-- Generado dinámicamente por main_optimizado.js --&gt;
        &lt;/div&gt;
      &lt;/div&gt;
    &lt;/div&gt;
  &lt;/div&gt;
&lt;/div&gt;</pre>
      </div>
    </div>
    
    <div class="card mb-4">
      <div class="card-header">3. Scripts necesarios</div>
      <div class="card-body">
        <p>Incluye los siguientes scripts al final de tu HTML:</p>
        <pre class="code-block">
&lt;!-- SCRIPTS: Bootstrap, SweetAlert2 y main_optimizado.js --&gt;
&lt;script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"&gt;&lt;/script&gt;
&lt;script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"&gt;&lt;/script&gt;
&lt;script src="js/main_optimizado.js"&gt;&lt;/script&gt;</pre>
      </div>
    </div>
    
    <div class="card mb-4">
      <div class="card-header">4. Estilos CSS requeridos</div>
      <div class="card-body">
        <p>Asegúrate de incluir los siguientes estilos para las alertas y animaciones:</p>
        <pre class="code-block">
&lt;link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" /&gt;
&lt;link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" /&gt;
&lt;link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet"&gt;

&lt;style&gt;
  /* Alerts con estilos mejorados */
  .alert {
    border: none;
    border-left: 5px solid;
    border-radius: 8px;
    margin-bottom: 12px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.15);
    backdrop-filter: blur(5px);
    animation-duration: 0.7s;
  }
  .alert-danger { 
    background: linear-gradient(90deg, #f4433611 80%, #bb002c12 100%); 
    border-left-color: #ff4a4a;
    color: #ff6770;
  }
  .alert-warning { 
    background: linear-gradient(90deg, #ff980020 80%, #ff980015 100%); 
    border-left-color: #ffc107;
    color: #ffd166; 
  }
  .alert-info { 
    background: linear-gradient(90deg, #00bcd415 80%, #03a9f410 100%); 
    border-left-color: #03a9f4;
    color: #03e3ff; 
  }
  .alert-primary { 
    background: linear-gradient(90deg, #3f51b515 80%, #3f51b510 100%); 
    border-left-color: #3f51b5;
    color: #90a0ff; 
  }
&lt;/style&gt;</pre>
      </div>
    </div>
    
    <div class="card mb-4">
      <div class="card-header">5. Otras páginas donde implementar main_optimizado.js</div>
      <div class="card-body">
        <p>Puedes implementar esta versión optimizada en estas otras páginas del sistema:</p>
        <ul>
          <li><strong>dashboard_general.php</strong> - Para mostrar el estado global del sistema</li>
          <li><strong>monitoreo.php</strong> - Para monitoreo en tiempo real de todos los nodos</li>
          <li><strong>admin_panel.php</strong> - Para el panel de administración</li>
          <li><strong>reportes.php</strong> - Para incluir datos en tiempo real en los reportes</li>
        </ul>
        <p>En cada caso, adapta la estructura HTML según las necesidades específicas de la página, pero manteniendo los ID's principales que main_optimizado.js espera encontrar.</p>
      </div>
    </div>
    
    <div class="alert alert-warning">
      <h4><i class="bi bi-exclamation-triangle"></i> Posibles problemas de compatibilidad</h4>
      <p>Si encuentras problemas al implementar main_optimizado.js en otras páginas, verifica:</p>
      <ul>
        <li>Que todos los IDs requeridos existan en el HTML</li>
        <li>Que las APIs devuelvan datos en el formato correcto</li>
        <li>Que todas las bibliotecas requeridas estén cargadas</li>
      </ul>
    </div>
    
    <div class="text-center mt-5">
      <a href="index.php" class="btn btn-primary px-4">Volver al inicio</a>
    </div>
  </div>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
