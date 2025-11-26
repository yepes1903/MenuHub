<!DOCTYPE html>
<html lang="es">
<head>
    <title>Detalle del Pedido - Admin | MenuHub</title>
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

        .nav-link[href='<?= base_url('admin/pedidos') ?>']::after { width: 100% !important; background-color: #2563eb; }
    </style>
    <link rel="stylesheet" href="<?= base_url('css/navbar.css') ?>">
</head>
<body class="bg-gray-50 dark:bg-gray-900">
    <!-- Navbar -->
 
      <!-- Navbar -->
      <nav class="site-navbar bg-white dark:bg-gray-800 shadow-md fixed w-full z-50">
        <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8 mr-64">
            <div class="nav-wrapper flex justify-between h-20">
                <div class="flex items-center">
                    <a href="#" class="flex items-center space-x-3">
                        <span class="ml-64 text-xl font-bold text-primary-800 dark:text-white">
                            <i class="fas fa-user-alt text-accent-600 mr-2"></i>
                            Admin - <span class="text-accent-600">Panel de Pedidos</span>
                        </span>
                    </a>
                </div>
                <div class="nav-links hidden md:flex items-center space-x-10">
                    <a href="<?= base_url('admin') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Dashboard</a>
                    <a href="<?= base_url('admin/usuarios') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Usuarios</a>
                    <a href="<?= base_url('admin/tiendas') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Tienda</a>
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
    <div class="h-24 md:h-44"></div>
    
    <section>
        <div class="max-w-7xl mx-auto mb-10 p-8 bg-white dark:bg-gray-800 rounded-xl shadow-lg">
            <?php if (session('success')): ?>
                <div class="mb-4 px-4 py-2 rounded-lg bg-green-100 text-green-800 text-sm text-center animate-fade-in">
                    <?= session('success') ?>
                </div>
            <?php endif; ?>
            <?php if (session('error')): ?>
                <div class="mb-4 px-4 py-2 rounded-lg bg-red-100 text-red-800 text-sm text-center animate-fade-in">
                    <?= session('error') ?>
                </div>
            <?php endif; ?>
            
            <!-- Header del pedido -->
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-primary-800 dark:text-white">Pedido #<?= esc($order['id']) ?></h2>
                    <p class="text-gray-600 dark:text-gray-300">Fecha: <?= esc(date('d/m/Y H:i', strtotime($order['created_at']))) ?></p>
                </div>
                <div class="flex items-center space-x-4">
                    <?php
                    $statusColors = [
                        'pending' => 'bg-yellow-100 text-yellow-800',
                        'processing' => 'bg-blue-100 text-blue-800',
                        'completed' => 'bg-green-100 text-green-800',
                        'cancelled' => 'bg-red-100 text-red-800'
                    ];
                    $statusLabels = [
                        'pending' => 'Pendiente',
                        'processing' => 'En proceso',
                        'completed' => 'Completado',
                        'cancelled' => 'Cancelado'
                    ];
                    $status = $order['status'];
                    $colorClass = $statusColors[$status] ?? 'bg-gray-100 text-gray-800';
                    $label = $statusLabels[$status] ?? ucfirst($status);
                    ?>
                    <span class="px-4 py-2 text-sm font-semibold rounded-full <?= $colorClass ?>">
                        <?= $label ?>
                    </span>
                    <a href="<?= base_url('admin/pedidos') ?>" 
                       class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
                        <i class="fas fa-arrow-left mr-2"></i>Volver
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Información del cliente -->
                <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-primary-800 dark:text-white mb-4">
                        <i class="fas fa-user mr-2"></i>Información del Cliente
                    </h3>
                    <div class="space-y-3">
                        <div>
                            <label class="text-sm text-gray-500 dark:text-gray-400">Nombre:</label>
                            <p class="font-medium text-gray-900 dark:text-white"><?= esc($order['username']) ?></p>
                        </div>
                        <div>
                            <label class="text-sm text-gray-500 dark:text-gray-400">Email:</label>
                            <p class="font-medium text-gray-900 dark:text-white"><?= esc($order['email']) ?></p>
                        </div>
                        <div>
                            <label class="text-sm text-gray-500 dark:text-gray-400">Teléfono:</label>
                            <p class="font-medium text-gray-900 dark:text-white"><?= esc($order['user_phone'] ?? 'No especificado') ?></p>
                        </div>
                        <div>
                            <label class="text-sm text-gray-500 dark:text-gray-400">Dirección de entrega:</label>
                            <p class="font-medium text-gray-900 dark:text-white"><?= esc($order['delivery_address'] ?? 'No especificada') ?></p>
                        </div>
                        <?php if (!empty($order['notes'])): ?>
                        <div>
                            <label class="text-sm text-gray-500 dark:text-gray-400">Notas:</label>
                            <p class="font-medium text-gray-900 dark:text-white"><?= esc($order['notes']) ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Resumen del pedido -->
                <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-primary-800 dark:text-white mb-4">
                        <i class="fas fa-receipt mr-2"></i>Resumen del Pedido
                    </h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-300">Subtotal:</span>
                            <span class="font-medium">$<?= esc(number_format($order['total'], 2)) ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-300">Envío:</span>
                            <span class="font-medium">$0.00</span>
                        </div>
                        <hr class="border-gray-300 dark:border-gray-600">
                        <div class="flex justify-between text-lg font-bold">
                            <span>Total:</span>
                            <span class="text-accent-600">$<?= esc(number_format($order['total'], 2)) ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Productos del pedido -->
            <div class="mt-8">
                <h3 class="text-lg font-semibold text-primary-800 dark:text-white mb-4">
                    <i class="fas fa-shopping-cart mr-2"></i>Productos del Pedido
                </h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-primary-100 dark:bg-primary-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Producto</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Cantidad</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Precio Unit.</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            <?php if (!empty($orderItems)): ?>
                                <?php foreach ($orderItems as $item): ?>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <?php if (!empty($item['imagen'])): ?>
                                                    <img src="<?= base_url('uploads/' . $item['imagen']) ?>" 
                                                         alt="<?= esc($item['nombre']) ?>" 
                                                         class="h-12 w-12 object-cover rounded-lg mr-4">
                                                <?php else: ?>
                                                    <div class="h-12 w-12 bg-gray-200 rounded-lg mr-4 flex items-center justify-center">
                                                        <i class="fas fa-image text-gray-400"></i>
                                                    </div>
                                                <?php endif; ?>
                                                <div>
                                                    <div class="font-medium text-gray-900 dark:text-white"><?= esc($item['nombre']) ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                            <?= esc($item['quantity']) ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                            $<?= esc(number_format($item['price'], 2)) ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                            $<?= esc(number_format($item['subtotal'], 2)) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="px-6 py-4 text-center text-gray-500 dark:text-gray-300">
                                        No se encontraron productos en este pedido.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Acciones del pedido -->
            <div class="mt-8 flex justify-between items-center">
                <div class="flex space-x-4">
                    <form action="<?= base_url('admin/actualizarEstadoPedido/' . $order['id']) ?>" method="post" class="inline">
                        <?= csrf_field() ?>
                        <select name="status" onchange="this.form.submit()" 
                                class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent-500">
                            <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>Pendiente</option>
                            <option value="processing" <?= $order['status'] === 'processing' ? 'selected' : '' ?>>En proceso</option>
                            <option value="completed" <?= $order['status'] === 'completed' ? 'selected' : '' ?>>Completado</option>
                            <option value="cancelled" <?= $order['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelado</option>
                        </select>
                    </form>
                </div>
                <div class="flex space-x-4">
                    <form action="<?= base_url('admin/eliminarPedido/' . $order['id']) ?>" method="post" class="inline">
                        <?= csrf_field() ?>
                        <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition"
                                onclick="return confirm('¿Seguro que deseas eliminar este pedido?')">
                            <i class="fas fa-trash mr-2"></i>Eliminar Pedido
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
