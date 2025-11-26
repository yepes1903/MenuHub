<!DOCTYPE html>
<html lang="es">
<head>
    <title>Usuarios - Admin | MenuHub</title>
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
        .nav-link[href='<?= base_url('admin/usuarios') ?>']::after { width: 100% !important; background-color: #2563eb; }

  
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
                            Admin - <span class="text-accent-600">Panel de Usuarios</span>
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
        </div>x
    </nav>

    <!-- Separador visual para evitar que el panel se fusione con el navbar -->
    <div class="h-24 md:h-44"></div>

    <section>

    <div class="max-w-7xl mx-auto mb-10 p-8 bg-white dark:bg-gray-800 rounded-xl shadow-lg">
        <?php if (isset($stats)): ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
            <div class="p-4 rounded-xl bg-primary-50 dark:bg-gray-700">
                <div class="text-sm text-gray-500 dark:text-gray-300">Usuarios totales</div>
                <div class="text-2xl font-bold text-primary-800 dark:text-white"><?= esc($stats['total_users'] ?? 0) ?></div>
            </div>
            <div class="p-4 rounded-xl bg-primary-50 dark:bg-gray-700">
                <div class="text-sm text-gray-500 dark:text-gray-300">Administradores</div>
                <div class="text-2xl font-bold text-primary-800 dark:text-white"><?= esc($stats['admins'] ?? 0) ?></div>
            </div>
            
        </div>
        <?php endif; ?>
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
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-primary-800 dark:text-white">Gestión de Usuarios</h2>
            <button onclick="openCreateUserModal()" 
                    class="px-5 py-2 bg-accent-600 text-white rounded-full hover:bg-accent-700 transition flex items-center gap-2">
                <i class="fas fa-plus"></i>
                <span>Crear Usuario</span>
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-primary-100 dark:bg-primary-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Usuario</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Dirección</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Teléfono</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Rol</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                    <?php if (isset($users) && count($users) > 0): ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white"><?= esc($user['id']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white"><?= esc($user['username']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white"><?= esc($user['email']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white"><?= esc($user['adress']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white"><?= esc($user['phone']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white"><?= esc($user['role']) ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white flex gap-2">
                                    <button type="button" class="inline-block px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 transition" title="Editar" onclick="openEditModal(<?= $user['id'] ?>, '<?= esc($user['username'], 'js') ?>', '<?= esc($user['email'], 'js') ?>', '<?= esc($user['adress'], 'js') ?>', '<?= esc($user['phone'], 'js') ?>')"><i class="fas fa-edit"></i></button>
                                    <form action="<?= base_url('admin/eliminarUsuario/' . $user['id']) ?>" method="post" style="display:inline;">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="inline-block px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 transition" title="Eliminar" onclick="return confirm('¿Seguro que deseas eliminar este usuario?');"><i class="fas fa-trash"></i></button>
                                    </form>
                                    <form action="<?= base_url('admin/cambiarRol/' . $user['id']) ?>" method="post" style="display:inline;">
                                        <?= csrf_field() ?>
                                        <select name="role" class="inline-block px-2 py-1 rounded border border-gray-300 text-gray-700" onchange="this.form.submit()">
                                            <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>User</option>
                                            <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                        </select>
                                    </form>
                                </td>
<!-- Modal flotante para editar usuario -->
<div id="editUserModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40 hidden">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-8 w-full max-w-lg relative animate-fade-in">
        <button onclick="closeEditModal()" class="absolute top-2 right-2 text-gray-400 hover:text-gray-700 text-2xl">&times;</button>
        <h2 class="text-2xl font-bold mb-6 text-primary-800 dark:text-white">Editar Usuario</h2>
        <form id="editUserForm" method="post" action="<?= base_url('admin/actualizar_user') ?>" class="space-y-4">
            <input type="hidden" name="id" id="editUserId">
            <?= csrf_field() ?>
            <div>
                <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Usuario</label>
                <input type="text" name="username" id="editUsername" class="w-full px-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-600 text-sm">
            </div>
            <div>
                <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Email</label>
                <input type="email" name="email" id="editEmail" class="w-full px-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-600 text-sm">
            </div>
            <div>
                <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Dirección</label>
                <input type="text" name="adress" id="editAdress" class="w-full px-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-600 text-sm">
            </div>
            <div>
                <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Teléfono</label>
                <input type="text" name="phone" id="editPhone" class="w-full px-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-600 text-sm">
            </div>
            <div class="relative">
    <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Contraseña<span class="text-xs text-gray-400">(solo si cambias la contraseña)</span></label>
    <div class="relative">
        <input type="password" name="password" id="editPassword" 
               class="w-full px-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-600 text-sm pr-10" 
               autocomplete="new-password">
        <button type="button" onclick="togglePasswordVisibility('editPassword', this)" 
                class="absolute inset-y-0 mb-5 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 mt-5">
            <i class="far fa-eye"></i>
        </button>
    </div>
</div>
            <div class="flex justify-end gap-4 mt-4">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 bg-gray-400 text-white rounded-full hover:bg-gray-500 transition">Cancelar</button>
                <button type="submit" class="px-4 py-2 bg-accent-600 text-white rounded-full hover:bg-accent-700 transition">Guardar</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal para crear usuario -->
<div id="createUserModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40 hidden">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-8 w-full max-w-lg relative animate-fade-in">
        <button onclick="closeCreateUserModal()" class="absolute top-2 right-2 text-gray-400 hover:text-gray-700 text-2xl">&times;</button>
        <h2 class="text-2xl font-bold mb-6 text-primary-800 dark:text-white">Crear Nuevo Usuario</h2>
        <form id="createUserForm" method="post" action="<?= base_url('admin/crearUsuario') ?>" class="space-y-4">
            <?= csrf_field() ?>
            <div>
                <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Usuario *</label>
                <input type="text" name="username" id="createUsername" required
                       class="w-full px-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-600 text-sm"
                       placeholder="Nombre de usuario">
            </div>
            <div>
                <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Email *</label>
                <input type="email" name="email" id="createEmail" required
                       class="w-full px-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-600 text-sm"
                       placeholder="correo@ejemplo.com">
            </div>
            <div>
                <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Contraseña *</label>
                <div class="relative">
                    <input type="password" name="password" id="createPassword" required
                           class="w-full px-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-600 text-sm pr-10"
                           placeholder="Mínimo 8 caracteres" autocomplete="new-password">
                    <button type="button" onclick="togglePasswordVisibility('createPassword', this)" 
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                        <i class="far fa-eye"></i>
                    </button>
                </div>
            </div>
            <div>
                <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Confirmar Contraseña *</label>
                <div class="relative">
                    <input type="password" name="confirm_password" id="createConfirmPassword" required
                           class="w-full px-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-600 text-sm pr-10"
                           placeholder="Repetir contraseña" autocomplete="new-password">
                    <button type="button" onclick="togglePasswordVisibility('createConfirmPassword', this)" 
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                        <i class="far fa-eye"></i>
                    </button>
                </div>
            </div>
            <div>
                <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Dirección</label>
                <input type="text" name="adress" id="createAdress"
                       class="w-full px-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-600 text-sm"
                       placeholder="Dirección del usuario">
            </div>
            <div>
                <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Teléfono</label>
                <input type="text" name="phone" id="createPhone"
                       class="w-full px-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-600 text-sm"
                       placeholder="Número de teléfono">
            </div>
            <div>
                <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Rol *</label>
                <select name="role" id="createRole" required
                        class="w-full px-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-600 text-sm">
                    <option value="">Seleccionar rol</option>
                    <option value="user">Usuario</option>
                    <option value="admin">Administrador</option>
                </select>
            </div>
            <div class="flex justify-end gap-4 mt-6">
                <button type="button" onclick="closeCreateUserModal()" 
                        class="px-4 py-2 bg-gray-400 text-white rounded-full hover:bg-gray-500 transition">Cancelar</button>
                <button type="submit" class="px-4 py-2 bg-accent-600 text-white rounded-full hover:bg-accent-700 transition">
                    Crear Usuario
                </button>
            </div>
        </form>
    </div>
</div>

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
</script>

<script>
function openEditModal(id, username, email, adress, phone, password) {
    document.getElementById('editUserId').value = id;
    document.getElementById('editUsername').value = username;
    document.getElementById('editEmail').value = email;
    document.getElementById('editAdress').value = adress;
    document.getElementById('editPhone').value = phone;
    document.getElementById('editPassword').value = password;
    document.getElementById('editUserModal').classList.remove('hidden');
}
function closeEditModal() {
    document.getElementById('editUserModal').classList.add('hidden');
}

// Funciones para el modal de crear usuario
function openCreateUserModal() {
    document.getElementById('createUserModal').classList.remove('hidden');
    // Limpiar el formulario
    document.getElementById('createUserForm').reset();
}

function closeCreateUserModal() {
    document.getElementById('createUserModal').classList.add('hidden');
}

// Validación del formulario de crear usuario
document.getElementById('createUserForm').onsubmit = function(e) {
    const password = document.getElementById('createPassword').value;
    const confirmPassword = document.getElementById('createConfirmPassword').value;
    
    if (password !== confirmPassword) {
        e.preventDefault();
        alert('Las contraseñas no coinciden');
        return false;
    }
    
    if (password.length < 8) {
        e.preventDefault();
        alert('La contraseña debe tener al menos 8 caracteres');
        return false;
    }
};

document.getElementById('editUserForm').onsubmit = function(e) {
    
};
</script>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-gray-500 dark:text-gray-300">No hay usuarios registrados.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</section>

    <script>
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