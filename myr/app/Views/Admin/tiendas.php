<!DOCTYPE html>
<html lang="es">
<head>
    <title>Tiendas - Admin | MenuHub</title>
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
        .nav-link[href='<?= base_url('admin/tiendas') ?>']::after { width: 100% !important; background-color: #2563eb; }

        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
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
        
                            Admin - <span class="text-accent-600">Panel de Tiendas</span>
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
                <a href="<?= base_url('admin/tiendas') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Tiendas</a>
                <a href="<?= base_url('admin/productos') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Productos</a>
                <a href="<?= base_url('admin/resenas') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Reseñas</a>
                <a href="<?= base_url('admin/pedidos') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Pedidos</a>
                <a href="<?= base_url('admin-notifications') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Notificaciones <span class="ml-2 bg-blue-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center inline-flex"><?= isset($notificationCount) && $notificationCount > 99 ? '99+' : ($notificationCount ?? 0) ?></span></a>
                <a href="<?= base_url('logout') ?>" class="block py-2 text-red-600 hover:text-red-800" id="btn-logout">Cerrar Sesión</a>
            </div>
        </div>      
    </nav>

    <!-- Separador visual para evitar que el panel se fusione con el navbar -->
    <div class="h-24 md:h-44"></div>

    <section>
        <div class="max-w-7xl mx-auto mb-10 p-8 bg-white dark:bg-gray-800 rounded-xl shadow-lg">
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

            <!-- Filtros -->
            <div class="mb-6 flex flex-wrap gap-4 items-center">
                <div class="flex items-center space-x-4">
                    <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Filtrar por estado:</label>
                    <select id="estadoFilter" class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent-600">
                        <option value="">Todos</option>
                        <option value="pendiente">Pendientes</option>
                        <option value="activo">Activas</option>
                        <option value="inactivo">Inactivas</option>
                    </select>
                </div>
                <div class="flex items-center space-x-4">
                    <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Buscar:</label>
                    <input type="text" id="searchInput" placeholder="Nombre de tienda o propietario..." 
                           class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent-600 w-64">
                </div>
            </div>

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-primary-800 dark:text-white">Gestión de Tiendas</h2>
                <div class="text-sm text-gray-600 dark:text-gray-400">
                    Total: <span id="totalTiendas"><?= count($tiendas ?? []) ?></span> tiendas
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-primary-100 dark:bg-primary-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Tienda</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Propietario</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Categoría</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Estado</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Fecha</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700" id="tiendasTableBody">
                        <?php if (isset($tiendas) && count($tiendas) > 0): ?>
                            <?php foreach ($tiendas as $tienda): ?>
                                <tr class="tienda-row" data-estado="<?= esc($tienda['estado']) ?>" data-nombre="<?= strtolower(esc($tienda['tienda_nombre'])) ?>" data-propietario="<?= strtolower(esc($tienda['propietario_nombre'])) ?>">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white"><?= esc($tienda['id']) ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white font-medium"><?= esc($tienda['tienda_nombre']) ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white"><?= esc($tienda['propietario_nombre']) ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white"><?= esc($tienda['email']) ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white"><?= esc($tienda['categoria']) ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                        <span class="status-badge status-<?= esc($tienda['estado']) ?>">
                                            <?= esc($tienda['estado']) ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                        <?= date('d/m/Y', strtotime($tienda['created_at'])) ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                        <div class="flex gap-2">
                                            <!-- Ver detalles -->
                                            <a href="<?= base_url('admin/tiendas/ver/' . $tienda['id']) ?>" 
                                               class="inline-block px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 transition" 
                                               title="Ver detalles">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            
                                            <!-- Editar -->
                                            <a href="<?= base_url('admin/tiendas/editar/' . $tienda['id']) ?>" 
                                               class="inline-block px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700 transition" 
                                               title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <!-- Acciones según estado -->
                                            <?php if ($tienda['estado'] === 'pendiente'): ?>
                                                <form action="<?= base_url('admin/tiendas/aprobar/' . $tienda['id']) ?>" method="post" style="display:inline;">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="inline-block px-3 py-1 bg-green-500 text-white rounded hover:bg-green-600 transition" 
                                                            title="Aprobar" onclick="return confirm('¿Aprobar esta tienda?')">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                                <form action="<?= base_url('admin/tiendas/rechazar/' . $tienda['id']) ?>" method="post" style="display:inline;">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="inline-block px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 transition" 
                                                            title="Rechazar" onclick="return confirm('¿Rechazar esta tienda?')">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </form>
                                            <?php elseif ($tienda['estado'] === 'activo'): ?>
                                                <form action="<?= base_url('admin/tiendas/suspender/' . $tienda['id']) ?>" method="post" style="display:inline;">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="inline-block px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition" 
                                                            title="Suspender" onclick="return confirm('¿Suspender esta tienda?')">
                                                        <i class="fas fa-pause"></i>
                                                    </button>
                                                </form>
                                            <?php elseif ($tienda['estado'] === 'inactivo'): ?>
                                                <form action="<?= base_url('admin/tiendas/aprobar/' . $tienda['id']) ?>" method="post" style="display:inline;">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="inline-block px-3 py-1 bg-green-500 text-white rounded hover:bg-green-600 transition" 
                                                            title="Reactivar" onclick="return confirm('¿Reactivar esta tienda?')">
                                                        <i class="fas fa-play"></i>
                                                    </button>
                                                </form>
                                            <?php endif; ?>

                                            <!-- Eliminar -->
                                            <form action="<?= base_url('admin/tiendas/eliminar/' . $tienda['id']) ?>" method="post" style="display:inline;">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="inline-block px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition" 
                                                        title="Eliminar" onclick="return confirm('¿Eliminar esta tienda permanentemente?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="px-6 py-4 text-center text-gray-500 dark:text-gray-300">No hay tiendas registradas.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <script>
        // Filtro por estado
        document.getElementById('estadoFilter').addEventListener('change', function() {
            const estado = this.value;
            const rows = document.querySelectorAll('.tienda-row');
            
            rows.forEach(row => {
                if (estado === '' || row.dataset.estado === estado) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
            
            updateTotal();
        });

        // Búsqueda
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('.tienda-row');
            
            rows.forEach(row => {
                const nombre = row.dataset.nombre;
                const propietario = row.dataset.propietario;
                
                if (nombre.includes(searchTerm) || propietario.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
            
            updateTotal();
        });

        // Actualizar contador total
        function updateTotal() {
            const visibleRows = document.querySelectorAll('.tienda-row:not([style*="display: none"])');
            document.getElementById('totalTiendas').textContent = visibleRows.length;
        }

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

