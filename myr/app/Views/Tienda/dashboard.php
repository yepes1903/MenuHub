<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?= esc($tienda['tienda_nombre']) ?> | MenuHub</title>
    <link rel="icon" type="image/png" href="<?= base_url('images/Menu.png') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            200: '#e2e8f0',
                            300: '#cbd5e1',
                            400: '#94a3b8',
                            500: '#64748b',
                            600: '#475569',
                            700: '#334155',
                            800: '#1e293b',
                            900: '#0f172a',
                        },
                        accent: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
        }

        .hero-gradient {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
        }

        .nav-link {
            position: relative;
            font-weight: 500;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -4px;
            left: 0;
            background-color: #2563eb;
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .nav-link[href*='dashboard']::after {
            width: 100% !important;
            background-color: #2563eb;
        }
    </style>
    <link rel="stylesheet" href="<?= base_url('css/navbar.css') ?>">
</head>

<body class="bg-gray-50 dark:bg-gray-900">
    <!-- Navbar -->
    <nav class="site-navbar bg-white dark:bg-gray-800 shadow-md fixed w-full z-50">
        <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8 mr-64">
            <div class="nav-wrapper flex justify-between h-20">
                <div class="flex items-center">
                    <a href="#" class="flex items-center space-x-3">
                        <span class="ml-64 text-xl font-bold text-primary-800 dark:text-white">
                            <i class="fas fa-store text-accent-600 mr-2"></i>
                            <?= esc($tienda['tienda_nombre']) ?> - <span class="text-accent-600">Panel de Control</span>
                        </span>
                    </a>
                </div>
                <div class="nav-links hidden md:flex items-center space-x-10">
                    <a href="<?= base_url('tienda/dashboard') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">
                        Dashboard
                        <style>
                            .nav-link[href='<?= base_url('tienda/dashboard') ?>']::after {
                                width: 100% !important;
                                background-color: #2563eb;
                            }
                        </style>
                    </a>
                    <a href="<?= base_url('tienda/perfil') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Perfil</a>
                    <a href="<?= base_url('tienda/productos') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Productos</a>
                    <a href="<?= base_url('tienda/pedidos') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Pedidos</a>
                    <a href="<?= base_url('logout') ?>"
                        class="block w-full text-center px-6 py-3 bg-accent-600 text-white rounded-full 
                             hover:bg-accent-700 transform hover:scale-105 transition duration-300 ease-in-out" id="btn-logout">
                        Cerrar sesión
                    </a>
                </div>
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-button" class="nav-toggle text-primary-600 hover:text-primary-800 focus:outline-none">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>
        <!-- Mobile menu -->
        <div id="mobile-menu" class="nav-mobile-panel hidden md:hidden bg-white dark:bg-gray-800 border-t border-gray-200">
            <div class="px-4 py-2 space-y-3">
                <a href="<?= base_url('tienda/dashboard') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Dashboard</a>
                <a href="<?= base_url('tienda/perfil') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Perfil</a>
                <a href="<?= base_url('tienda/productos') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Productos</a>
                <a href="<?= base_url('admin/pedidos') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Pedidos</a>
                <a href="<?= base_url('quemas') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Sitio Web</a>
                <a href="<?= base_url('logout') ?>" class="block py-2 text-red-600 hover:text-red-800">Cerrar Sesión</a>
            </div>
        </div>
    </nav>

    <!-- Separador visual para evitar que el panel se fusione con el navbar -->
    <div class="h-24 md:h-44"></div>

    <section>
        <div class="max-w-7xl mx-auto mb-10 p-8">
            <!-- Welcome Message -->
            <?php if (session()->getFlashdata('success')): ?>
<style>
    .swal2-confirm {
        border-radius: 9999px !important;
        padding: 0.75rem 1.5rem !important;
        font-weight: 600;
        font-size: 1rem;
    }
</style>

<script>
Swal.fire({
    title: '¡Bienvenido!',
    text: 'Has iniciado sesión exitosamente en tu panel de tienda.',
    icon: 'success',
    background: '#FFFFFF',
    color: '#1e3a8a',
    iconColor: '#2563eb',
    confirmButtonText: 'Continuar',
    confirmButtonColor: '#2563eb',
    customClass: {
        popup: 'rounded-xl shadow-lg border border-blue-200',
        confirmButton: 'swal2-confirm'
    },
    showClass: {
        popup: 'animate__animated animate__fadeInDown'
    },
    hideClass: {
        popup: 'animate__animated animate__fadeOutUp'
    }
});
</script>
<?php endif; ?>

            <!-- Welcome Card -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8 mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-primary-800 dark:text-white mb-2">
                            ¡Bienvenido, <?= esc($tienda['propietario_nombre']) ?>!
                        </h1>
                        <p class="text-gray-600 dark:text-gray-400 text-lg">
                            Gestiona tu tienda <strong><?= esc($tienda['tienda_nombre']) ?></strong> desde tu panel de control.
                        </p>
                    </div>
                    <div class="hidden md:block">
                        <div class="w-20 h-20 bg-accent-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-store text-3xl text-accent-600"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 rounded-lg">
                            <i class="fas fa-box text-2xl text-blue-600"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Productos</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white"><?= esc($stats['productos'] ?? 0) ?></p>
                            <?php if (($stats['productos'] ?? 0) == 0): ?>
                                <p class="text-xs text-gray-500 mt-1">¡Agrega tu primer producto!</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-green-100 rounded-lg">
                            <i class="fas fa-shopping-cart text-2xl text-green-600"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Pedidos</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white"><?= esc($stats['pedidos'] ?? 0) ?></p>
                            <?php if (($stats['pedidos'] ?? 0) == 0): ?>
                                <p class="text-xs text-gray-500 mt-1">Los pedidos aparecerán aquí</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-yellow-100 rounded-lg">
                            <i class="fas fa-star text-2xl text-yellow-600"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Reseñas</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white"><?= esc($stats['resenas'] ?? 0) ?></p>
                            <?php if (($stats['resenas'] ?? 0) == 0): ?>
                                <p class="text-xs text-gray-500 mt-1">Las reseñas aparecerán aquí</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-purple-100 rounded-lg">
                            <i class="fas fa-eye text-2xl text-purple-600"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Vistas</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white"><?= esc($stats['vistas'] ?? 0) ?></p>
                            <?php if (($stats['vistas'] ?? 0) == 0): ?>
                                <p class="text-xs text-gray-500 mt-1">Basado en productos y pedidos</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Store Info -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-primary-800 dark:text-white mb-4 flex items-center">
                        <i class="fas fa-info-circle text-accent-600 mr-2"></i>
                        Información de tu Tienda
                    </h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Nombre:</span>
                            <span class="font-medium text-gray-900 dark:text-white"><?= esc($tienda['tienda_nombre']) ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Categoría:</span>
                            <span class="font-medium text-gray-900 dark:text-white"><?= esc($tienda['categoria']) ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Horario:</span>
                            <span class="font-medium text-gray-900 dark:text-white"><?= esc($tienda['horario']) ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Estado:</span>
                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">
                                <?= esc($tienda['estado']) ?>
                            </span>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="<?= base_url('tienda/perfil') ?>" 
                           class="inline-flex items-center px-4 py-2 bg-accent-600 text-white rounded-lg hover:bg-accent-700 transition">
                            <i class="fas fa-edit mr-2"></i>
                            Editar Información
                        </a>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-primary-800 dark:text-white mb-4 flex items-center">
                        <i class="fas fa-bolt text-accent-600 mr-2"></i>
                        Acciones Rápidas
                    </h3>
                    <div class="space-y-3">
                        <a href="<?= base_url('tienda/productos') ?>" 
                           class="flex items-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                            <i class="fas fa-plus text-accent-600 mr-3"></i>
                            <span>Gestionar Productos</span>
                        </a>
                        <a href="<?= base_url('admin/pedidos') ?>" 
                           class="flex items-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                            <i class="fas fa-shopping-cart text-accent-600 mr-3"></i>
                            <span>Ver Pedidos</span>
                        </a>
                        <a href="<?= base_url('tienda/perfil') ?>" 
                           class="flex items-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                            <i class="fas fa-user text-accent-600 mr-3"></i>
                            <span>Editar Perfil</span>
                        </a>
                        <a href="<?= base_url('quemas') ?>" 
                           class="flex items-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                            <i class="fas fa-home text-accent-600 mr-3"></i>
                            <span>Ver Sitio Web</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
    </script>
    
<script>
document.addEventListener("DOMContentLoaded", function () {
  const logoutBtn = document.getElementById("btn-logout");

  if (logoutBtn) {
    logoutBtn.addEventListener("click", function (e) {
      e.preventDefault(); // Evita salir de una vez

      Swal.fire({
        title: 'Cerrando sesión...',
        text: 'Estamos finalizando tu sesión.',
        icon: 'success',
        background: '#FFFFFF', // Azul claro
        color: '#1e3a8a',      // Texto azul oscuro
        iconColor: '#2563eb',  // Ícono azul
        showConfirmButton: false,
        timer: 2000,
        customClass: {
          popup: 'rounded-xl shadow-lg border border-blue-200',
        },
        showClass: {
          popup: 'animate__animated animate__fadeInDown'
        },
        hideClass: {
          popup: 'animate__animated animate__fadeOutUp'
        }
      });

      // Redirige después de 2 segundos
      setTimeout(() => {
        window.location.href = this.href;
      }, 2000);
    });
  }
});
</script>

</body>
</html>
