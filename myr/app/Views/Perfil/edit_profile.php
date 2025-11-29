<!DOCTYPE html>
<html lang="es" class="light scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil - MenuHub</title>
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
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-out',
                        'slide-up': 'slideUp 0.5s ease-out',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                        slideUp: {
                            '0%': { transform: 'translateY(20px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' },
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
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Dark Mode CSS -->
    <link rel="stylesheet" href="<?= base_url('css/dark-mode.css') ?>">
    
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
        .form-input {
            transition: all 0.3s ease;
        }
        .form-input:focus {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.15);
        }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900">
<nav class="bg-white shadow-md fixed w-full z-50">
        <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="#" class="flex items-center space-x-3">
                        <span class="text-xl font-bold text-primary-800 dark:text-gray-300">
                            <?= esc(session('username')) ?>, Profi<span class="text-accent-600">le 's</span>
                        </span>
                    </a>
                </div>
                <div class="hidden md:flex items-center space-x-8 mr-62">
                    <a href="<?= base_url('quemas') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-gray-300">Inicio</a>
                    <a href="<?= base_url('productos') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-gray-300">Productos
                    </a>
                    
                    <a href="<?= base_url('locales') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-gray-300">Locales</a>
                    <a href="<?= base_url('resenas') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-gray-300">Reseñas</a>
                    <a href="<?= base_url('quemas') ?>" class="px-6 py-3 rounded-full bg-accent-600 text-white hover:bg-accent-700 transition-all duration-300 transform hover:scale-105 hover:shadow-xl">Volver</a>
                </div>
                <div class="ml-16 mt-6 relative">
                    <a href="<?= base_url('carrito') ?>" class="flex items-center justify-center text-accent-600 hover:text-accent-800" title="Carrito de compras">
                        <i class="fas fa-shopping-cart text-2xl"></i>
                    </a>
                    <span id="cart-badge" class="absolute -top-2.5 -right-2 bg-blue-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center hidden">0</span>
                </div>
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-button" class="text-primary-600 hover:text-primary-800 focus:outline-none">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-200">
            <div class="px-4 py-2 space-y-3">
                <a href="<?= base_url('quemas') ?>" class="block py-2 text-primary-600 hover:text-primary-800">Inicio</a>
                <a href="#about" class="block py-2 text-primary-600 hover:text-primary-800">Nosotros</a>
                <a href="#team" class="block py-2 text-primary-600 hover:text-primary-800">Equipo</a>
                <a href="productos" class="block py-2 text-primary-600 hover:text-primary-800">Productos</a>
                <a href="<?= base_url('reseñas') ?>" class="block py-2 text-primary-600 hover:text-primary-800">Reseñas</a>
        </div>
    </nav>

    <!-- Contenido Principal -->
    <div class="pt-20 pb-20 min-h-screen bg-gray-50 dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            
            <!-- Mensajes de Flash -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-lg animate-fade-in">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        <p><?= session()->getFlashdata('success') ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg animate-fade-in">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <p><?= session()->getFlashdata('error') ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (isset($errors)): ?>
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg animate-fade-in">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        <span class="font-semibold">Errores encontrados:</span>
                    </div>
                    <ul class="list-disc list-inside">
                        <?php foreach ($errors as $error): ?>
                            <li><?= $error ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- Título de la página -->
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold text-primary-800 dark:text-white mb-4">
                    Perfil
                </h1>
                <p class="text-lg text-gray-600 dark:text-gray-300">
                    Actualiza tu información personal y preferencias
                </p>
            </div>

            <!-- Contenido principal en grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Formulario principal -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Formulario de Edición -->
                    <form id="editProfileForm" class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-8 animate-slide-up" action="<?= base_url('user/updateProfile') ?>" method="POST">
                        <?= csrf_field() ?>
                        
                        <!-- Información Personal -->
                        <div class="mb-8">
                            <h3 class="text-xl font-semibold text-gray-800 dark:text-white mb-6 flex items-center">
                                <i class="fas fa-user mr-3 text-accent-600"></i>
                                Información Personal
                            </h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Usuario -->
                                <div class="space-y-2">
                                    <label for="ep-username" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                        Nombre de Usuario
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-user text-gray-400"></i>
                                        </div>
                                        <input type="text" name="username" id="ep-username" value="<?= old('username', $user['username']) ?>" 
                                               required minlength="3" maxlength="20"
                                               class="form-input w-full pl-10 pr-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-accent-500 focus:border-accent-500 dark:bg-gray-700 dark:text-white"
                                               placeholder="Nombre de Usuario">
                                    </div>
                                    <p class="text-xs text-red-600 mt-1 hidden" data-error="username"></p>
                                </div>

                                <!-- Email -->
                                <div class="space-y-2">
                                    <label for="ep-email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                        Correo Electrónico
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-envelope text-gray-400"></i>
                                        </div>
                                        <input type="email" name="email" id="ep-email" value="<?= old('email', $user['email']) ?>" 
                                               required
                                               class="form-input w-full pl-10 pr-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-accent-500 focus:border-accent-500 dark:bg-gray-700 dark:text-white"
                                               placeholder="Correo Electrónico">
                                    </div>
                                    <p class="text-xs text-red-600 mt-1 hidden" data-error="email"></p>
                                </div>

                                <!-- Dirección -->
                                <div class="space-y-2">
                                    <label for="ep-adress" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                        Dirección
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-map-marker-alt text-gray-400"></i>
                                        </div>
                                        <input type="text" name="adress" id="ep-adress" value="<?= old('adress', $user['adress']) ?>" 
                                               maxlength="255"
                                               class="form-input w-full pl-10 pr-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-accent-500 focus:border-accent-500 dark:bg-gray-700 dark:text-white"
                                               placeholder="Dirección">
                                    </div>
                                    <p class="text-xs text-red-600 mt-1 hidden" data-error="adress"></p>
                                </div>

                                <!-- Teléfono -->
                                <div class="space-y-2">
                                    <label for="ep-phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                        Teléfono
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-phone text-gray-400"></i>
                                        </div>
                                        <input type="text" name="phone" id="ep-phone" value="<?= old('phone', $user['phone']) ?>" 
                                               pattern="^[0-9 +()-]{7,20}$"
                                               class="form-input w-full pl-10 pr-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-accent-500 focus:border-accent-500 dark:bg-gray-700 dark:text-white"
                                               placeholder="Teléfono">
                                    </div>
                                    <p class="text-xs text-red-600 mt-1 hidden" data-error="phone"></p>
                                </div>
                            </div>
                        </div>

                        <!-- Contraseña -->
                        <div class="mb-8">
                            <h3 class="text-xl font-semibold text-gray-800 dark:text-white mb-6 flex items-center">
                                <i class="fas fa-lock mr-3 text-accent-600"></i>
                                Seguridad
                            </h3>
                            
                            <div class="space-y-2">
                                <label for="ep-new-password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Nueva Contraseña
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-lock text-gray-400"></i>
                                    </div>
                                    <input type="password" name="new_password" id="ep-new-password"
                                           class="form-input w-full pl-10 pr-12 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-accent-500 focus:border-accent-500 dark:bg-gray-700 dark:text-white"
                                           placeholder="Nueva Contraseña (Dejar en blanco para no cambiar)">
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                        <i class="fas fa-eye-slash toggle cursor-pointer text-gray-400 hover:text-gray-600"></i>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <button type="button" id="btn-open-password-modal" 
                                            class="px-4 py-2 text-sm rounded-lg bg-accent-100 text-accent-700 border border-accent-200 hover:bg-accent-200 transition-colors">
                                        <i class="fas fa-cog mr-2"></i>Configurar Contraseña
                                    </button>
                                    <div id="pw-strength" class="text-sm text-gray-600 dark:text-gray-400"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-gray-200 dark:border-gray-700">
                            <a href="<?= base_url('quemas') ?>" 
                               class="flex items-center justify-center px-6 py-3 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                <i class="fas fa-arrow-left mr-2"></i>
                                Volver al Inicio
                            </a>
                            <button type="button" id="btn-open-confirm"
                                    class="flex-1 flex items-center justify-center px-6 py-3 bg-accent-600 text-white rounded-lg hover:bg-accent-700 transition-all duration-300 transform hover:scale-105 shadow-lg">
                                <i class="fas fa-save mr-2"></i>
                                Actualizar Perfil
                            </button>
                        </div>
                    </form>

                    <!-- Favoritos -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white flex items-center">
                                <i class="fas fa-heart mr-2 text-blue-500"></i>
                                Mis Favoritos
                                <span id="favorites-count" class="ml-2 px-2 py-1 bg-blue-500 text-white text-xs rounded-full hidden">0</span>
                            </h3>
                            <div class="flex gap-2">
                                <button id="btn-refresh-favorites" 
                                        class="p-2 text-gray-600 hover:text-blue-600 dark:text-gray-400 dark:hover:text-blue-400 transition-colors"
                                        title="Actualizar favoritos">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                                <a href="<?= base_url('favorites') ?>" 
                                   class="p-2 text-gray-600 hover:text-blue-600 dark:text-gray-400 dark:hover:text-blue-400 transition-colors"
                                   title="Ver todos los favoritos">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                            </div>
                        </div>
                        <div id="favorites-empty" class="text-center py-8 text-gray-500 dark:text-gray-400 hidden">
                            <i class="fas fa-heart-broken text-3xl mb-3"></i>
                            <p>No tienes favoritos aún</p>
                            <a href="<?= base_url('productos') ?>" class="text-blue-500 hover:text-blue-600 text-sm mt-2 inline-block">
                                Explorar productos
                            </a>
                        </div>
                        <div id="favorites-list" class="space-y-3 max-h-80 overflow-y-auto"></div>
                        <div class="mt-4 text-center">
                            <a href="<?= base_url('favorites') ?>" 
                               class="text-sm text-blue-500 hover:text-blue-600 hidden" 
                               id="btn-view-all-favorites">
                                Ver todos los favoritos
                            </a>
                        </div>
                    </div>
                    
                    <!-- Accesos Rápidos -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white flex items-center">
                                <i class="fas fa-rocket mr-2 text-accent-600"></i>
                                Accesos Rápidos
                            </h3>
                            <button id="btn-help" class="text-accent-600 hover:text-accent-700 text-sm">
                                <i class="fas fa-question-circle"></i>
                            </button>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <a href="<?= base_url('productos') ?>" 
                               class="flex items-center px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 text-sm text-gray-700 dark:text-gray-300 transition-colors">
                                <i class="fas fa-shopping-bag mr-3 text-accent-600"></i>
                                Productos
                            </a>
                            <a href="<?= base_url('locales') ?>" 
                               class="flex items-center px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 text-sm text-gray-700 dark:text-gray-300 transition-colors">
                                <i class="fas fa-map-marker-alt mr-3 text-accent-600"></i>
                                Locales
                            </a>
                            <a href="<?= base_url('resenas') ?>" 
                               class="flex items-center px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 text-sm text-gray-700 dark:text-gray-300 transition-colors">
                                <i class="fas fa-star mr-3 text-accent-600"></i>
                                Reseñas
                            </a>
                            <a href="<?= base_url('carrito') ?>" 
                               class="flex items-center px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 text-sm text-gray-700 dark:text-gray-300 transition-colors">
                                <i class="fas fa-shopping-cart mr-3 text-accent-600"></i>
                                Carrito
                            </a>
                            <?php if (session('role') === 'admin'): ?>
                            <a href="<?= base_url('admin') ?>" 
                               class="flex items-center px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 text-sm text-gray-700 dark:text-gray-300 transition-colors">
                                <i class="fas fa-cog mr-3 text-accent-600"></i>
                                Panel Admin
                            </a>
                            <?php endif; ?>
                            <a href="<?= base_url('logout') ?>" 
                               class="flex items-center px-4 py-3 rounded-xl border border-red-200 dark:border-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 text-sm text-red-600 dark:text-red-400 transition-colors">
                                <i class="fas fa-sign-out-alt mr-3"></i>
                                Cerrar Sesión
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Barra Lateral -->
                <div class="lg:col-span-1 space-y-6">
                    <!-- Historial de Pedidos -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white flex items-center">
                                <i class="fas fa-history mr-2 text-accent-600"></i>
                                Historial de Pedidos
                            </h3>
                            <button id="btn-refresh-orders" class="text-accent-600 hover:text-accent-700 text-sm">
                                <i class="fas fa-sync-alt"></i>
                            </button>
                        </div>
                        <div id="orders-empty" class="text-center py-8 text-gray-500 dark:text-gray-400 hidden">
                            <i class="fas fa-shopping-bag text-3xl mb-3"></i>
                            <p>No tienes pedidos aún</p>
                        </div>
                        <div id="orders-list" class="space-y-4 max-h-80 overflow-y-auto"></div>
                    </div>

                    <!-- Notificaciones -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white flex items-center">
                                <i class="fas fa-bell mr-2 text-accent-600"></i>
                                Notificaciones
                                <span id="notification-count" class="ml-2 px-2 py-1 bg-blue-500 text-white text-xs font-bold rounded-full min-w-[20px] text-center animate-pulse hidden">0</span>
                            </h3>
                            <div class="flex gap-2">
                                <button id="btn-refresh-notifications" 
                                        class="p-2 text-gray-600 hover:text-accent-600 dark:text-gray-400 dark:hover:text-accent-400 transition-colors"
                                        title="Actualizar notificaciones">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                                <button id="btn-mark-all-read" 
                                        class="p-2 text-gray-600 hover:text-green-600 dark:text-gray-400 dark:hover:text-green-400 transition-colors"
                                        title="Marcar todas como leídas">
                                    <i class="fas fa-check-double"></i>
                                </button>
                            </div>
                        </div>
                        <div id="notifications-empty" class="text-center py-8 text-gray-500 dark:text-gray-400 hidden">
                            <i class="fas fa-bell-slash text-3xl mb-3"></i>
                            <p>No tienes notificaciones</p>
                        </div>
                        <div id="notifications-list" class="space-y-3 max-h-80 overflow-y-auto"></div>
                        <div class="mt-4 text-center">
                            <button id="btn-load-more-notifications" class="text-sm text-accent-600 hover:text-accent-700 hidden">
                                Cargar más notificaciones
                            </button>
                        </div>
                    </div>

                    <!-- Información del Usuario -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-6 flex items-center">
                            <i class="fas fa-info-circle mr-2 text-accent-600"></i>
                            Información
                            <span id="notification-status" class="ml-2 px-2 py-1 bg-gray-400 text-white text-xs font-bold rounded-full hidden">
                                <i class="fas fa-bell"></i>
                            </span>
                        </h3>
                        <div class="space-y-4">
                            <button id="btn-download-profile" 
                                    class="w-full flex items-center justify-center px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 text-sm text-gray-700 dark:text-gray-300 transition-colors">
                                <i class="fas fa-download mr-2"></i>
                                Descargar Datos (JSON)
                            </button>
                            <button id="btn-create-test-notification" 
                                    class="w-full flex items-center justify-center px-4 py-3 rounded-xl border border-accent-200 dark:border-accent-600 hover:bg-accent-50 dark:hover:bg-accent-900/20 text-sm text-accent-700 dark:text-accent-300 transition-colors">
                                <i class="fas fa-bell mr-2"></i>
                                Crear Notificación de Prueba
                            </button>
                            <?php $uid = $user['id'] ?? null; if ($uid): ?>
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">ID de Usuario:</span>
                                    <button id="btn-copy-id" class="text-accent-600 hover:text-accent-700 text-sm">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                                <code id="user-id-code" class="block mt-2 px-2 py-1 bg-gray-100 dark:bg-gray-600 rounded text-xs font-mono"><?= esc($uid) ?></code>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    


    <!-- Modales -->
    <div id="modal-confirm" class="fixed inset-0 z-50 hidden bg-black/40 flex items-center justify-center">
        <div class="bg-white rounded-2xl w-full max-w-md p-6">
            <h3 class="text-lg font-semibold text-primary-800 mb-4">Confirmar cambios</h3>
            <div class="text-sm text-gray-700 space-y-1 mb-6" id="confirm-summary"></div>
            <div class="flex justify-end gap-3">
                <button type="button" id="btn-cancel-confirm" class="px-4 py-2 rounded-full bg-gray-200 text-gray-700 hover:bg-gray-300">Cancelar</button>
                <button type="button" id="btn-submit-form" class="px-4 py-2 rounded-full bg-accent-600 text-white hover:bg-accent-700">Confirmar</button>
            </div>
        </div>
    </div>

    <div id="modal-password" class="fixed inset-0 z-50 hidden bg-black/40 flex items-center justify-center">
        <div class="bg-white rounded-2xl w-full max-w-md p-6">
            <h3 class="text-lg font-semibold text-primary-800 mb-4">Cambiar contraseña</h3>
            <div class="space-y-3">
                <input type="password" id="mp-new" class="w-full px-4 py-2 rounded-full border border-gray-300" placeholder="Nueva contraseña">
                <input type="password" id="mp-confirm" class="w-full px-4 py-2 rounded-full border border-gray-300" placeholder="Confirmar contraseña">
                <p id="mp-msg" class="text-xs text-gray-600"></p>
            </div>
            <div class="flex justify-end gap-3 mt-6">
                <button type="button" id="btn-cancel-password" class="px-4 py-2 rounded-full bg-gray-200 text-gray-700 hover:bg-gray-300">Cancelar</button>
                <button type="button" id="btn-apply-password" class="px-4 py-2 rounded-full bg-accent-600 text-white hover:bg-accent-700">Aplicar</button>
            </div>
        </div>
    </div>

    <div id="modal-help" class="fixed inset-0 z-50 hidden bg-black/40 flex items-center justify-center">
        <div class="bg-white rounded-2xl w-full max-w-md p-6">
            <h3 class="text-lg font-semibold text-primary-800 mb-2">Ayuda y atajos</h3>
            <ul class="text-sm text-gray-700 list-disc ml-5 space-y-1">
                <li>Presiona <b>?</b> para abrir esta ayuda.</li>
                <li>Presiona <b>Ctrl + S</b> para abrir la confirmación de guardado.</li>
                <li>Usa el <b>toggle de tema</b> para modo claro/oscuro (se recuerda).</li>
                <li>Descarga tus datos visibles en <b>JSON</b> para respaldo.</li>
            </ul>
            <div class="flex justify-end mt-6">
                <button type="button" id="btn-close-help" class="px-4 py-2 rounded-full bg-accent-600 text-white hover:bg-accent-700">Entendido</button>
            </div>
        </div>
    </div>
