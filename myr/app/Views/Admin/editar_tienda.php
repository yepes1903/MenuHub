<!DOCTYPE html>
<html lang="es">
<head>
    <title>Editar Tienda - Admin | MenuHub</title>
    <link rel="icon" type="image/png" href="<?= base_url('images/Menu.png') ?>">
    <script src="https://cdn.tailwindcss.com"></script>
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
        }
        .nav-link[href='<?= base_url('admin/tiendas') ?>']::after { width: 100% !important; background-color: #2563eb; }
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
                                <span id="notification-badge" class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center"><?= $notificationCount > 99 ? '99+' : $notificationCount ?></span>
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

            <!-- Header -->
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-primary-800 dark:text-white">Editar Tienda</h1>
                    <p class="text-gray-600 dark:text-gray-400 mt-2"><?= esc($tienda['tienda_nombre']) ?></p>
                </div>
                <a href="<?= base_url('admin/tiendas') ?>" 
                   class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition flex items-center gap-2">
                    <i class="fas fa-arrow-left"></i>
                    Volver
                </a>
            </div>

            <!-- Formulario de edición -->
            <form action="<?= base_url('admin/tiendas/actualizar/' . $tienda['id']) ?>" method="post" class="space-y-8">
                <?= csrf_field() ?>
                
                <!-- Información de la tienda -->
                <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-6">
                    <h3 class="text-xl font-semibold text-primary-800 dark:text-white mb-6 flex items-center gap-2">
                        <i class="fas fa-store text-accent-600"></i>
                        Información de la Tienda
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nombre de la Tienda *</label>
                            <input type="text" name="tienda_nombre" value="<?= esc($tienda['tienda_nombre']) ?>" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent-600 dark:bg-gray-600 dark:border-gray-500 dark:text-white">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Categoría *</label>
                            <input type="text" name="categoria" value="<?= esc($tienda['categoria']) ?>" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent-600 dark:bg-gray-600 dark:border-gray-500 dark:text-white">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Horario de Atención *</label>
                            <input type="text" name="horario" value="<?= esc($tienda['horario']) ?>" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent-600 dark:bg-gray-600 dark:border-gray-500 dark:text-white"
                                   placeholder="Ej: 8:00 AM - 10:00 PM">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Estado *</label>
                            <select name="estado" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent-600 dark:bg-gray-600 dark:border-gray-500 dark:text-white">
                                <option value="pendiente" <?= $tienda['estado'] === 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                                <option value="activo" <?= $tienda['estado'] === 'activo' ? 'selected' : '' ?>>Activo</option>
                                <option value="inactivo" <?= $tienda['estado'] === 'inactivo' ? 'selected' : '' ?>>Inactivo</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Información del propietario -->
                <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-6">
                    <h3 class="text-xl font-semibold text-primary-800 dark:text-white mb-6 flex items-center gap-2">
                        <i class="fas fa-user text-accent-600"></i>
                        Información del Propietario
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nombre del Propietario *</label>
                            <input type="text" name="propietario_nombre" value="<?= esc($tienda['propietario_nombre']) ?>" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent-600 dark:bg-gray-600 dark:border-gray-500 dark:text-white">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email *</label>
                            <input type="email" name="email" value="<?= esc($tienda['email']) ?>" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent-600 dark:bg-gray-600 dark:border-gray-500 dark:text-white">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Teléfono *</label>
                            <input type="text" name="telefono" value="<?= esc($tienda['telefono']) ?>" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent-600 dark:bg-gray-600 dark:border-gray-500 dark:text-white">
                        </div>
                    </div>
                </div>

                <!-- Información de contacto -->
                <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-6">
                    <h3 class="text-xl font-semibold text-primary-800 dark:text-white mb-6 flex items-center gap-2">
                        <i class="fas fa-map-marker-alt text-accent-600"></i>
                        Información de Contacto
                    </h3>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Dirección *</label>
                        <textarea name="direccion" required rows="3"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent-600 dark:bg-gray-600 dark:border-gray-500 dark:text-white"><?= esc($tienda['direccion']) ?></textarea>
                    </div>
                </div>

                <!-- Cambio de contraseña -->
                <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-6">
                    <h3 class="text-xl font-semibold text-primary-800 dark:text-white mb-6 flex items-center gap-2">
                        <i class="fas fa-lock text-accent-600"></i>
                        Cambio de Contraseña
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nueva Contraseña</label>
                            <div class="relative">
                                <input type="password" name="nueva_password" id="nueva_password"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent-600 dark:bg-gray-600 dark:border-gray-500 dark:text-white pr-10"
                                       placeholder="Dejar vacío para mantener la actual">
                                <button type="button" onclick="togglePasswordVisibility('nueva_password', this)" 
                                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                    <i class="far fa-eye"></i>
                                </button>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Dejar vacío para mantener la contraseña actual</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Confirmar Nueva Contraseña</label>
                            <div class="relative">
                                <input type="password" name="confirmar_password" id="confirmar_password"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent-600 dark:bg-gray-600 dark:border-gray-500 dark:text-white pr-10"
                                       placeholder="Confirmar nueva contraseña">
                                <button type="button" onclick="togglePasswordVisibility('confirmar_password', this)" 
                                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                    <i class="far fa-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Botones de acción -->
                <div class="flex justify-end gap-4 pt-6 border-t border-gray-200 dark:border-gray-600">
                    <a href="<?= base_url('admin/tiendas') ?>" 
                       class="px-6 py-3 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
                        Cancelar
                    </a>
                    <button type="submit" 
                            class="px-6 py-3 bg-accent-600 text-white rounded-lg hover:bg-accent-700 transition">
                        Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </section>

    <script>
        function togglePasswordVisibility(inputId, button) {
            const passwordInput = document.getElementById(inputId);
            const icon = button.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }

        // Validación del formulario
        document.querySelector('form').addEventListener('submit', function(e) {
            const nuevaPassword = document.getElementById('nueva_password').value;
            const confirmarPassword = document.getElementById('confirmar_password').value;
            
            if (nuevaPassword && nuevaPassword !== confirmarPassword) {
                e.preventDefault();
                alert('Las contraseñas no coinciden');
                return false;
            }
            
            if (nuevaPassword && nuevaPassword.length < 8) {
                e.preventDefault();
                alert('La contraseña debe tener al menos 8 caracteres');
                return false;
            }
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

