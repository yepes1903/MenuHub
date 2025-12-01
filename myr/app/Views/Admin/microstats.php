<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Estadísticas Globales | MenuHub</title>
  <link rel="icon" type="image/png" href="<?= base_url('images/Menu.png') ?>">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    body { font-family: 'Montserrat', sans-serif; }
  </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900">
  <nav class="bg-white dark:bg-gray-800 shadow-md fixed w-full z-50">
    <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between h-20">
        <div class="flex items-center">
          <a href="<?= base_url('admin') ?>" class="flex items-center space-x-3">
            <span class="text-xl font-bold text-primary-800 dark:text-white">
              Admin - <span class="text-accent-600">Estadísticas Globales</span>
            </span>
          </a>
        </div>
        <div class="hidden md:flex items-center space-x-6">
          <a href="<?= base_url('admin') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Dashboard</a>
          <a href="<?= base_url('admin/microstats') ?>" class="nav-link text-accent-600 font-semibold dark:text-white">Microservicio</a>
          <a href="<?= base_url('logout') ?>" class="block px-6 py-2 bg-accent-600 text-white rounded-full hover:bg-accent-700 transition" id="btn-logout">Cerrar sesión</a>
        </div>
      </div>
    </div>
  </nav>
  <div class="h-24"></div>
  <section>
    <div class="max-w-5xl mx-auto p-8 bg-white dark:bg-gray-800 rounded-xl shadow-lg">
      <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold text-primary-800 dark:text-white"><i class="fas fa-chart-bar mr-3"></i>Estadísticas Generales (Microservicio)</h1>
        <a href="<?= base_url('admin') ?>" class="px-6 py-2 bg-accent-600 text-white rounded-lg hover:bg-accent-700 font-semibold transition"><i class="fas fa-arrow-left mr-2"></i>Volver al Dashboard</a>
      </div>
      <div id="microstats-error" class="hidden mb-4 p-4 bg-red-100 border border-red-300 text-red-800 rounded-lg"></div>
      <div id="microstats-loading" class="mb-6 text-center text-accent-600 font-medium animate-pulse">Cargando estadísticas...</div>
      <div id="microstats-content" style="display:none">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
          <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <h2 class="text-xl font-semibold mb-4 text-primary-700 dark:text-white"><i class="fas fa-database mr-2"></i>Datos Principales</h2>
            <ul class="space-y-3">
              <li><i class="fas fa-users text-blue-600 mr-2"></i>Usuarios totales: <span class="font-bold" id="ms-users"></span></li>
              <li><i class="fas fa-store text-blue-600 mr-2"></i>Tiendas totales: <span class="font-bold" id="ms-stores"></span></li>
              <li><i class="fas fa-box text-blue-600 mr-2"></i>Productos totales: <span class="font-bold" id="ms-products"></span></li>
              <li><i class="fas fa-shopping-cart text-blue-600 mr-2"></i>Pedidos totales: <span class="font-bold" id="ms-orders"></span></li>
              <li><i class="fas fa-list text-blue-600 mr-2"></i>Pedidos hoy: <span class="font-bold" id="ms-orders-today"></span></li>
            </ul>
          </div>
          <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <h2 class="text-xl font-semibold mb-4 text-primary-700 dark:text-white"><i class="fas fa-cogs mr-2"></i>Información del Sistema</h2>
            <ul class="space-y-3">
              <li><i class="fas fa-clock text-blue-600 mr-2"></i>Servidor: <span class="font-bold" id="ms-server-time"></span></li>
              <li><i class="fab fa-java text-blue-600 mr-2"></i>Java: <span class="font-bold" id="ms-java"></span></li>
              <li><i class="fab fa-spring text-green-600 mr-2"></i>Spring: <span class="font-bold" id="ms-spring"></span></li>
              <li>Microservicio: <span class="px-2 py-1 rounded bg-green-200 text-green-700 ml-2">ONLINE</span></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      fetch("http://localhost:8082/api/stats")
        .then(resp => resp.json())
        .then(data => {
          if (!data || data.status !== 'success') {
            throw new Error('No se pudo cargar correctamente la información');
          }
          document.getElementById('microstats-loading').style.display = 'none';
          document.getElementById('microstats-content').style.display = '';
          document.getElementById('ms-users').textContent = data.data.users.total;
          document.getElementById('ms-stores').textContent = data.data.stores.total;
          document.getElementById('ms-products').textContent = data.data.products.total;
          document.getElementById('ms-orders').textContent = data.data.orders.total;
          document.getElementById('ms-orders-today').textContent = data.data.orders.today;
          document.getElementById('ms-server-time').textContent = data.data.system.server_time;
          document.getElementById('ms-java').textContent = data.data.system.java_version;
          document.getElementById('ms-spring').textContent = data.data.system.spring_version;
        })
        .catch(err => {
          document.getElementById('microstats-loading').style.display = 'none';
          const errBox = document.getElementById('microstats-error');
          errBox.textContent = 'Error al conectar con el microservicio: ' + (err?.message||err);
          errBox.classList.remove('hidden');
        });
    });
  </script>
</body>
</html>



