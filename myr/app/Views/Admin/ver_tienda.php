<!DOCTYPE html>
<html lang="es">
<head>
    <title>Ver Tienda - Admin | MenuHub</title>
    <link rel="icon" type="image/png" href="<?= base_url('images/Menu.png') ?>">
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
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
        .nav-link[href='<?= base_url('admin/tiendas') ?>']::after { width: 100% !important; background-color: #2563eb; }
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

        .status-badge {
            padding: 8px 16px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-pendiente {
            background-color: #fef3c7;
            color: #92400e;
        }

        .status-activo {
            background-color: #d1fae5;
            color: #065f46;
        }

        .status-inactivo {
            background-color: #fee2e2;
            color: #991b1b;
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
                            <i class="fas fa-user-alt text-accent-600 mr-2"></i>
                            Admin - <span class="text-accent-600">Panel de Tienda</span>
                        </span>
                    </a>
                </div>
                <div class="nav-links hidden md:flex items-center space-x-10">
                    <a href="<?= base_url('admin') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Dashboard</a>
                    <a href="<?= base_url('admin/usuarios') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Usuarios</a>
                    <a href="<?= base_url('admin/tiendas') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Tiendas</a>
                    <a href="<?= base_url('admin/productos') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Productos</a>
                    <a href="<?= base_url('admin/resenas') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Reseñas</a>
                    <a href="<?= base_url('admin/pedidos') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Pedidos</a>
                    <div class="relative">
                        <a href="<?= base_url('admin-notifications') ?>" class="flex items-center text-primary-600 hover:text-primary-800 dark:text-white relative" title="Notificaciones Admin">
                            <i class="fas fa-bell text-xl"></i>
                            <?php if (isset($notificationCount) && $notificationCount > 0): ?>
                                <span id="notification-badge" class="absolute -top-2 -right-2 bg-blue-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center"><?= $notificationCount > 99 ? '99+' : $notificationCount ?></span>
                            <?php endif; ?>
                        </a>
                    </div>
                    <a href="<?= base_url('logout') ?>" class="block w-full text-center px-6 py-3 bg-accent-600 text-white rounded-full hover:bg-accent-700 transform hover:scale-105 transition duration-300 ease-in-out" id="btn-logout">Cerrar sesión</a>
                </div>
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-button" class="nav-toggle text-primary-600 hover:text-primary-800 focus:outline-none">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>
        <div id="mobile-menu" class="nav-mobile-panel hidden md:hidden bg-white dark:bg-gray-800 border-t border-gray-200">
            <div class="px-4 py-2 space-y-3">
                <a href="<?= base_url('admin') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Dashboard</a>
                <a href="<?= base_url('admin/usuarios') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Usuarios</a>
                <a href="<?= base_url('admin/tiendas') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Tienda</a>
                <a href="<?= base_url('admin/productos') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Productos</a>
                <a href="<?= base_url('admin/resenas') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Reseñas</a>
                <a href="<?= base_url('admin/pedidos') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Pedidos</a>
                <a href="<?= base_url('admin-notifications') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Notificaciones <span class="ml-2 bg-red-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center inline-flex"><?= isset($notificationCount) && $notificationCount > 99 ? '99+' : ($notificationCount ?? 0) ?></span></a>
                <a href="<?= base_url('logout') ?>" class="block py-2 text-red-600 hover:text-red-800" id="btn-logout">Cerrar Sesión</a>
            </div>
        </div>
    </nav>
    <!-- Separador visual para evitar que el panel se fusione con el navbar -->
    <div class="h-24 md:h-44"></div>

    <section>
        <div class="max-w-4xl mx-auto mb-10 p-8 bg-white dark:bg-gray-800 rounded-xl shadow-lg">
            <?php if (session()->getFlashdata('success')): ?>
                <div style="font-size:0.95rem; display:inline-block; margin-bottom:16px; padding:6px 18px; background:#d1fae5; color:#065f46; border-radius:12px; border:1px solid #34d399;">
                    <?= esc(session()->getFlashdata('success')) ?>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div style="font-size:0.95rem; display:inline-block; margin-bottom:12px; padding:6px 18px; background:#fee2e2; color:#991b1b; border-radius:12px; border:1px solid #f87171;">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <!-- Header con acciones -->
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-primary-800 dark:text-white"><?= esc($tienda['tienda_nombre']) ?></h1>
                    <p class="text-gray-600 dark:text-gray-400 mt-2">ID: <?= esc($tienda['id']) ?></p>
                </div>
                <div class="flex gap-3">
                    <a href="<?= base_url('admin/tiendas/editar/' . $tienda['id']) ?>" 
                       class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition flex items-center gap-2">
                        <i class="fas fa-edit"></i>
                        Editar
                    </a>
                    <a href="<?= base_url('admin/tiendas') ?>" 
                       class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition flex items-center gap-2">
                        <i class="fas fa-arrow-left"></i>
                        Volver
                    </a>
                </div>
            </div>

            <!-- Información principal -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <!-- Información de la tienda -->
                <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-6">
                    <h3 class="text-xl font-semibold text-primary-800 dark:text-white mb-4 flex items-center gap-2">
                        <i class="fas fa-store text-accent-600"></i>
                        Información de la Tienda
                    </h3>
                    <div class="space-y-4">
                        <div>
                            <label class="text-sm font-medium text-gray-600 dark:text-gray-400">Nombre de la Tienda:</label>
                            <p class="text-gray-900 dark:text-white font-medium"><?= esc($tienda['tienda_nombre']) ?></p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-600 dark:text-gray-400">Categoría:</label>
                            <p class="text-gray-900 dark:text-white"><?= esc($tienda['categoria']) ?></p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-600 dark:text-gray-400">Horario de Atención:</label>
                            <p class="text-gray-900 dark:text-white"><?= esc($tienda['horario']) ?></p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-600 dark:text-gray-400">Estado:</label>
                            <div class="mt-1">
                                <span class="status-badge status-<?= esc($tienda['estado']) ?>">
                                    <?= esc($tienda['estado']) ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Información del propietario -->
                <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-6">
                    <h3 class="text-xl font-semibold text-primary-800 dark:text-white mb-4 flex items-center gap-2">
                        <i class="fas fa-user text-accent-600"></i>
                        Información del Propietario
                    </h3>
                    <div class="space-y-4">
                        <div>
                            <label class="text-sm font-medium text-gray-600 dark:text-gray-400">Nombre del Propietario:</label>
                            <p class="text-gray-900 dark:text-white font-medium"><?= esc($tienda['propietario_nombre']) ?></p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-600 dark:text-gray-400">Email:</label>
                            <p class="text-gray-900 dark:text-white"><?= esc($tienda['email']) ?></p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-600 dark:text-gray-400">Teléfono:</label>
                            <p class="text-gray-900 dark:text-white"><?= esc($tienda['telefono']) ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Información de contacto -->
            <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-6 mb-8">
                <h3 class="text-xl font-semibold text-primary-800 dark:text-white mb-4 flex items-center gap-2">
                    <i class="fas fa-map-marker-alt text-accent-600"></i>
                    Información de Contacto
                </h3>
                <div>
                    <label class="text-sm font-medium text-gray-600 dark:text-gray-400">Dirección:</label>
                    <p class="text-gray-900 dark:text-white mt-1"><?= esc($tienda['direccion']) ?></p>
                </div>
            </div>

            <!-- Información de registro -->
            <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-6 mb-8">
                <h3 class="text-xl font-semibold text-primary-800 dark:text-white mb-4 flex items-center gap-2">
                    <i class="fas fa-calendar-alt text-accent-600"></i>
                    Información de Registro
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium text-gray-600 dark:text-gray-400">Fecha de Registro:</label>
                        <p class="text-gray-900 dark:text-white"><?= date('d/m/Y H:i', strtotime($tienda['created_at'])) ?></p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-600 dark:text-gray-400">Última Actualización:</label>
                        <p class="text-gray-900 dark:text-white"><?= date('d/m/Y H:i', strtotime($tienda['updated_at'])) ?></p>
                    </div>
                </div>
            </div>

            <!-- Acciones rápidas -->
            <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-6">
                <h3 class="text-xl font-semibold text-primary-800 dark:text-white mb-4 flex items-center gap-2">
                    <i class="fas fa-cogs text-accent-600"></i>
                    Acciones Rápidas
                </h3>
                <div class="flex flex-wrap gap-3">
                    <?php if ($tienda['estado'] === 'pendiente'): ?>
                        <form action="<?= base_url('admin/tiendas/aprobar/' . $tienda['id']) ?>" method="post" style="display:inline;">
                            <?= csrf_field() ?>
                            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition flex items-center gap-2"
                                    onclick="return confirm('¿Aprobar esta tienda?')">
                                <i class="fas fa-check"></i>
                                Aprobar Tienda
                            </button>
                        </form>
                        <form action="<?= base_url('admin/tiendas/rechazar/' . $tienda['id']) ?>" method="post" style="display:inline;">
                            <?= csrf_field() ?>
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition flex items-center gap-2"
                                    onclick="return confirm('¿Rechazar esta tienda?')">
                                <i class="fas fa-times"></i>
                                Rechazar Tienda
                            </button>
                        </form>
                    <?php elseif ($tienda['estado'] === 'activo'): ?>
                        <form action="<?= base_url('admin/tiendas/suspender/' . $tienda['id']) ?>" method="post" style="display:inline;">
                            <?= csrf_field() ?>
                            <button type="submit" class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition flex items-center gap-2"
                                    onclick="return confirm('¿Suspender esta tienda?')">
                                <i class="fas fa-pause"></i>
                                Suspender Tienda
                            </button>
                        </form>
                    <?php elseif ($tienda['estado'] === 'inactivo'): ?>
                        <form action="<?= base_url('admin/tiendas/aprobar/' . $tienda['id']) ?>" method="post" style="display:inline;">
                            <?= csrf_field() ?>
                            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition flex items-center gap-2"
                                    onclick="return confirm('¿Reactivar esta tienda?')">
                                <i class="fas fa-play"></i>
                                Reactivar Tienda
                            </button>
                        </form>
                    <?php endif; ?>

                    <form action="<?= base_url('admin/tiendas/eliminar/' . $tienda['id']) ?>" method="post" style="display:inline;">
                        <?= csrf_field() ?>
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition flex items-center gap-2"
                                onclick="return confirm('¿Eliminar esta tienda permanentemente? Esta acción no se puede deshacer.')">
                            <i class="fas fa-trash"></i>
                            Eliminar Tienda
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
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
});
</script>
</body>
</html>

