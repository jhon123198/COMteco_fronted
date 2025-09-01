<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>SCADA ESP32 - Lista de URAS IoT 🔐</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
  <meta name="description" content="Sistema SCADA ESP32 para monitoreo de URAS IoT" />
  <meta name="theme-color" content="#1c2234" />
  <meta name="apple-mobile-web-app-capable" content="yes" />
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent" />
  <!-- Favicon -->
  <link rel="icon" type="image/png" href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACAAAAAgCAYAAABzenr0AAABS2lUWHRYTUw6Y29tLmFkb2JlLnhtcAAAAAAAPD94cGFja2V0IGJlZ2luPSLvu78iIGlkPSJXNU0wTXBDZWhpSHpyZVN6TlRjemtjOWQiPz4KPHg6eG1wbWV0YSB4bWxuczp4PSJhZG9iZTpuczptZXRhLyIgeDp4bXB0az0iQWRvYmUgWE1QIENvcmUgNS42LWMxNDAgNzkuMTYwNDUxLCAyMDE3LzA1LzA2LTAxOjA4OjIxICAgICAgICAiPgogPHJkZjpSREYgeG1sbnM6cmRmPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5LzAyLzIyLXJkZi1zeW50YXgtbnMjIj4KICA8cmRmOkRlc2NyaXB0aW9uIHJkZjphYm91dD0iIi8+CiA8L3JkZjpSREY+CjwveDp4bXBtZXRhPgo8P3hwYWNrZXQgZW5kPSJyIj8+LUNEtwAAAQZJREFUWIXtl0EKwjAQRV/UV/QUXr1L9SBuRFC8hQuhe28g3sBLCMFLuHFhsWTaTlMDMdAPw2Qm+fMJIZMREaYsZdLsH0CuMsxrGxE5iUivxLeIHLLfn4JMVZVP3AK8OK+xrKpVYvwdWE+n/g8A3+QXYBuJXwDHGYAPhWdgngDYxQDGmBawB86Rd04peNs8tYJUEpJyc+DCEGCFd0YMqSAVPwGHuF0ysENsS8QNYB0CGGNqIA9saWjnacCFi5XuVRVAC+yAU2S8RoYNwPLpGkhyZG0iuIi0xphuEEB9Q/ci0viKzL8DZ2AZGbvGAIbugU0yCbEfkZ9fiYP3wTSAydvwBfvfRYVx1mJaAAAAAElFTkSuQmCC" />
  <!-- Bootstrap + Icons + Animate.css + AOS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" crossorigin="anonymous" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet" crossorigin="anonymous">
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet" crossorigin="anonymous"/>
  <style>
    /* Preloader */
    #preloader {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: #121824;
      z-index: 9999;
      display: flex;
      justify-content: center;
      align-items: center;
      transition: opacity 0.5s ease-out, visibility 0.5s;
    }
    .spinner {
      width: 60px;
      height: 60px;
      position: relative;
    }
    .double-bounce1, .double-bounce2 {
      width: 100%;
      height: 100%;
      border-radius: 50%;
      background-color: #36f4fc;
      opacity: 0.6;
      position: absolute;
      top: 0;
      left: 0;
      animation: sk-bounce 2.0s infinite ease-in-out;
    }
    .double-bounce2 {
      animation-delay: -1.0s;
    }
    @keyframes sk-bounce {
      0%, 100% { 
        transform: scale(0.0);
      } 50% { 
        transform: scale(1.0);
      }
    }
    
    /* --- Universal font smoothing and rendering for all browsers --- */
    html, body, .sidebar, .animated-title, .btn, th, td, h1, h2, h3, h4, h5, h6 {
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
      text-rendering: optimizeLegibility;
    }
    
    :root {
      --primary-bg: radial-gradient(circle, #1c2234 60%, #121212 100%);
      --sidebar-bg: linear-gradient(180deg, #162040 60%, #162020 100%);
      --text-color: #e8fcff;
      --accent-color: #36f4fc;
      --accent-shadow: #36f4fc60;
      --card-bg: linear-gradient(120deg,#232e41 70%,#181e2c 100%);
      --card-border: #03e3ff25;
      --table-header-bg: #181e2f;
      --table-cell-bg: #232b3e;
      --table-hover-bg: #222f42b7;
    }

    body {
      background: var(--primary-bg);
      color: var(--text-color);
      font-family: 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
      font-weight: 400;
      min-height: 100vh;
      overflow-x: hidden;
      margin: 0;
      padding: 0;
    }

    .sidebar {
      min-width: 240px; max-width: 260px;
      background: var(--sidebar-bg);
      color: var(--text-color);
      position: fixed; top: 0; left: 0; height: 100vh; z-index: 1002;
      box-shadow: 2px 0 18px rgba(0, 234, 255, 0.08);
      padding-top: 18px;
      transition: all .28s cubic-bezier(.61,.31,.36,1.25);
      border-top-right-radius: 30px;
      border-bottom-right-radius: 30px;
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
    }
    .sidebar .logo-title {
      font-weight: bold;
      font-size: clamp(1.5rem, 4vw, 1.7rem);
      color: var(--accent-color);
      text-shadow: 0 0 10px var(--accent-shadow);
      text-align: center;
      margin-bottom: 32px;
      letter-spacing: .8px;
      animation: tada 1.5s;
    }
    .sidebar .nav-link {
      color: #e6e9f0;
      border-radius: 12px;
      font-weight: 500;
      margin: 5px 10px;
      padding: 12px 22px;
      font-size: 1.09em;
      letter-spacing: .02em;
      transition: all .22s ease;
      cursor: pointer;
      position: relative;
      display: flex;
      align-items: center;
    }
    .sidebar .nav-link.active, .sidebar .nav-link:hover {
      background: linear-gradient(90deg,rgba(3, 227, 255, 0.2) 80%,rgba(3, 227, 255, 0.07) 100%);
      color: var(--accent-color);
      box-shadow: 0 0 10px rgba(9, 248, 232, 0.6);
      font-weight: bold;
      transform: translateX(5px);
    }
    .sidebar .nav-link i { 
      margin-right: 12px;
      font-size: 1.1em;
      transition: transform .3s;
    }
    .sidebar .nav-link:hover i {
      transform: scale(1.2);
    }
    .sidebar hr { 
      border-color: rgba(3, 227, 255, 0.15); 
      margin: 15px 10px;
      opacity: 0.6;
    }
    .sidebar .leyenda span { 
      border-radius: 4px; 
      border: 1px solid rgba(255, 255, 255, 0.2);
      padding: 2px 5px;
      display: inline-block;
      margin: 2px;
    }
    .sidebar .leyenda { 
      font-size: 0.95em; 
      margin: 15px 10px;
      color: rgba(232, 252, 255, 0.8);
    }

    .content-main {
      margin-left: 275px;
      padding: 34px max(20px, min(30px, 4vw)) 20px;
      min-height: 100vh;
      transition: all .3s ease;
      width: calc(100% - 275px);
      max-width: 1600px;
    }
    @media (max-width: 1000px) {
      .sidebar { 
        left: -265px; 
        border-radius: 0 32px 32px 0;
        box-shadow: 0 0 25px rgba(0,0,0,0.3);
      }
      .sidebar.show { 
        left: 0; 
        box-shadow: 0 0 30px rgba(54, 244, 252, 0.2);
      }
      .content-main { 
        margin-left: 0 !important; 
        padding-top: 70px;
        width: 100%;
      }
      .sidebar-toggle { display: block !important;}
    }
    .sidebar-toggle {
      position: fixed; 
      left: 18px; 
      top: 19px; 
      z-index: 1105;
      background: linear-gradient(90deg, #05defc, #02c2df);
      color: #111; 
      border: none; 
      border-radius: 12px;
      font-size: 1.25em; 
      padding: 8px 18px;
      box-shadow: 2px 3px 15px rgba(0, 255, 255, 0.4);
      display: none;
      transition: all .2s ease;
    }
    .sidebar-toggle:hover { 
      background: #00e3ff; 
      transform: translateY(-2px);
      box-shadow: 2px 5px 18px rgba(0, 255, 255, 0.5);
    }

    .animated-title {
      color: var(--accent-color);
      text-shadow: 0 0 10px rgba(54, 244, 252, 0.5), 0 0 20px rgba(25, 191, 255, 0.3);
      font-size: clamp(1.8rem, 5vw, 2.5rem);
      font-weight: bold;
      letter-spacing: 0.5px;
      animation: fadeInDown 1.2s cubic-bezier(.3,.59,.43,1.4);
      margin-bottom: min(1.7rem, 6vh);
      text-align: center;
      position: relative;
      padding-bottom: 15px;
    }
    .animated-title::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 3px;
      background: linear-gradient(90deg, transparent, var(--accent-color), transparent);
      border-radius: 3px;
    }
    .table {
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0,0,0,0.15);
      border-collapse: separate;
      border-spacing: 0;
      margin-bottom: 2rem;
    }
    .table th {
      background-color: var(--table-header-bg);
      color: var(--accent-color);
      border: none;
      padding: 15px;
      font-size: 1.05rem;
      text-transform: uppercase;
      letter-spacing: 1px;
    }
    .table td {
      color: var(--text-color);
      background-color: var(--table-cell-bg);
      vertical-align: middle;
      border: none;
      padding: 15px;
      transition: all .2s ease;
    }
    .table tr:hover td { 
      background: var(--table-hover-bg);
      transform: scale(1.01);
    }
    .modal-content {
      background: linear-gradient(120deg,#1c2534 70%,#18203a 100%);
      color: #fff; 
      border-radius: 18px;
      box-shadow: 0 5px 25px rgba(54, 244, 252, 0.15), 0 2px 10px rgba(26, 26, 42, 0.1);
      border: none;
      overflow: hidden;
    }
    .modal-header { 
      border-bottom: 1.5px solid rgba(3, 227, 255, 0.25); 
      padding: 16px 20px;
    }
    .modal-header .btn-close {
      background: rgba(255, 255, 255, 0.2);
      border-radius: 50%;
      opacity: 1;
      transition: all 0.2s;
      padding: 8px;
    }
    .modal-header .btn-close:hover {
      background: rgba(255, 255, 255, 0.4);
      transform: rotate(90deg);
    }
    .btn {
      border-radius: 10px;
      padding: 9px 18px;
      transition: all 0.3s ease;
      font-weight: 600;
      box-shadow: 0 3px 6px rgba(0, 0, 0, 0.15);
    }
    .btn-warning, .btn-warning:focus {
      background: linear-gradient(90deg,#ffd966 60%, #f3b800 100%) !important;
      color: #222 !important;
      border: none !important;
      font-weight: bold;
      text-shadow: none !important;
    }
    .btn-warning:hover {
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(243, 184, 0, 0.4) !important;
    }
    .btn-info, .btn-info:focus {
      background: linear-gradient(90deg, #36f4fc 80%, #19bfff 100%) !important;
      color: #1b242a !important;
      border: none !important;
      box-shadow: 0 3px 10px rgba(54, 244, 252, 0.3) !important;
      font-weight: bold;
      text-shadow: none !important;
    }
    .btn-info:hover {
      background: #19bfff !important;
      color: #222 !important;
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(54, 244, 252, 0.5) !important;
    }
    .card {
      background: var(--card-bg);
      border-radius: 16px;
      box-shadow: 0 5px 20px rgba(54, 244, 252, 0.15), 0 3px 8px rgba(26, 26, 42, 0.1);
      border: 1.5px solid var(--card-border);
      margin-bottom: 15px;
      transition: all .25s ease;
      overflow: hidden;
    }
    .card:hover { 
      transform: translateY(-8px) scale(1.02) rotate(-1deg);
      box-shadow: 0 12px 25px rgba(54, 244, 252, 0.2);
    }
    .card-header { 
      background: #1e2d44; 
      border-radius: 16px 16px 0 0;
      padding: 15px 20px;
      border-bottom: 1px solid rgba(3, 227, 255, 0.15);
    }
    .swal2-popup { border-radius: 18px !important; }
    
    /* Alertas con estilos mejorados */
    .alert {
      border: none;
      border-left: 5px solid;
      border-radius: 12px;
      margin-bottom: 15px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      animation-duration: 0.8s;
      padding: 15px;
      position: relative;
      overflow: hidden;
    }
    .alert::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(45deg, transparent, rgba(255,255,255,0.05), transparent);
      pointer-events: none;
    }
    .alert-danger { 
      background: linear-gradient(90deg, rgba(244, 67, 54, 0.12) 80%, rgba(187, 0, 44, 0.15) 100%); 
      border-left-color: #ff4a4a;
      color: #ff6770;
    }
    .alert-warning { 
      background: linear-gradient(90deg, rgba(255, 152, 0, 0.15) 80%, rgba(255, 152, 0, 0.12) 100%); 
      border-left-color: #ffc107;
      color: #ffd166; 
    }
    .alert-info { 
      background: linear-gradient(90deg, rgba(0, 188, 212, 0.12) 80%, rgba(3, 169, 244, 0.1) 100%); 
      border-left-color: #03a9f4;
      color: #03e3ff; 
    }
    .alert-primary { 
      background: linear-gradient(90deg, rgba(63, 81, 181, 0.12) 80%, rgba(63, 81, 181, 0.1) 100%); 
      border-left-color: #3f51b5;
      color: #90a0ff; 
    }
    
    /* Badge personalizado para alertas */
    .badge {
      font-size: 0.75em;
      padding: 6px 10px;
      border-radius: 8px;
      font-weight: 500;
      letter-spacing: 0.5px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      transition: all 0.2s ease;
    }
    .badge:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }
    
    /* Contenedor de alertas */
    .alert-container h5 {
      margin-top: 20px;
      font-weight: 600;
      font-size: 1.1rem;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .alert-container h5 i {
      font-size: 1.2em;
    }
    
    /* Animaciones AOS */
    [data-aos]{opacity:0;transition-property:opacity,transform;}
    [data-aos].aos-animate{opacity:1;}
    
    /* Responsive font-size for high DPI devices */
    @media (max-width: 1000px) {
      html {
        font-size: 16px;
      }
      .table {
        font-size: 0.9rem;
      }
    }
    @media (max-width: 600px) {
      html {
        font-size: 15px;
      }
      .card:hover {
        transform: translateY(-5px) scale(1.01);
        rotate: 0;
      }
      .table th, .table td {
        padding: 10px;
      }
      .animated-title {
        font-size: 1.8rem;
      }
    }
    
    /* Soporte para pantallas de alta densidad y modo oscuro */
    @media (pointer: coarse) {
      body { background: #121b2a; }
    }
    @media (prefers-color-scheme: dark) {
      :root {
        --primary-bg: radial-gradient(circle, #1c2234 60%, #121212 100%);
      }
    }
    @media (-webkit-min-device-pixel-ratio: 2), (min-resolution: 192dpi) {
      html, body {
        -webkit-font-smoothing: subpixel-antialiased;
        -moz-osx-font-smoothing: grayscale;
      }
    }
  </style>
</head>
<body>
<!-- Preloader -->
<div id="preloader">
  <div class="spinner">
    <div class="double-bounce1"></div>
    <div class="double-bounce2"></div>
  </div>
</div>

<!-- Toggle menu button (mobile) -->
<button class="sidebar-toggle" style="display:none;" onclick="toggleSidebar()">☰ Menú</button>
<nav id="sideBar" class="sidebar shadow-lg">
  <div class="logo-title"><i class="bi bi-diagram-3-fill"></i> SCADA ESP32</div>
  <a href="index.php" class="nav-link active"><i class="bi bi-diagram-3"></i> Estado de URAS</a>
  <a href="http://192.168.0.114/lector_rfid/registration.php" class="nav-link">
    <i class="bi bi-person-plus"></i> Registrar Tarjeta/Usuario
  </a>
  <a href="http://192.168.0.114/lector_rfid/admin_tarjetas.php" class="nav-link"><i class="bi bi-key"></i> Asignar Permisos RFID</a>
  <a href="http://192.168.0.114/lector_rfid/user%20data.php" class="nav-link"><i class="bi bi-people"></i> Editar Usuarios</a>
  <a href="http://192.168.0.114/lector_rfid/dashboard_general.php" class="nav-link"><i class="bi bi-graph-up"></i> Reporte Global</a>
  <a href="http://192.168.0.114/lector_rfid/configuracion.php" class="nav-link"><i class="bi bi-sliders"></i> Umbrales de Alertas</a>
  <hr>
  <a href="login.html" class="nav-link"><i class="bi bi-box-arrow-left"></i> Salir</a>
  <div class="mt-4 leyenda small"></div>
</nav>

<div class="content-main" id="mainZone">
  <div data-aos="fade-down" class="animated-title">
    <i class="bi bi-diagram-3-fill"></i> Lista de URAS IoT
  </div>
  
  <!-- Contenedor de alertas dividido en secciones -->
  <div class="alert-container mb-4">
    <h5 class="text-info mb-2"><i class="bi bi-thermometer-half"></i> Alertas de Temperatura/Humedad</h5>
    <div id="alertZone" class="mb-3"></div>
    
    <h5 class="text-warning mb-2"><i class="bi bi-door-open"></i> Alertas de Puertas</h5>
    <div id="alertZonePuertas" class="mb-3"></div>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered text-center align-middle" data-aos="zoom-in">
      <thead class="table-success text-dark">
        <tr>
          <th>📍 URA Base</th>
          <th>⚙️ Estado y Acciones</th>
        </tr>
      </thead>
      <tbody id="tablaNodos">
        <!-- Aquí se insertan dinámicamente los nodos con contador de activos -->
      </tbody>
    </table>
  </div>
</div>

<!-- MODAL NODOS DETALLE -->
<div class="modal fade" id="modalNodo" tabindex="-1" aria-labelledby="modalNodoLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content text-white">
      <div class="modal-header border-info">
        <h5 class="modal-title" id="modalNodoLabel">
          <i class="bi bi-hdd-network text-info"></i> Detalles de URA
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body pb-1">
        <h6 id="nodoUbicacion" class="text-info"></h6>
        <div class="row g-3" id="nodoDetalle">
          <!-- Aquí se insertan las tarjetas de cada subnodo/puerta -->
        </div>
      </div>
    </div>
  </div>
</div>

<!-- SCRIPTS: Bootstrap, AOS, SweetAlert2 y main_optimizado_fixed.js -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="js/main_optimized_fixed.js"></script>
<script>
  // Inicializar animaciones AOS con opciones optimizadas
  AOS.init({ 
    duration: 800, 
    once: true,
    disable: 'mobile',
    startEvent: 'DOMContentLoaded',
    easing: 'ease-out-cubic'
  });

  // Gestión del sidebar responsive con debounce para mejorar rendimiento
  function toggleSidebar() {
    document.getElementById("sideBar").classList.toggle("show");
  }
  
  // Cerrar sidebar al hacer clic fuera (con soporte touch)
  document.addEventListener('click', function(e) {
    if (window.innerWidth < 1000) {
      const sidebar = document.getElementById('sideBar');
      const toggleBtn = document.querySelector('.sidebar-toggle');
      if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
        sidebar.classList.remove("show");
      }
    }
  });
  
  // Función debounce para optimizar eventos de resize
  function debounce(func, wait = 100) {
    let timeout;
    return function(...args) {
      clearTimeout(timeout);
      timeout = setTimeout(() => {
        func.apply(this, args);
      }, wait);
    };
  }
  
  // Ajustar visualización del botón de menú según el tamaño de pantalla
  function adjustMenuVisibility() {
    const toggleBtn = document.querySelector('.sidebar-toggle');
    if (window.innerWidth < 1000) {
      toggleBtn.style.display = 'block';
    } else {
      toggleBtn.style.display = 'none';
      document.getElementById("sideBar").classList.remove("show");
    }
  }
  
  // Verificar si es dispositivo táctil para optimizar interacciones
  function isTouchDevice() {
    return (('ontouchstart' in window) ||
       (navigator.maxTouchPoints > 0) ||
       (navigator.msMaxTouchPoints > 0));
  }
  

  if (isTouchDevice()) {
    document.body.classList.add('touch-device');
  }
  

  document.addEventListener('DOMContentLoaded', function() {
    adjustMenuVisibility();
    

    document.querySelectorAll('.nav-link').forEach(link => {
      if (link.href === window.location.href) {
        link.classList.add('active');
      }
    });
    

    window.addEventListener('load', function() {
      const preloader = document.getElementById('preloader');
      preloader.style.opacity = '0';
      preloader.style.visibility = 'hidden';
      
      // Pequeña animación para destacar los elementos principales
      setTimeout(() => {
        const title = document.querySelector('.animated-title');
        if (title) title.style.animationName = 'pulse';
        if (title) title.style.animationDuration = '1s';
      }, 500);
    });
  });
  
 
  window.addEventListener('resize', debounce(adjustMenuVisibility, 150));
  
  document.addEventListener('touchmove', function(event) {
    if (event.scale !== 1) { event.preventDefault(); }
  }, { passive: false });
  

  if (!('backdropFilter' in document.documentElement.style) && 
      !('-webkit-backdrop-filter' in document.documentElement.style)) {

    document.querySelectorAll('.sidebar, .alert').forEach(el => {
      if (el) el.style.backgroundColor = 'rgba(28, 34, 52, 0.95)';
    });
  }
  
  if (typeof WebSocket === 'undefined') {
    console.warn('Este navegador no admite WebSockets. Algunas características en tiempo real pueden no funcionar correctamente.');
  }
</script>
</body>
</html>

<!-- php ws/ws_server.php -->