<script>
    async function loadCartCount() {
    try {
        const response = await fetch('<?= base_url('carrito/count') ?>', {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        if (response.ok) {
            const data = await response.json();
            const badge = document.getElementById('cart-badge');
            
            if (badge && data.count > 0) {
                badge.textContent = data.count > 99 ? '99+' : data.count;
                badge.classList.remove('hidden');
            } else if (badge) {
                badge.classList.add('hidden');
            }
        }
    } catch (error) {
        console.log('No se pudo cargar el contador del carrito');
    }
}

// Llamar la función al cargar la página
if (<?= session('logged_in') ? 'true' : 'false' ?>) {
    loadCartCount();
    setInterval(loadCartCount, 10000); // Actualizar cada 10 segundos
}
</script>
    <script>
        // Toggle de contraseña para el campo de nueva contraseña
        document.querySelectorAll('.toggle').forEach(toggle => {
            const input = toggle.closest('.relative').querySelector('input[type="password"]');
            toggle.addEventListener('click', () => {
                if (input.type === "password") {
                    input.type = "text";
                    toggle.classList.replace("fa-eye-slash", "fa-eye");
                } else {
                    input.type = "password";
                    toggle.classList.replace("fa-eye", "fa-eye-slash");
                }
            });
        });

        // Utilidades UI
        function show(el){ el.classList.remove('hidden'); }
        function hide(el){ el.classList.add('hidden'); }
        function setErr(field, msg){
            const err = document.querySelector(`[data-error="${field}"]`);
            if(!err) return; 
            if(msg){ err.textContent = msg; err.classList.remove('hidden'); }
            else { err.textContent = ''; err.classList.add('hidden'); }
        }

        // Validación en tiempo real
        const form = document.getElementById('editProfileForm');
        const u = document.getElementById('ep-username');
        const e = document.getElementById('ep-email');
        const a = document.getElementById('ep-adress');
        const p = document.getElementById('ep-phone');
        const np = document.getElementById('ep-new-password');

        if(u){ u.addEventListener('input',()=>{
            const v=u.value.trim();
            setErr('username', v.length<3?'Mínimo 3 caracteres.': (v.length>20?'Máximo 20 caracteres.':'') );
        });}
        if(e){ e.addEventListener('input',()=>{
            const v=e.value.trim();
            const ok=/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v);
            setErr('email', ok?'' : 'Correo inválido.');
        });}
        if(a){ a.addEventListener('input',()=>{
            const v=a.value.trim();
            setErr('adress', v.length>255?'Máximo 255 caracteres.':'');
        });}
        if(p){ p.addEventListener('input',()=>{
            const v=p.value.trim();
            const ok=/^[0-9 +()\-]{7,20}$/.test(v);
            setErr('phone', (v && !ok)?'Formato no válido.':'');
        });}

        // Medidor de fortaleza de contraseña
        function strengthScore(pass){
            let s=0; if(!pass) return 0; 
            if(pass.length>=8) s++; if(/[A-Z]/.test(pass)) s++; if(/[a-z]/.test(pass)) s++; if(/\d/.test(pass)) s++; if(/[^A-Za-z0-9]/.test(pass)) s++;
            return s;
        }
        function strengthText(s){
            return ['','Muy débil','Débil','Media','Fuerte','Muy fuerte'][s]||'';
        }
        const pwStrength = document.getElementById('pw-strength');
        if(np && pwStrength){ np.addEventListener('input',()=>{
            const s=strengthScore(np.value);
            pwStrength.textContent = np.value?`Fortaleza: ${strengthText(s)}`:'';
        });}

        // Modal Confirmación
        const modalConfirm = document.getElementById('modal-confirm');
        const confirmSummary = document.getElementById('confirm-summary');
        document.getElementById('btn-open-confirm')?.addEventListener('click', ()=>{
            const changes=[];
            if(u && u.value.trim() !== '<?= esc($user['username']) ?>') changes.push(`<b>Usuario:</b> ${u.value.trim()}`);
            if(e && e.value.trim() !== '<?= esc($user['email']) ?>') changes.push(`<b>Email:</b> ${e.value.trim()}`);
            if(a && a.value.trim() !== '<?= esc($user['adress']) ?>') changes.push(`<b>Dirección:</b> ${a.value.trim()}`);
            if(p && p.value.trim() !== '<?= esc($user['phone']) ?>') changes.push(`<b>Teléfono:</b> ${p.value.trim()}`);
            if(np && np.value) changes.push(`<b>Contraseña:</b> (actualizar)`);
            confirmSummary.innerHTML = changes.length? changes.map(x=>`<div>${x}</div>`).join('') : 'No hay cambios detectados.';
            show(modalConfirm);
        });
        document.getElementById('btn-cancel-confirm')?.addEventListener('click', ()=> hide(modalConfirm));
        document.getElementById('btn-submit-form')?.addEventListener('click', ()=>{ hide(modalConfirm); form.submit(); });

        // Modal Password
        const modalPassword = document.getElementById('modal-password');
        const mpNew = document.getElementById('mp-new');
        const mpConfirm = document.getElementById('mp-confirm');
        const mpMsg = document.getElementById('mp-msg');
        document.getElementById('btn-open-password-modal')?.addEventListener('click', ()=>{ 
            mpNew.value = np?.value || ''; mpConfirm.value=''; mpMsg.textContent=''; show(modalPassword);
        });
        document.getElementById('btn-cancel-password')?.addEventListener('click', ()=> hide(modalPassword));
        document.getElementById('btn-apply-password')?.addEventListener('click', ()=>{
            const v1=mpNew.value, v2=mpConfirm.value; mpMsg.classList.remove('text-red-600','text-green-600');
            if(v1.length && v1.length<8){ mpMsg.textContent='Mínimo 8 caracteres.'; mpMsg.classList.add('text-red-600'); return; }
            if(v1 !== v2){ mpMsg.textContent='Las contraseñas no coinciden.'; mpMsg.classList.add('text-red-600'); return; }
            if(np){ np.value=v1; const s=strengthScore(v1); pwStrength.textContent = v1?`Fortaleza: ${strengthText(s)}`:''; }
            mpMsg.textContent='Aplicada.'; mpMsg.classList.add('text-green-600');
            setTimeout(()=> hide(modalPassword), 600);
        });

    
        // Descargar datos visibles (JSON)
        document.getElementById('btn-download-profile')?.addEventListener('click', ()=>{
            const data = {
                id: <?= json_encode($user['id'] ?? null) ?>,
                username: u?.value || null,
                email: e?.value || null,
                adress: a?.value || null,
                phone: p?.value || null,
            };
            const blob = new Blob([JSON.stringify(data, null, 2)], {type:'application/json'});
            const url = URL.createObjectURL(blob);
            const aEl = document.createElement('a');
            aEl.href = url; aEl.download = 'perfil.json'; aEl.click();
            URL.revokeObjectURL(url);
        });

        // Copiar ID
        document.getElementById('btn-copy-id')?.addEventListener('click', ()=>{
            const content = document.getElementById('user-id-code')?.textContent || '';
            navigator.clipboard.writeText(content);
        });

        // Crear notificación de prueba
        document.getElementById('btn-create-test-notification')?.addEventListener('click', async ()=>{
            try {
                const res = await fetch('<?= base_url('user/notifications/test') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                
                if (res.ok) {
                    // Recargar notificaciones
                    fetchNotifications();
                    
                    // Mostrar mensaje de éxito
                    const btn = document.getElementById('btn-create-test-notification');
                    const originalText = btn.innerHTML;
                    btn.innerHTML = '<i class="fas fa-check mr-2"></i>Creada!';
                    btn.classList.add('bg-green-100', 'text-green-700');
                    
                    setTimeout(() => {
                        btn.innerHTML = originalText;
                        btn.classList.remove('bg-green-100', 'text-green-700');
                    }, 2000);
                }
            } catch (err) {
                console.error('Error creando notificación de prueba:', err);
            }
        });

        // Ayuda y atajos
        const modalHelp = document.getElementById('modal-help');
        document.getElementById('btn-help')?.addEventListener('click', ()=> show(modalHelp));
        document.getElementById('btn-close-help')?.addEventListener('click', ()=> hide(modalHelp));
        document.addEventListener('keydown', (ev)=>{
            if(ev.key === '?' || (ev.shiftKey && ev.key === '/')){ ev.preventDefault(); show(modalHelp); }
            if((ev.ctrlKey || ev.metaKey) && ev.key.toLowerCase()==='s'){ ev.preventDefault(); document.getElementById('btn-open-confirm')?.click(); }
        });

        // Cargar historial de pedidos
        async function fetchOrders(){
            try{
                const res = await fetch('<?= base_url('user/orders') ?>', { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                if(!res.ok){ throw new Error('No se pudo cargar los pedidos'); }
                const data = await res.json();
                renderOrders(data.orders || []);
            }catch(err){
                renderOrders([]);
            }
        }

        function renderOrders(orders){
            const list = document.getElementById('orders-list');
            const empty = document.getElementById('orders-empty');
            if(!list || !empty) return;
            list.innerHTML = '';
            if(!orders.length){
                empty.classList.remove('hidden');
                return;
            }
            empty.classList.add('hidden');
            orders.forEach(o => {
                const container = document.createElement('div');
                container.className = 'py-4';
                const date = o.created_at ? new Date(o.created_at).toLocaleString() : '';
                const status = (o.status||'').toString();
                // Usar total_with_shipping si existe (coincide con la factura), sino usar total
                const total = (o.total_with_shipping !== undefined) 
                    ? (o.total_with_shipping.toFixed ? o.total_with_shipping.toFixed(2) : Number(o.total_with_shipping||0).toFixed(2))
                    : (o.total||0).toFixed ? o.total.toFixed(2) : Number(o.total||0).toFixed(2);
                const header = document.createElement('div');
                header.className = 'flex items-center justify-between';
                header.innerHTML = `<div class="text-sm text-gray-700">#${o.id} · ${date}</div>
                                    <div class="text-sm"><span class="px-2 py-1 rounded-full ${statusBadge(status)}">${status}</span>
                                    <span class="ml-3 font-semibold text-primary-800">$${total}</span></div>`;
                const items = document.createElement('div');
                items.className = 'mt-2 grid grid-cols-1 md:grid-cols-2 gap-2';
                (o.items||[]).forEach(it => {
                    const row = document.createElement('div');
                    row.className = 'flex items-center gap-3';
                    const img = document.createElement('img');
                    img.src = `<?= base_url('uploads/') ?>${it.imagen||''}`;
                    img.alt = it.nombre||'';
                    img.className = 'w-10 h-10 rounded object-cover';
                    img.onerror = function(){ this.src = 'https://via.placeholder.com/40x40/3B82F6/FFFFFF?text=%20'; };
                    const info = document.createElement('div');
                    info.className = 'text-xs text-gray-700';
                    const price = (it.price||it.precio||0);
                    const qty = (it.quantity||1);
                    info.innerHTML = `<div class="font-medium">${escapeHtml(it.nombre||'Producto')}</div>
                                      <div>${qty} × $${Number(price).toFixed(2)}</div>`;
                    row.appendChild(img); row.appendChild(info); items.appendChild(row);
                });
                container.appendChild(header); container.appendChild(items); list.appendChild(container);
            });
        }

        function statusBadge(status){
            switch(status){
                case 'completed': return 'bg-green-100 text-green-700';
                case 'processing': return 'bg-blue-100 text-blue-700';
                case 'pending': return 'bg-yellow-100 text-yellow-700';
                case 'cancelled': return 'bg-red-100 text-red-700';
                default: return 'bg-gray-100 text-gray-700';
            }
        }

        function escapeHtml(str){
            return String(str).replace(/[&<>"']/g, (m)=>({"&":"&amp;","<":"&lt;",">":"&gt;","\"":"&quot;","'":"&#039;"}[m]));
        }

        document.getElementById('btn-refresh-orders')?.addEventListener('click', fetchOrders);
        fetchOrders();

        // Sistema de Notificaciones
        let notificationOffset = 0;
        const notificationLimit = 10;

        async function fetchNotifications(loadMore = false) {
            try {
                console.log('🔔 Cargando notificaciones...', { loadMore, offset: notificationOffset, limit: notificationLimit });
                
                if (!loadMore) notificationOffset = 0;
                
                const url = `<?= base_url('user/notifications') ?>?offset=${notificationOffset}&limit=${notificationLimit}`;
                console.log('📡 URL de notificaciones:', url);
                
                const res = await fetch(url, { 
                    headers: { 'X-Requested-With': 'XMLHttpRequest' } 
                });
                
                console.log('📡 Respuesta status:', res.status);
                
                if (!res.ok) throw new Error('No se pudieron cargar las notificaciones');
                
                const data = await res.json();
                console.log('📦 Datos recibidos:', data);
                
                renderNotifications(data.notifications || [], loadMore);
                
                // Actualizar contador
                updateNotificationCount(data.unread_count || 0);
                
                notificationOffset += notificationLimit;
                
                // Mostrar/ocultar botón "Cargar más"
                const loadMoreBtn = document.getElementById('btn-load-more-notifications');
                if (loadMoreBtn) {
                    loadMoreBtn.classList.toggle('hidden', !data.has_more);
                }
                
            } catch (err) {
                console.error('❌ Error cargando notificaciones:', err);
                renderNotifications([], loadMore);
            }
        }

        function renderNotifications(notifications, append = false) {
            console.log('🎨 Renderizando notificaciones:', { notifications, append });
            
            const list = document.getElementById('notifications-list');
            const empty = document.getElementById('notifications-empty');
            
            console.log('📋 Elementos encontrados:', { list: !!list, empty: !!empty });
            
            if (!list || !empty) return;
            
            if (!append) list.innerHTML = '';
            
            if (!notifications.length && !append) {
                console.log('📭 No hay notificaciones, mostrando mensaje vacío');
                empty.classList.remove('hidden');
                return;
            }
            
            empty.classList.add('hidden');
            
            notifications.forEach(notification => {
                console.log('📝 Procesando notificación:', notification);
                
                const container = document.createElement('div');
                container.setAttribute('data-notification-id', notification.id);
                container.className = `p-4 rounded-lg border-l-4 transition-all duration-300 ${
                    notification.is_read ? 'bg-gray-50 dark:bg-gray-700' : 'bg-blue-50 dark:bg-blue-900/20'
                } ${
                    notification.type === 'success' ? 'border-green-500' :
                    notification.type === 'warning' ? 'border-yellow-500' :
                    notification.type === 'error' ? 'border-red-500' :
                    'border-blue-500'
                }`;
                
                const date = notification.created_at ? new Date(notification.created_at).toLocaleString() : '';
                
                container.innerHTML = `
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <h4 class="font-medium text-gray-900 dark:text-white text-sm">${escapeHtml(notification.title)}</h4>
                                ${!notification.is_read ? '<span class="w-2 h-2 bg-blue-500 rounded-full"></span>' : ''}
                            </div>
                            <p class="text-sm text-gray-600 dark:text-gray-300 mb-2">${escapeHtml(notification.message)}</p>
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-gray-500 dark:text-gray-400">${date}</span>
                                ${notification.action_url ? `
                                    <a href="${notification.action_url}" class="text-xs text-accent-600 hover:text-accent-700">
                                        ${notification.action_text || 'Ver más'}
                                    </a>
                                ` : ''}
                            </div>
                        </div>
                        <button onclick="markNotificationAsRead(${notification.id})" 
                                class="ml-2 text-gray-400 hover:text-green-600 dark:hover:text-green-400 text-sm transition-colors" 
                                title="Marcar como leída y eliminar">
                            <i class="fas fa-check-circle"></i>
                        </button>
                    </div>
                `;
                
                list.appendChild(container);
            });
            
            console.log('✅ Notificaciones renderizadas:', list.children.length);
        }

        function updateNotificationCount(count) {
            console.log('🔢 Actualizando contador de notificaciones:', count);
            
            const countElement = document.getElementById('notification-count');
            const statusElement = document.getElementById('notification-status');
            
            console.log('🎯 Elementos encontrados:', { 
                count: !!countElement, 
                status: !!statusElement 
            });
            
            if (countElement) {
                // Siempre mostrar el badge para que se vea que funciona
                if (count > 0) {
                    console.log('✅ Mostrando badge con count:', count);
                    const displayCount = count > 99 ? '99+' : count.toString();
                    countElement.textContent = displayCount;
                    countElement.classList.remove('hidden');
                    countElement.classList.add('bg-blue-500'); // Azul para no leídas
                    countElement.classList.remove('bg-gray-400');
                } else {
                    console.log('🚫 Mostrando badge vacío (count es 0)');
                    countElement.textContent = '0';
                    countElement.classList.remove('hidden'); // Mostrar siempre para debug
                    countElement.classList.remove('bg-blue-500');
                    countElement.classList.add('bg-gray-400'); // Gris para cero
                }
            } else {
                console.error('❌ No se encontró el elemento notification-count');
            }
            
            // Actualizar indicador de estado
            if (statusElement) {
                if (count > 0) {
                    statusElement.classList.remove('hidden', 'bg-gray-400');
                    statusElement.classList.add('bg-blue-500');
                    statusElement.innerHTML = `<i class="fas fa-bell"></i> ${count}`;
                } else {
                    statusElement.classList.remove('hidden', 'bg-blue-500');
                    statusElement.classList.add('bg-gray-400');
                    statusElement.innerHTML = '<i class="fas fa-bell-slash"></i>';
                }
            }
        }

        window.markNotificationAsRead = async function(notificationId) {
            try {
                // Encontrar el elemento de la notificación
                const notificationElement = document.querySelector(`[data-notification-id="${notificationId}"]`);
                
                if (notificationElement) {
                    // Animación de salida
                    notificationElement.style.opacity = '0';
                    notificationElement.style.transform = 'translateX(100%)';
                    
                    // Esperar a que termine la animación
                    await new Promise(resolve => setTimeout(resolve, 300));
                }
                
                const res = await fetch(`<?= base_url('user/notifications/mark-read') ?>/${notificationId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        <?= csrf_token() ?>: '<?= csrf_hash() ?>'
                    })
                });
                
                if (res.ok) {
                    // Eliminar el elemento del DOM
                    if (notificationElement) {
                        notificationElement.remove();
                    }
                    
                    // Actualizar el contador
                    const data = await res.json();
                    if (data.unread_count !== undefined) {
                        updateNotificationCount(data.unread_count);
                    }
                    
                    // Verificar si quedan notificaciones
                    const list = document.getElementById('notifications-list');
                    const empty = document.getElementById('notifications-empty');
                    if (list && empty && list.children.length === 0) {
                        empty.classList.remove('hidden');
                    }
                    
                    // Mostrar mensaje de éxito
                    showToast('Notificación marcada como leída', 'success');
                } else {
                    // Si falla, restaurar el elemento
                    if (notificationElement) {
                        notificationElement.style.opacity = '1';
                        notificationElement.style.transform = 'translateX(0)';
                    }
                    const errorData = await res.json().catch(() => ({}));
                    console.error('Error del servidor:', {
                        status: res.status,
                        statusText: res.statusText,
                        data: errorData
                    });
                    showToast(errorData.error || `Error ${res.status}: ${res.statusText}`, 'error');
                }
            } catch (err) {
                console.error('Error marcando notificación como leída:', err);
                // Restaurar el elemento si hay error
                const notificationElement = document.querySelector(`[data-notification-id="${notificationId}"]`);
                if (notificationElement) {
                    notificationElement.style.opacity = '1';
                    notificationElement.style.transform = 'translateX(0)';
                }
                showToast('Error: ' + err.message, 'error');
            }
        }
        
        // Función auxiliar para mostrar mensajes toast
        function showToast(message, type = 'info') {
            const bgColor = type === 'success' ? 'bg-green-500' : 
                           type === 'error' ? 'bg-red-500' : 
                           type === 'warning' ? 'bg-yellow-500' : 'bg-blue-500';
            
            const toast = document.createElement('div');
            toast.className = `fixed bottom-4 right-4 ${bgColor} text-white px-6 py-3 rounded-lg shadow-lg z-50 transition-all duration-300`;
            toast.textContent = message;
            document.body.appendChild(toast);
            
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(20px)';
                setTimeout(() => toast.remove(), 300);
            }, 2000);
        }

        async function markAllNotificationsAsRead() {
            try {
                // Confirmar acción
                const confirmed = await Swal.fire({
                    title: '¿Marcar todas como leídas?',
                    text: 'Todas las notificaciones se eliminarán de la vista',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3b82f6',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Sí, marcar todas',
                    cancelButtonText: 'Cancelar'
                });
                
                if (!confirmed.isConfirmed) return;
                
                // Animar todas las notificaciones
                const list = document.getElementById('notifications-list');
                if (list) {
                    const notifications = list.querySelectorAll('[data-notification-id]');
                    notifications.forEach((notif, index) => {
                        setTimeout(() => {
                            notif.style.opacity = '0';
                            notif.style.transform = 'translateX(100%)';
                        }, index * 50);
                    });
                    
                    // Esperar a que terminen las animaciones
                    await new Promise(resolve => setTimeout(resolve, notifications.length * 50 + 300));
                }
                
                const res = await fetch('<?= base_url('user/notifications/mark-all-read') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        <?= csrf_token() ?>: '<?= csrf_hash() ?>'
                    })
                });
                
                if (res.ok) {
                    // Limpiar la lista y mostrar mensaje vacío
                    if (list) list.innerHTML = '';
                    const empty = document.getElementById('notifications-empty');
                    if (empty) empty.classList.remove('hidden');
                    
                    // Actualizar contador
                    updateNotificationCount(0);
                    
                    showToast('Todas las notificaciones marcadas como leídas', 'success');
                } else {
                    // Si falla, recargar para restaurar
                    fetchNotifications();
                    showToast('Error al marcar las notificaciones', 'error');
                }
            } catch (err) {
                console.error('Error marcando todas las notificaciones como leídas:', err);
                showToast('Error al marcar las notificaciones', 'error');
            }
        }

        // Event listeners para notificaciones
        document.getElementById('btn-refresh-notifications')?.addEventListener('click', () => fetchNotifications());
        document.getElementById('btn-mark-all-read')?.addEventListener('click', markAllNotificationsAsRead);
        document.getElementById('btn-load-more-notifications')?.addEventListener('click', () => fetchNotifications(true));

        // Cargar notificaciones al inicio
        fetchNotifications();

        // Sistema de Favoritos
        async function fetchFavorites() {
            try {
                const res = await fetch('<?= base_url('favorites') ?>', { 
                    headers: { 'X-Requested-With': 'XMLHttpRequest' } 
                });
                
                if (!res.ok) throw new Error('No se pudieron cargar los favoritos');
                
                const data = await res.json();
                console.log('Favoritos cargados:', data);
                renderFavorites(data.favorites || []);
                
                // Actualizar contador
                updateFavoritesCount(data.favorites ? data.favorites.length : 0);
                
            } catch (err) {
                console.error('Error cargando favoritos:', err);
                renderFavorites([]);
            }
        }

        function renderFavorites(favorites) {
            const list = document.getElementById('favorites-list');
            const empty = document.getElementById('favorites-empty');
            const viewAllBtn = document.getElementById('btn-view-all-favorites');
            
            if (!list || !empty) return;
            
            list.innerHTML = '';
            
            if (!favorites.length) {
                empty.classList.remove('hidden');
                if (viewAllBtn) viewAllBtn.classList.add('hidden');
                return;
            }
            
            empty.classList.add('hidden');
            if (viewAllBtn) viewAllBtn.classList.remove('hidden');
            
            // Mostrar solo los primeros 5 favoritos
            const displayFavorites = favorites.slice(0, 5);
            
            displayFavorites.forEach(favorite => {
                const container = document.createElement('div');
                container.className = 'flex items-center gap-3 p-3 rounded-lg border border-gray-200 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors';
                
                const img = document.createElement('img');
                img.src = `<?= base_url('uploads/') ?>${favorite.imagen || ''}`;
                img.alt = favorite.nombre || '';
                img.className = 'w-12 h-12 rounded object-cover flex-shrink-0';
                img.onerror = function(){ 
                    this.src = 'https://via.placeholder.com/48x48/3B82F6/FFFFFF?text=%20'; 
                };
                
                const info = document.createElement('div');
                info.className = 'flex-1 min-w-0';
                info.innerHTML = `
                    <h4 class="font-medium text-gray-900 dark:text-white text-sm truncate">${escapeHtml(favorite.nombre || 'Producto')}</h4>
                    <p class="text-xs text-gray-500 dark:text-gray-400">$${Number(favorite.precio || 0).toFixed(2)}</p>
                `;
                
                const actions = document.createElement('div');
                actions.className = 'flex items-center gap-2';
                actions.innerHTML = `
                    <button onclick="removeFavoriteFromProfile(${favorite.product_id})" 
                            class="p-1 text-gray-400 hover:text-red-500 transition-colors" 
                            title="Remover de favoritos">
                        <i class="fas fa-heart text-blue-500"></i>
                    </button>
                    <button onclick="addToCartFromProfile(${favorite.product_id}, '${escapeHtml(favorite.nombre || '')}', ${favorite.precio || 0})" 
                            class="p-1 text-gray-400 hover:text-blue-500 transition-colors" 
                            title="Agregar al carrito">
                        <i class="fas fa-shopping-cart"></i>
                    </button>
                `;
                
                container.appendChild(img);
                container.appendChild(info);
                container.appendChild(actions);
                list.appendChild(container);
            });
        }

        function updateFavoritesCount(count) {
            const countElement = document.getElementById('favorites-count');
            if (countElement) {
                if (count > 0) {
                    countElement.textContent = count;
                    countElement.classList.remove('hidden');
                } else {
                    countElement.classList.add('hidden');
                }
            }
        }

        // Función para remover favorito desde el perfil
        window.removeFavoriteFromProfile = async function(productId) {
            try {
                const res = await fetch('<?= base_url('favorites/remove') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: `product_id=${productId}`
                });
                
                if (res.ok) {
                    // Recargar favoritos
                    fetchFavorites();
                    showToast('Producto removido de favoritos', 'success');
                } else {
                    const errorData = await res.json().catch(() => ({}));
                    showToast(errorData.error || 'Error al remover favorito', 'error');
                }
            } catch (err) {
                console.error('Error removiendo favorito:', err);
                showToast('Error al remover favorito', 'error');
            }
        };

        // Función para agregar al carrito desde el perfil
        window.addToCartFromProfile = async function(productId, productName, productPrice) {
            try {
                const res = await fetch('<?= base_url('carrito/agregar') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: `producto_id=${productId}&cantidad=1`
                });
                
                if (res.ok) {
                    const data = await res.json();
                    if (data.success) {
                        showToast(`${productName} agregado al carrito`, 'success');
                        // Actualizar contador del carrito
                        loadCartCount();
                    } else {
                        showToast(data.error || 'Error al agregar al carrito', 'error');
                    }
                } else {
                    const errorData = await res.json().catch(() => ({}));
                    showToast(errorData.error || 'Error al agregar al carrito', 'error');
                }
            } catch (err) {
                console.error('Error agregando al carrito:', err);
                showToast('Error al agregar al carrito', 'error');
            }
        };

        // Event listeners para favoritos
        document.getElementById('btn-refresh-favorites')?.addEventListener('click', fetchFavorites);

        // Cargar favoritos al inicio
        fetchFavorites();

        // Menú móvil
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        if (mobileMenuButton && mobileMenu) {
            mobileMenuButton.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }

        // Tema oscuro
        const themeToggle = document.getElementById('theme-toggle');
        if (themeToggle) {
            themeToggle.addEventListener('click', () => {
                document.documentElement.classList.toggle('dark');
                localStorage.setItem('theme', document.documentElement.classList.contains('dark') ? 'dark' : 'light');
            });
        }

        // Cargar tema guardado
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>

    <!-- Enhanced Footer -->
    <footer class="bg-primary-900 text-white pt-20 pb-10 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <span class="text-2xl font-bold">Menu<span class="text-accent-400">Hub</span></span>
                    </div>
                    <p class="text-gray-400">
                        Tu plataforma de confianza para ordenar comida de los mejores locales.
                    </p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-6">Informacion</h4>
                    <ul class="space-y-4">
                        <li><a href="#about" class="text-gray-400 hover:text-accent-400 transition duration-300">Sobre Nosotros</a></li>
                        <li>
                            <a href="https://wa.me/573006518829" target="_blank" class="text-gray-400 hover:text-accent-400 transition duration-300">
                                Whatsapp
                            </a>
                        </li>
                        <li><a href="<?= base_url('instructivo') ?>" class="text-gray-400 hover:text-accent-400 transition duration-300">¿Como pedir?</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-6">Servicios</h4>
                    <ul class="space-y-4">
                        <li><a href="#" class="text-gray-400 hover:text-accent-400 transition duration-300">Pedidos Online</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-accent-400 transition duration-300">Vista de productos</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-accent-400 transition duration-300">Testimonios o reseñas</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-6">Juegos</h4>
                    <ul class="space-y-4">
                        <li><a href="<?= base_url('juegos/1') ?>" class="text-gray-400 hover:text-accent-400 transition duration-300">Top 20 <br> Mejores juegos</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-primary-800 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <p class="text-gray-400 text-sm">
                        &copy; 2025 MenuHub. Todos los derechos reservados.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Dark Mode Script -->
    <script src="<?= base_url('js/dark-mode-simple.js') ?>"></script>
</body>
</html>