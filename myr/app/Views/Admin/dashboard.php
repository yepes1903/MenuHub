<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | MenuHub</title>
    <link rel="icon" type="image/png" href="<?= base_url('images/Menu.png') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: { 50: '#f8fafc', 100: '#f1f5f9', 200: '#e2e8f0', 300: '#cbd5e1', 400: '#94a3b8', 500: '#64748b', 600: '#475569', 700: '#334155', 800: '#1e293b', 900: '#0f172a' },
                        accent: { 50: '#eff6ff', 100: '#dbeafe', 200: '#bfdbfe', 300: '#93c5fd', 400: '#60a5fa', 500: '#3b82f6', 600: '#2563eb', 700: '#1d4ed8', 800: '#1e40af', 900: '#1e3a8a' }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Montserrat', sans-serif; }
        .nav-link { position: relative; font-weight: 500; }
        .nav-link::after { content: ''; position: absolute; width: 0; height: 2px; bottom: -4px; left: 0; background-color: #2563eb; transition: width 0.3s ease; }
        .nav-link:hover::after { width: 100%; }
        .nav-link[href='<?= base_url('admin') ?>']::after { width: 100% !important; background-color: #2563eb; }
    </style>
    </head>
<body class="bg-gray-50 dark:bg-gray-900">
    <nav class="bg-white dark:bg-gray-800 shadow-md fixed w-full z-50">
        <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8 mr-64">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="#" class="flex items-center space-x-3">
                        <span class="ml-64 text-xl font-bold text-primary-800 dark:text-white">
                            Admin - <span class="text-accent-600">Panel de Control</span>
                        </span>
                    </a>
                </div>
                <div class="hidden md:flex items-center space-x-10">
                    <a href="<?= base_url('admin') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Dashboard</a>
                    <a href="<?= base_url('admin/usuarios') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Usuarios</a>
                    <a href="<?= base_url('admin/tiendas') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Tiendas</a>
                    <a href="<?= base_url('admin/productos') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Productos</a>
                    <a href="<?= base_url('admin/resenas') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Reseñas</a>
                    <a href="<?= base_url('admin/pedidos') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Pedidos</a>
                    <div class="relative">
                        <a href="<?= base_url('admin-notifications') ?>" class="flex items-center text-primary-600 hover:text-primary-800 dark:text-white relative" title="Notificaciones Admin">
                            <i class="fas fa-bell text-xl"></i>
                            <?php if ($notificationCount > 0): ?>
                                <span id="notification-badge" class="absolute -top-2 -right-2 bg-blue-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center"><?= $notificationCount > 99 ? '99+' : $notificationCount ?></span>
                            <?php endif; ?>
                        </a>
                    </div>
                    <a href="<?= base_url('logout') ?>" class="block w-full text-center px-6 py-3 bg-accent-600 text-white rounded-full hover:bg-accent-700 transform hover:scale-105 transition duration-300 ease-in-out" id="btn-logout">Cerrar sesión</a>
                </div>
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-button" class="text-primary-600 hover:text-primary-800 focus:outline-none">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>
        <div id="mobile-menu" class="hidden md:hidden bg-white dark:bg-gray-800 border-t border-gray-200">
            <div class="px-4 py-2 space-y-3">
                <a href="<?= base_url('admin') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Dashboard</a>
                <a href="<?= base_url('admin/usuarios') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Usuarios</a>
                <a href="<?= base_url('admin/tiendas') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Tiendas</a>
                <a href="<?= base_url('admin/productos') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Productos</a>
                <a href="<?= base_url('admin/resenas') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Reseñas</a>
                <a href="<?= base_url('admin/pedidos') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Pedidos</a>
                <a href="<?= base_url('logout') ?>" class="block py-2 text-red-600 hover:text-red-800" id="btn-logout">Cerrar Sesión</a>
            </div>
        </div>
    </nav>

    <div class="h-24 md:h-44"></div>

    <section>
        <div class="max-w-7xl mx-auto mb-10 p-8">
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
    text: 'Has iniciado sesión exitosamente en tu panel de admin.',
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

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8 mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-primary-800 dark:text-white mb-2">
                            ¡Bienvenido, Administrador!
                        </h1>
                        <p class="text-gray-600 dark:text-gray-400 text-lg">
                            Gestiona usuarios, tiendas, productos, reseñas y pedidos desde tu panel.
                        </p>
                    </div>
                    <div class="hidden md:block">
                        <div class="w-20 h-20 bg-accent-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-shield-alt text-3xl text-accent-600"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 rounded-lg">
                            <i class="fas fa-users text-2xl text-blue-600"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Usuarios</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white"><?= esc($stats['total_users'] ?? 0) ?></p>
                        </div>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 rounded-lg">
                            <i class="fas fa-store text-2xl text-blue-600"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Tiendas</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white"><?= esc($stats['total_tiendas'] ?? 0) ?></p>
                        </div>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 rounded-lg">
                            <i class="fas fa-box text-2xl text-blue-600"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Productos</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white"><?= esc($stats['total_products'] ?? 0) ?></p>
                        </div>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 rounded-lg">
                            <i class="fas fa-comments text-2xl text-blue-600"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Reseñas</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white"><?= esc($stats['total_reviews'] ?? 0) ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-primary-800 dark:text-white mb-4 flex items-center">
                        <i class="fas fa-bolt text-accent-600 mr-2"></i>
                        Acciones Rápidas
                    </h3>
                    <div class="space-y-3">
                        <a href="<?= base_url('admin/usuarios') ?>" class="flex items-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                            <i class="fas fa-user-cog text-accent-600 mr-3"></i>
                            <span>Gestionar Usuarios</span>
                        </a>
                        <a href="<?= base_url('admin/tiendas') ?>" class="flex items-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                            <i class="fas fa-store text-accent-600 mr-3"></i>
                            <span>Gestionar Tiendas</span>
                        </a>
                        <a href="<?= base_url('admin/productos') ?>" class="flex items-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                            <i class="fas fa-box text-accent-600 mr-3"></i>
                            <span>Gestionar Productos</span>
                        </a>
                        <a href="<?= base_url('admin/pedidos') ?>" class="flex items-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                            <i class="fas fa-shopping-cart text-accent-600 mr-3"></i>
                            <span>Ver Pedidos</span>
                        </a>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-primary-800 dark:text-white mb-4 flex items-center">
                        <i class="fas fa-chart-line text-accent-600 mr-2"></i>
                        Resumen General
                    </h3>
                    <div class="grid grid-cols-2 gap-4 text-sm text-gray-700 dark:text-gray-300">
                        <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">Admins: <span class="font-semibold text-gray-900 dark:text-white"><?= esc($stats['admins'] ?? 0) ?></span></div>
                        <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">Usuarios activos: <span class="font-semibold text-gray-900 dark:text-white"><?= esc($stats['regular_users'] ?? 0) ?></span></div>
                        <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">Pedidos: <span class="font-semibold text-gray-900 dark:text-white"><?= esc($stats['total_orders'] ?? 0) ?></span></div>
                        <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">Tiendas: <span class="font-semibold text-gray-900 dark:text-white"><?= esc($stats['total_tiendas'] ?? 0) ?></span></div>
                    </div>
                </div>
            </div>

            <!-- Sección de Notificaciones Recientes -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 w-full">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-bold text-primary-800 dark:text-white flex items-center">
                            <i class="fas fa-bell text-accent-600 mr-2"></i>
                            Notificaciones Recientes
                        </h3>
                        <a href="<?= base_url('admin-notifications') ?>" class="text-accent-600 hover:text-accent-800 text-sm font-medium">
                            Ver todas
                        </a>
                    </div>
                    
                    <?php if (!empty($notifications)): ?>
                        <div class="space-y-3">
                            <?php foreach ($notifications as $notification): ?>
                                <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg border-l-4 border-blue-500">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <h4 class="font-semibold text-gray-900 dark:text-white text-base">
                                                <?= esc($notification['title']) ?>
                                            </h4>
                                            <p class="text-gray-600 dark:text-gray-300 text-sm mt-1">
                                                <?= esc($notification['message']) ?>
                                            </p>
                                            <div class="flex items-center mt-2 text-sm text-gray-500 dark:text-gray-400">
                                                <i class="fas fa-clock mr-1"></i>
                                                <?= date('d/m/Y H:i', strtotime($notification['created_at'])) ?>
                                                <span class="ml-3 px-2 py-1 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded-full">
                                                    <?= ucfirst(str_replace('_', ' ', $notification['type'])) ?>
                                                </span>
                                            </div>
                                        </div>
                                        <button onclick="markAsRead(<?= $notification['id'] ?>)" 
                                                class="ml-2 p-1 text-blue-600 hover:text-blue-800 hover:bg-blue-100 dark:hover:bg-blue-900 rounded-full transition duration-200"
                                                title="Marcar como leída">
                                            <i class="fas fa-check text-xs"></i>
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-8">
                            <div class="mx-auto w-16 h-16 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mb-4">
                                <i class="fas fa-bell-slash text-gray-400 text-2xl"></i>
                            </div>
                            <p class="text-gray-500 dark:text-gray-400 text-base">No hay notificaciones nuevas</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>


        
    </section>

    <div class="mt-8 mb-6">
  <a href="<?= base_url('admin/microstats') ?>" class="w-full block text-center px-8 py-5 font-semibold text-lg rounded-xl shadow-md bg-gradient-to-r from-accent-500 via-blue-600 to-accent-700 text-white hover:from-blue-600 hover:to-accent-600 hover:scale-105 transition transform duration-200 border-2 border-accent-600">
    <i class="fas fa-chart-bar mr-2"></i>
    Estadísticas Globales (Microservicio)
  </a>
</div>

    <script>
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });

        // Función para marcar notificación como leída
        function markAsRead(notificationId) {
            fetch(`<?= base_url('admin-notifications/mark-as-read') ?>/${notificationId}`, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Actualizar el badge de notificaciones
                    updateNotificationBadge();
                    // Recargar la página para actualizar la vista
                    location.reload();
                } else {
                    console.error('Error al marcar como leída:', data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }

        // Función para actualizar el badge de notificaciones
        function updateNotificationBadge() {
            fetch('<?= base_url('admin-notifications/unread') ?>', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const badge = document.getElementById('notification-badge');
                    if (data.count > 0) {
                        if (badge) {
                            badge.textContent = data.count > 99 ? '99+' : data.count;
                        } else {
                            // Crear badge si no existe
                            const notificationLink = document.querySelector('a[href="<?= base_url('admin-notifications') ?>"]');
                            if (notificationLink) {
                                const newBadge = document.createElement('span');
                                newBadge.id = 'notification-badge';
                                newBadge.className = 'absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center';
                                newBadge.textContent = data.count > 99 ? '99+' : data.count;
                                notificationLink.appendChild(newBadge);
                            }
                        }
                    } else if (badge) {
                        badge.remove();
                    }
                }
            })
            .catch(error => {
                console.error('Error al actualizar badge:', error);
            });
        }

        // Actualizar badge cada 30 segundos
        setInterval(updateNotificationBadge, 30000);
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



