<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($titulo ?? 'Locales - MenuHub') ?></title>
    <link rel="icon" type="image/png" href="<?= base_url('images/Menu.png') ?>">
    <script src="https://cdn.tailwindcss.com"></script>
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <!-- Google Maps API se carga al final para asegurar que initMap esté definido -->
    
    <!-- Dark Mode CSS -->
    <link rel="stylesheet" href="<?= base_url('css/dark-mode.css') ?>">
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" 
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <!-- Leaflet JS para mapa interactivo gratuito -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" 
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin="">
    </script>
    <style>
        body { font-family: 'Montserrat', sans-serif; }
        .nav-link { position: relative; font-weight: 500; }
        .nav-link::after { content: ''; position: absolute; width: 0; height: 2px; bottom: -4px; left: 0; background-color: #2563eb; transition: width 0.3s ease; }
        .nav-link:hover::after { width: 100%; }
        .nav-link[href='<?= base_url('locales') ?>']::after { width: 100% !important; background-color: #2563eb; }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900">
    <nav class="bg-white dark:bg-gray-800 shadow-md fixed w-full z-50">
        <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="#" class="flex items-center space-x-3">
                        <span class="text-xl font-bold text-primary-800 dark:text-white">
                            Locales - Menu<span class="text-accent-600">Hub</span>
                        </span>
                    </a>
                </div>
                <div class="hidden md:flex items-center space-x-10">
                    <a href="<?= base_url('quemas') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Inicio</a>
                    <a href="<?= base_url('productos') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Productos</a>
                    <a href="<?= base_url('locales') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Locales</a>
                    <a href="<?= base_url('resenas') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Reseñas</a>
                    <a href="<?= base_url('quemas') ?>"
                        class="block w-full text-center px-6 py-3 bg-accent-600 text-white rounded-full 
                             hover:bg-accent-700 transform hover:scale-105 transition duration-300 ease-in-out" id="btn-logout">
                        Volver
                    </a>
                    <a href="<?= base_url('profile/edit') ?>" class="px-6 py-3 rounded-full border-2 border-accent-600 text-accent-600 hover:bg-accent-50 transition-all duration-300 transform hover:scale-105 hover:shadow-xl relative">
                        Perfil
                        <span id="profile-notification-badge" class="absolute -top-1 -right-1 bg-blue-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center hidden">0</span>
                    </a>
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

        <!-- Modal de registro de local -->
        <div id="localRegisterModal" class="fixed inset-0 hidden flex items-center justify-center z-50 px-4 py-10">
            <div class="absolute inset-0 bg-black/60 backdrop-blur-sm transition-opacity duration-300" aria-hidden="true"></div>
            <div class="relative w-full max-w-5xl overflow-hidden rounded-[32px] border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-950 shadow-2xl grid md:grid-cols-2">
                <div class="hidden md:flex flex-col justify-between bg-gradient-to-b from-accent-600 to-accent-500 p-10 text-white space-y-6">
                    <div>
                        <p class="text-sm uppercase tracking-[0.3em] mb-4">Nueva Afiliación</p>
                        <h2 class="text-3xl font-bold mb-3">Haz crecer tu local con MenuHub</h2>
                        <p class="text-white/80 leading-relaxed">
                            Llena el formulario y nuestro equipo validará la información para habilitar tu perfil de tienda. Recibirás actualizaciones por correo electrónico.
                        </p>
                    </div>
                    <div class="space-y-4 text-sm text-white/80">
                        <p><i class="fas fa-check-circle mr-2 text-lg"></i> Soporte 24/7</p>
                        <p><i class="fas fa-shield-alt mr-2 text-lg"></i> Seguridad y privacidad</p>
                        <p><i class="fas fa-sync-alt mr-2 text-lg"></i> Procesos claros</p>
                    </div>
                </div>
                <div class="relative p-8 space-y-6">
                    <button type="button" data-close-modal class="absolute top-6 right-6 text-gray-500 hover:text-gray-900 dark:text-gray-300">
                        <i class="fas fa-times text-xl"></i>
                        <span class="sr-only">Cerrar modal</span>
                    </button>
                    <div>
                        <p class="text-xs uppercase tracking-[0.4em] text-gray-400 mb-2">Registro seguro</p>
                        <h3 class="text-2xl font-semibold text-gray-900 dark:text-white">Registrar mi local</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-300 mt-1">
                            Todos los campos son obligatorios. Las validaciones son estrictas para garantizar calidad y seguridad.
                        </p>
                    </div>

                    <form id="localRegisterForm" class="space-y-4" method="post" action="<?= base_url('/registroTiendaGuardar') ?>" novalidate>
                        <?= csrf_field() ?>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="local-store-name" class="text-sm font-medium text-gray-700 dark:text-gray-200">Nombre del local</label>
                                <input id="local-store-name" name="tienda_nombre" type="text" maxlength="100" class="shadow-sm mt-1 w-full rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-3 focus:border-accent-500 focus:outline-none" placeholder="Ej: Restaurante El Buen Sabor" required>
                                <p id="local-store-name-error" class="mt-1 text-xs text-red-500 hidden"></p>
                            </div>
                            <div>
                                <label for="local-owner-name" class="text-sm font-medium text-gray-700 dark:text-gray-200">Nombre del propietario</label>
                                <input id="local-owner-name" name="propietario_nombre" type="text" maxlength="50" class="shadow-sm mt-1 w-full rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-3 focus:border-accent-500 focus:outline-none" placeholder="Ej: Juan Pérez" required>
                                <p id="local-owner-name-error" class="mt-1 text-xs text-red-500 hidden"></p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="local-email" class="text-sm font-medium text-gray-700 dark:text-gray-200">Correo electrónico</label>
                                <input id="local-email" name="email" type="email" maxlength="100" class="shadow-sm mt-1 w-full rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-3 focus:border-accent-500 focus:outline-none" placeholder="you@local.com" required>
                                <p id="local-email-error" class="mt-1 text-xs text-red-500 hidden"></p>
                            </div>
                            <div>
                                <label for="local-phone" class="text-sm font-medium text-gray-700 dark:text-gray-200">Teléfono</label>
                                <input id="local-phone" name="telefono" type="text" maxlength="15" class="shadow-sm mt-1 w-full rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-3 focus:border-accent-500 focus:outline-none" placeholder="Ej: 3001234567" required>
                                <p id="local-phone-error" class="mt-1 text-xs text-red-500 hidden"></p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="local-password" class="text-sm font-medium text-gray-700 dark:text-gray-200">Contraseña</label>
                                <input id="local-password" name="password" type="password" maxlength="50" class="shadow-sm mt-1 w-full rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-3 focus:border-accent-500 focus:outline-none" placeholder="Min. 8 caracteres" required>
                                <p id="local-password-error" class="mt-1 text-xs text-red-500 hidden"></p>
                                <div id="local-strength-meter" class="mt-2 h-2 w-full overflow-hidden rounded-full bg-gray-200 dark:bg-gray-800 hidden">
                                    <div id="local-strength-bar" class="h-full rounded-full transition-all duration-300"></div>
                                </div>
                            </div>
                            <div>
                                <label for="local-confirm-password" class="text-sm font-medium text-gray-700 dark:text-gray-200">Confirmar contraseña</label>
                                <input id="local-confirm-password" name="cpass" type="password" maxlength="50" class="shadow-sm mt-1 w-full rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-3 focus:border-accent-500 focus:outline-none" placeholder="Repite tu contraseña" required>
                                <p id="local-confirm-password-error" class="mt-1 text-xs text-red-500 hidden"></p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="local-address" class="text-sm font-medium text-gray-700 dark:text-gray-200">Dirección</label>
                                <input id="local-address" name="direccion" type="text" maxlength="200" class="shadow-sm mt-1 w-full rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-3 focus:border-accent-500 focus:outline-none" placeholder="Ej: Calle 44 #89-32" required>
                                <p id="local-address-error" class="mt-1 text-xs text-red-500 hidden"></p>
                            </div>
                            <div>
                                <label for="local-category" class="text-sm font-medium text-gray-700 dark:text-gray-200">Categoría</label>
                                <input id="local-category" name="categoria" type="text" maxlength="50" class="shadow-sm mt-1 w-full rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-3 focus:border-accent-500 focus:outline-none" placeholder="Ej: Restaurante, Cafetería" required>
                                <p id="local-category-error" class="mt-1 text-xs text-red-500 hidden"></p>
                            </div>
                        </div>

                        <div>
                            <label for="local-schedule" class="text-sm font-medium text-gray-700 dark:text-gray-200">Horario de atención</label>
                            <input id="local-schedule" name="horario" type="text" maxlength="50" class="shadow-sm mt-1 w-full rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-3 focus:border-accent-500 focus:outline-none" placeholder="Ej: Lun-Dom: 8:00 AM - 10:00 PM" required>
                            <p id="local-schedule-error" class="mt-1 text-xs text-red-500 hidden"></p>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="w-full rounded-2xl bg-accent-600 px-4 py-3 text-white font-semibold transition hover:bg-accent-700 focus:outline-none focus:ring-2 focus:ring-accent-400">
                                Enviar solicitud
                            </button>
                        </div>

                        <p id="localRegisterStatus" role="status" aria-live="polite" class="hidden rounded-xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                            Tu local está en proceso de aceptación por medio de administradores, te avisaremos por medio de un correo electrónico. Si el acceso fue aceptado, recuerda tus credenciales para el ingreso a tu nuevo perfil de tienda.
                        </p>
                    </form>
                </div>
            </div>
        </div>
        <div id="mobile-menu" class="hidden md:hidden bg-white dark:bg-gray-800 border-t border-gray-200">
            <div class="px-4 py-2 space-y-3">
                <a href="<?= base_url('quemas') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Inicio</a>
                <a href="<?= base_url('productos') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Productos</a>
                <a href="<?= base_url('locales') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Locales</a>
                <a href="<?= base_url('resenas') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Reseñas</a>
            
            </div>
        </div>
    </nav>

    <div class="pt-32 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-20">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-primary-800 dark:text-white" data-aos="fade-up">Ubicación de Nuestras Tiendas</h2>
            <p class="text-primary-600 dark:text-gray-300 mt-2" data-aos="fade-up" data-aos-delay="100">Explora en el mapa nuestros locales asociados con ubicaciones reales.</p>
            <div id="geocoding-status" class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded-lg hidden dark:bg-blue-100">
                <div class="flex items-center justify-center">
                    <i class="fas fa-map-marker-alt text-blue-600 mr-2"></i>
                    <span class="text-blue-800 text-sm">
                        <span id="verified-count">0</span> ubicaciones verificadas, 
                        <span id="approximate-count">0</span> ubicaciones aproximadas
                    </span>
                </div>
            </div>
        </div>

        <!-- Controles de vista y búsqueda -->
        <div class="mb-6 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div class="flex items-center space-x-4">
                <button id="view-map" class="px-4 py-2 bg-accent-600 text-gray-900 rounded-lg hover:bg-accent-700 dark:hover:bg-accent-600 text-white transition duration-300 dark:bg-accent-600 dark:text-white">
                    <i class="fas fa-map-marked-alt mr-2 text-gray-900 dark:text-white dark:text-white dark:hover:text-white"></i>Vista Mapa
                </button>
                <button id="view-list" class="px-4 py-2 bg-gray-200 text-gray-900 rounded-lg hover:bg-accent-700 dark:hover:bg-accent-600 text-white transition duration-300 dark:bg-gray-700 dark:text-gray-300">
                    <i class="fas fa-list mr-2 dark:text-white dark:hover:text-white"></i>Vista Lista
                </button>
            </div>
            <div class="flex items-center space-x-4">
                <div class="relative">
                    <input type="text" id="search-locales" placeholder="Buscar locales..." 
                           class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent-500 focus:border-transparent">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>
            </div>
        </div>

        <!-- Vista de Mapa -->
        <div id="map-container" class="mb-8">
            <div id="map" class="rounded-xl shadow-lg" style="width: 100%; height: 500px;">
                <!-- Mensaje de carga inicial -->
                <div class="w-full h-full bg-gray-100 rounded-xl flex items-center justify-center">
                    <div class="text-center p-8">
                        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-500 mx-auto mb-4"></div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Cargando mapa...</h3>
                        <p class="text-gray-600">Por favor, espera un momento</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vista de Lista -->
        <div id="list-container" class="hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="locales-list">
                <!-- Los locales se cargarán dinámicamente aquí -->
            </div>
        </div>

        <!-- Información adicional -->
        <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg" data-aos="fade-up">
                <div class="flex items-center mb-4">
                    <i class="fas fa-clock text-accent-600 text-2xl mr-3"></i>
                    <h3 class="text-xl font-semibold text-primary-800 dark:text-white">Horarios</h3>
                </div>
                <p class="text-gray-600 dark:text-gray-300">Lunes a Domingo: 8:00 AM - 10:00 PM</p>
            </div>
            <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg" data-aos="fade-up" data-aos-delay="100">
                <div class="flex items-center mb-4">
                    <i class="fas fa-phone text-accent-600 text-2xl mr-3"></i>
                    <h3 class="text-xl font-semibold text-primary-800 dark:text-white">Contacto</h3>
                </div>
                <p class="text-gray-600 dark:text-gray-300">+57 300 651 8829</p>
            </div>
            <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg" data-aos="fade-up" data-aos-delay="200">
                <div class="flex items-center mb-4">
                    <i class="fas fa-shipping-fast text-accent-600 text-2xl mr-3"></i>
                    <h3 class="text-xl font-semibold text-primary-800 dark:text-white">Delivery</h3>
                </div>
                <p class="text-gray-600 dark:text-gray-300">Servicio a domicilio disponible</p>
            </div>
        </div>

        <!-- Sección de Información de Locales -->
        <div class="mt-16">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-primary-800 dark:text-white mb-4" data-aos="fade-up">
                    <i class="fas fa-store text-accent-600 mr-3"></i>Información de Nuestros Locales
                </h2>
                <p class="text-lg text-primary-600 dark:text-gray-300 max-w-3xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                    Descubre todos los detalles sobre nuestros locales asociados, sus servicios y cómo pueden ayudarte
                </p>
            </div>

            <!-- Estadísticas de Locales -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-6 rounded-xl text-white text-center shadow-lg" data-aos="fade-up">
                    <i class="fas fa-store text-3xl mb-3"></i>
                    <h3 class="text-2xl font-bold" id="total-locales">0</h3>
                    <p class="text-blue-100">Locales Activos</p>
                </div>
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-6 rounded-xl text-white text-center shadow-lg" data-aos="fade-up" data-aos-delay="100">
                    <i class="fas fa-star text-3xl mb-3"></i>
                    <h3 class="text-2xl font-bold" id="avg-rating">0.0</h3> <p class="text-blue-100">Calificación Promedio </p>   
                </div>
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-6 rounded-xl text-white text-center shadow-lg" data-aos="fade-up" data-aos-delay="200">
                    <i class="fas fa-map-marker-alt text-3xl mb-3"></i>
                    <h3 class="text-2xl font-bold" id="total-zones">0</h3>
                    <p class="text-blue-100">Zonas de Cobertura</p>
                </div>
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-6 rounded-xl text-white text-center shadow-lg" data-aos="fade-up" data-aos-delay="300">
                    <i class="fas fa-clock text-3xl mb-3"></i>
                    <h3 class="text-2xl font-bold">24/7</h3>
                    <p class="text-blue-100">Soporte Disponible</p>
                </div>
            </div>

            <!-- Lista Detallada de Locales -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8" data-aos="fade-up">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-2xl font-bold text-primary-800 dark:text-white">
                        <i class="fas fa-list text-accent-600 mr-3"></i>Directorio de Locales
                    </h3>
                    <div class="flex items-center space-x-4">
                        <button id="sort-by-name" class="px-4 py-2 bg-accent-600 text-gray-900 rounded-lg hover:bg-accent-800 text-white transition duration-300 dark:text-gray-300 dark:hover:text-white">
                            <i class="fas fa-sort-alpha-down mr-2 text-gray-900 dark:text-white dark:hover:text-white"></i>Por Nombre
                        </button>
                        <button id="sort-by-rating" class="px-4 py-2 bg-gray-400 text-gray-900 rounded-lg hover:bg-accent-800 text-white transition duration-300 dark:text-gray-300 dark:hover:text-white">
                            <i class="fas fa-star mr-2 text-gray-900 dark:text-white dark:hover:text-white"></i>Por Calificación
                        </button>
                    </div>
                </div>

                <!-- Tabla de Locales -->
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-200 dark:border-gray-700">
                                <th class="text-left py-4 px-2 font-semibold text-primary-800 dark:text-white">Local</th>
                                <th class="text-left py-4 px-2 font-semibold text-primary-800 dark:text-white">Dirección</th>
                                <th class="text-left py-4 px-2 font-semibold text-primary-800 dark:text-white">Categoría</th>
                                <th class="text-left py-4 px-2 font-semibold text-primary-800 dark:text-white">Calificación</th>
                                <th class="text-left py-4 px-2 font-semibold text-primary-800 dark:text-white">Estado</th>
                                <th class="text-left py-4 px-2 font-semibold text-primary-800 dark:text-white">Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="locales-table-body">
                            <!-- Los locales se cargarán dinámicamente aquí -->
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                <div class="flex items-center justify-between mt-6">
                    <div class="text-sm text-gray-500 dark:text-gray-400">
                        Mostrando <span id="showing-start">1</span> - <span id="showing-end">10</span> de <span id="total-count">0</span> locales
                    </div>
                    <div class="flex items-center space-x-2">
                        <button id="prev-page" class="px-3 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition duration-300 disabled:opacity-50" disabled>
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <span id="current-page" class="px-3 py-2 bg-accent-600 text-white rounded-lg">1</span>
                        <button id="next-page" class="px-3 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition duration-300 disabled:opacity-50" disabled>
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Funcionalidades Adicionales -->
            <div class="mt-12 grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Solicitar Nuevo Local -->
                <div class="bg-white dark:bg-gray-800 p-8 rounded-xl shadow-lg" data-aos="fade-up">
                    <div class="flex items-center mb-6">
                        <i class="fas fa-plus-circle text-accent-600 text-3xl mr-4"></i>
                        <h3 class="text-xl font-semibold text-primary-800 dark:text-white">¿Tienes un Local?</h3>
                    </div>
                    <p class="text-gray-600 dark:text-gray-300 mb-6">
                        Únete a nuestra red de locales y llega a más clientes. Ofrecemos herramientas de gestión completas y soporte 24/7.
                    </p>
                    <div class="space-y-4">
                        <div class="flex items-center">
                            <i class="fas fa-check text-blue-500 mr-3"></i>
                            <span class="text-gray-600 dark:text-gray-300">Gestión de pedidos en tiempo real</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check text-blue-500 mr-3"></i>
                            <span class="text-gray-600 dark:text-gray-300">Panel de administración completo</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check text-blue-500 mr-3"></i>
                            <span class="text-gray-600 dark:text-gray-300">Soporte técnico especializado</span>
                        </div>
                    </div>
                    <button onclick="openRegisterModal()" class="mt-6 w-full px-6 py-3 bg-accent-600 text-white rounded-lg hover:bg-accent-700 transition duration-300">
                        <i class="fas fa-store mr-2"></i>Registrar Mi Local
                    </button>
                </div>

                <!-- Contacto y Soporte -->
                <div class="bg-white dark:bg-gray-800 p-8 rounded-xl shadow-lg" data-aos="fade-up" data-aos-delay="100">
                    <div class="flex items-center mb-6">
                        <i class="fas fa-headset text-accent-600 text-3xl mr-4"></i>
                        <h3 class="text-xl font-semibold text-primary-800 dark:text-white">Soporte al Cliente</h3>
                    </div>
                    <p class="text-gray-600 dark:text-gray-300 mb-6">
                        ¿Necesitas ayuda? Nuestro equipo está disponible para asistirte con cualquier consulta sobre nuestros locales.
                    </p>
                    <div class="space-y-4">
                        <a href="https://wa.me/573006518829" target="_blank" class="flex items-center p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg hover:bg-blue-100 dark:hover:bg-blue-900/30 transition duration-300">
                            <i class="fab fa-whatsapp text-blue-600 text-2xl mr-4"></i>
                            <div>
                                <h4 class="font-semibold text-gray-800 dark:text-white">WhatsApp</h4>
                                <p class="text-sm text-gray-600 dark:text-gray-300">Respuesta inmediata</p>
                            </div>
                        </a>
                        <a href="tel:+573006518829" class="flex items-center p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg hover:bg-blue-100 dark:hover:bg-blue-900/30 transition duration-300">
                            <i class="fas fa-phone text-blue-600 text-2xl mr-4"></i>
                            <div>
                                <h4 class="font-semibold text-gray-800 dark:text-white">Llamada Directa</h4>
                                <p class="text-sm text-gray-600 dark:text-gray-300">+57 300 651 8829</p>
                            </div>
                        </a>
                        <a href="menuhoficial@gmail.com" class="flex items-center p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg hover:bg-blue-100 dark:hover:bg-blue-900/30 transition duration-300">
                            <i class="fas fa-envelope text-blue-600 text-2xl mr-4"></i>
                            <div>
                                <h4 class="font-semibold text-gray-800 dark:text-white">Email</h4>
                                <p class="text-sm text-gray-600 dark:text-gray-300">menuhoficial@gmail.com</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if (session('logged_in') || session('isLoggedIn')): ?>
    <?= view('partials/cart_counter_script') ?>
    <?php endif; ?>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof AOS !== 'undefined') { AOS.init({ duration: 1000, once: true }); }
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        if (mobileMenuButton && mobileMenu) {
            mobileMenuButton.addEventListener('click', function() { mobileMenu.classList.toggle('hidden'); });
        }

        // Funcionalidad de vista
        const viewMapBtn = document.getElementById('view-map');
        const viewListBtn = document.getElementById('view-list');
        const mapContainer = document.getElementById('map-container');
        const listContainer = document.getElementById('list-container');

        viewMapBtn.addEventListener('click', function() {
            mapContainer.classList.remove('hidden');
            listContainer.classList.add('hidden');
            viewMapBtn.classList.remove('bg-gray-200', 'text-gray-700');
            viewMapBtn.classList.add('bg-accent-600', 'text-white');
            viewListBtn.classList.remove('bg-accent-600', 'text-white');
            viewListBtn.classList.add('bg-gray-200', 'text-gray-700');
        });

        viewListBtn.addEventListener('click', function() {
            mapContainer.classList.add('hidden');
            listContainer.classList.remove('hidden');
            viewListBtn.classList.remove('bg-gray-200', 'text-gray-700');
            viewListBtn.classList.add('bg-accent-600', 'text-white');
            viewMapBtn.classList.remove('bg-accent-600', 'text-white');
            viewMapBtn.classList.add('bg-gray-200', 'text-gray-700');
            loadLocalesList();
        });

        // Funcionalidad de búsqueda
        const searchInput = document.getElementById('search-locales');
        const filterZone = document.getElementById('filter-zone');
        
        searchInput.addEventListener('input', filterLocales);
        filterZone.addEventListener('change', filterLocales);
    });

    let map;
    let localesData = [];
    let markers = [];

    // Coordenadas manuales para las principales zonas de Medellín
    const coordenadasManuales = {
        'centro': { lat: 6.2442, lng: -75.5812, nombre: 'Centro de Medellín' },
        'laureles': { lat: 6.2500, lng: -75.5700, nombre: 'Laureles' },
        'poblado': { lat: 6.2170, lng: -75.5670, nombre: 'El Poblado' },
        'envigado': { lat: 6.1670, lng: -75.6000, nombre: 'Envigado' },
        'bello': { lat: 6.3300, lng: -75.5600, nombre: 'Bello' },
        'default': { lat: 6.2442, lng: -75.5812, nombre: 'Medellín' }
    };

    // Función para obtener coordenadas según la dirección
    function getCoordenadasPorDireccion(direccion) {
        if (!direccion) return coordenadasManuales.default;
        
        const dir = direccion.toLowerCase();
        if (dir.includes('centro')) return coordenadasManuales.centro;
        if (dir.includes('laureles')) return coordenadasManuales.laureles;
        if (dir.includes('poblado')) return coordenadasManuales.poblado;
        if (dir.includes('envigado')) return coordenadasManuales.envigado;
        if (dir.includes('bello')) return coordenadasManuales.bello;
        
        // Si no coincide con ninguna zona, agregar pequeña variación para que no se superpongan
        const base = coordenadasManuales.default;
        return {
            lat: base.lat + (Math.random() - 0.5) * 0.05,
            lng: base.lng + (Math.random() - 0.5) * 0.05,
            nombre: base.nombre
        };
    }

    // Inicializar mapa con Leaflet (alternativa gratuita a Google Maps)
    function initMap() {
        console.log('Iniciando mapa...');
        
        // Esperar a que Leaflet esté disponible
        if (typeof L === 'undefined') {
            console.log('Leaflet no está disponible aún, esperando...');
            setTimeout(initMap, 500);
            return;
        }
        
        try {
            // Intentar usar Google Maps si hay API key
            if (typeof google !== 'undefined' && google.maps) {
                console.log('Usando Google Maps');
                initGoogleMaps();
            } else {
                // Usar Leaflet como alternativa
                console.log('Usando Leaflet Maps');
                initSimpleMap();
            }
        } catch (error) {
            console.log('Error al inicializar mapa, usando Leaflet como alternativa:', error);
            initSimpleMap();
        }
    }

    function initGoogleMaps() {
        const center = coordenadasManuales.default;
        map = new google.maps.Map(document.getElementById('map'), { 
            zoom: 12, 
            center: { lat: center.lat, lng: center.lng },
            mapTypeId: 'roadmap',
            styles: [
                {
                    featureType: 'poi',
                    elementType: 'labels',
                    stylers: [{ visibility: 'off' }]
                }
            ]
        });
        
        console.log('Google Maps inicializado correctamente');
        loadLocalesData();
    }

    function initSimpleMap() {
        console.log('Iniciando mapa Leaflet...');
        
        // Verificar que el contenedor del mapa exista
        const mapDiv = document.getElementById('map');
        if (!mapDiv) {
            console.error('No se encontró el contenedor del mapa #map');
            return;
        }
        
        // Limpiar el contenedor
        mapDiv.innerHTML = `
            <div id="leaflet-map" style="width: 100%; height: 500px; border-radius: 0.75rem;"></div>
        `;
        
        // Esperar un momento y luego inicializar Leaflet
        setTimeout(() => {
            try {
                // Verificar que Leaflet esté disponible
                if (typeof L === 'undefined') {
                    console.error('Leaflet no está disponible');
                    return;
                }
                
                // Inicializar Leaflet map
                const leafletMap = L.map('leaflet-map').setView([6.2442, -75.5812], 12);
                
                // Agregar capa de tiles de OpenStreetMap
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors',
                    maxZoom: 18
                }).addTo(leafletMap);
                
                // Guardar referencia al mapa
                map = leafletMap;
                
                console.log('Mapa Leaflet inicializado correctamente');
                
                // Cargar los datos de los locales
                loadLocalesData();
                
            } catch (error) {
                console.error('Error al inicializar Leaflet:', error);
                // Mostrar mensaje de error
                mapDiv.innerHTML = `
                    <div class="w-full h-full bg-gray-100 rounded-xl flex items-center justify-center">
                        <div class="text-center p-8">
                            <i class="fas fa-exclamation-triangle text-6xl text-red-400 mb-4"></i>
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Error al cargar el mapa</h3>
                            <p class="text-gray-600">Por favor, recarga la página</p>
                        </div>
                    </div>
                `;
            }
        }, 100);
    }

    function loadLocalesData() {
        const url = '<?= base_url('api/locales') ?>' + (<?= json_encode(strpos(base_url('api/locales'), '?') !== false) ?> ? '&' : '?') + '_=' + Date.now();
        fetch(url)
            .then(r => r.json())
            .then(tiendas => {
                localesData = tiendas;
                
                // Detectar qué tipo de mapa estamos usando
                if (map && typeof L !== 'undefined' && L.map) {
                    // Estamos usando Leaflet
                    displayLocalesOnSimpleMap(tiendas);
                } else if (map && typeof google !== 'undefined' && google.maps) {
                    // Estamos usando Google Maps
                    displayLocalesOnGoogleMaps(tiendas);
                } else {
                    // Inicializar mapa simple
                    initSimpleMap();
                    return;
                }
                
                if (document.getElementById('list-container').classList.contains('hidden') === false) {
                    loadLocalesList();
                }
                
                initializeAdditionalFeatures();
            })
            .catch(error => {
                console.error('Error cargando locales:', error);
                showNotification('Error al cargar los locales', 'error');
            });
    }

    function displayLocalesOnGoogleMaps(tiendas) {
        console.log('Mostrando', tiendas.length, 'tiendas en Google Maps');
        
        // Limpiar marcadores existentes
        markers.forEach(marker => marker.setMap(null));
        markers = [];

        let verifiedCount = 0;
        let approximateCount = 0;

        tiendas.forEach((tienda, index) => {
            const coords = getCoordenadasPorDireccion(tienda.direccion);
            
            // Contar como aproximado ya que usamos coordenadas manuales
            approximateCount++;
            
            const marker = new google.maps.Marker({
                position: { lat: coords.lat, lng: coords.lng },
                map,
                title: tienda.nombre,
                icon: {
                    url: 'data:image/svg+xml;charset=UTF-8,' + encodeURIComponent(`
                        <svg width="40" height="40" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="20" cy="20" r="18" fill="#3b82f6" stroke="#ffffff" stroke-width="3"/>
                            <text x="20" y="26" text-anchor="middle" fill="white" font-size="16" font-weight="bold">🏪</text>
                        </svg>
                    `),
                    scaledSize: new google.maps.Size(40, 40)
                }
            });

            const infoWindow = new google.maps.InfoWindow({
                content: `
                    <div class="p-4 max-w-sm">
                        <h3 class="font-bold text-lg text-gray-800">${tienda.nombre}</h3>
                        <p class="text-gray-600 mt-1">${tienda.direccion || coords.nombre}</p>
                        <p class="text-xs text-blue-600 mt-1"><i class="fas fa-map-marker-alt mr-1"></i>${coords.nombre}</p>
                        <div class="mt-3 space-y-2">
                            <div class="flex items-center">
                                <i class="fas fa-star text-blue-400 mr-1"></i>
                                <span class="text-sm text-gray-500">${tienda.rating || 'N/A'}</span>
                            </div>
                            <p class="text-sm text-gray-500"><i class="fas fa-clock mr-2"></i>${tienda.horarios || 'Lun-Dom: 8:00 AM - 10:00 PM'}</p>
                            <p class="text-sm text-gray-500"><i class="fas fa-phone mr-2"></i>${tienda.telefono || '+57 300 651 8829'}</p>
                            <div class="flex flex-wrap gap-1 mt-2">
                                ${(tienda.servicios || []).slice(0, 3).map(servicio => 
                                    `<span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded">${servicio}</span>`
                                ).join('')}
                            </div>
                            <button onclick="callLocal('${tienda.telefono || '+573006518829'}')" 
                                    class="mt-3 w-full px-3 py-2 bg-blue-500 text-white rounded text-sm hover:bg-blue-600 transition duration-300">
                                <i class="fas fa-phone mr-1"></i>Llamar ahora
                            </button>
                        </div>
                    </div>
                `
            });

            marker.addListener('click', () => {
                infoWindow.open(map, marker);
            });

            markers.push(marker);
        });

        // Ajustar el zoom para mostrar todas las tiendas
        if (markers.length > 0) {
            const bounds = new google.maps.LatLngBounds();
            markers.forEach(marker => {
                bounds.extend(marker.getPosition());
            });
            map.fitBounds(bounds);
            
            google.maps.event.addListenerOnce(map, 'bounds_changed', function() {
                if (map.getZoom() > 15) {
                    map.setZoom(15);
                }
            });
        }

        updateGeocodingStats(verifiedCount, approximateCount);
        console.log('Marcadores agregados al mapa:', markers.length);
    }

    function displayLocalesOnSimpleMap(tiendas) {
        console.log('Mostrando', tiendas.length, 'tiendas en mapa Leaflet');
        
        // Limpiar marcadores existentes
        if (window.leafletMarkers) {
            window.leafletMarkers.forEach(marker => map.removeLayer(marker));
        }
        window.leafletMarkers = [];

        // Agregar marcadores para cada tienda
        tiendas.forEach(tienda => {
            const coords = getCoordenadasPorDireccion(tienda.direccion);
            
            // Crear ícono personalizado azul
            const customIcon = L.divIcon({
                html: `
                    <div style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); 
                                width: 40px; height: 40px; border-radius: 50%; 
                                border: 3px solid white; display: flex; align-items: center; 
                                justify-content: center; box-shadow: 0 2px 8px rgba(0,0,0,0.3);">
                        <span style="font-size: 16px;">🏪</span>
                    </div>
                `,
                className: 'custom-marker',
                iconSize: [40, 40],
                iconAnchor: [20, 20],
                popupAnchor: [0, -20]
            });

            const marker = L.marker([coords.lat, coords.lng], { icon: customIcon })
                .addTo(map)
                .bindPopup(`
                    <div class="p-3 max-w-xs">
                        <h3 class="font-bold text-lg text-gray-800">${tienda.nombre}</h3>
                        <p class="text-gray-600 text-sm mt-1">${tienda.direccion || coords.nombre}</p>
                        <p class="text-xs text-blue-600 mt-1"><i class="fas fa-map-marker-alt mr-1"></i>${coords.nombre}</p>
                        <div class="mt-3 space-y-1">
                            <div class="flex items-center text-sm">
                                <i class="fas fa-star text-blue-400 mr-1"></i>
                                <span class="text-gray-600">${tienda.rating || 'N/A'}</span>
                            </div>
                            <p class="text-sm text-gray-600"><i class="fas fa-clock mr-2"></i>${tienda.horarios || 'Lun-Dom: 8:00 AM - 10:00 PM'}</p>
                            <p class="text-sm text-gray-600"><i class="fas fa-phone mr-2"></i>${tienda.telefono || '+57 300 651 8829'}</p>
                            <div class="flex flex-wrap gap-1 mt-2">
                                ${(tienda.servicios || []).slice(0, 3).map(servicio => 
                                    `<span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded">${servicio}</span>`
                                ).join('')}
                            </div>
                            <button onclick="callLocal('${tienda.telefono || '+573006518829'}')" 
                                    class="mt-3 w-full px-3 py-2 bg-blue-500 text-white rounded text-sm hover:bg-blue-600 transition duration-300">
                                <i class="fas fa-phone mr-1"></i>Llamar ahora
                            </button>
                        </div>
                    </div>
                `);
            
            window.leafletMarkers.push(marker);
        });

        // Ajustar el mapa para mostrar todos los marcadores
        if (window.leafletMarkers.length > 0) {
            const group = new L.featureGroup(window.leafletMarkers);
            map.fitBounds(group.getBounds().pad(0.1));
        }
        
        updateGeocodingStats(0, tiendas.length);
        console.log('Marcadores agregados al mapa Leaflet:', window.leafletMarkers.length);
    }

    function updateGeocodingStats(verified, approximate) {
        const statusDiv = document.getElementById('geocoding-status');
        const verifiedSpan = document.getElementById('verified-count');
        const approximateSpan = document.getElementById('approximate-count');
        
        if (verified > 0 || approximate > 0) {
            verifiedSpan.textContent = verified;
            approximateSpan.textContent = approximate;
            statusDiv.classList.remove('hidden');
        }
    }

    // Inicializar el mapa cuando se carga la página
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM cargado, inicializando mapa...');
        // Esperar a que se carguen todos los scripts
        setTimeout(() => {
            initMap();
        }, 1000);
    });

    // Fallback adicional si el mapa no carga después de 3 segundos
    setTimeout(() => {
        if (!map) {
            console.log('Intento de fallback para inicializar mapa...');
            initMap();
        }
    }, 3000);

    function loadLocalesList() {
        const localesList = document.getElementById('locales-list');
        localesList.innerHTML = '';

        localesData.forEach(tienda => {
            const localCard = document.createElement('div');
            localCard.className = 'bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 hover:shadow-xl transition duration-300';
            localCard.innerHTML = `
                <div class="flex items-start mb-4">
                    <div class="flex-1">
                        <h3 class="text-xl font-semibold text-primary-800 dark:text-white">${tienda.nombre}</h3>
                        <p class="text-gray-600 dark:text-gray-300">${tienda.direccion || ''}</p>
                        <div class="flex items-center mt-2">
                            <div class="flex items-center">
                                <i class="fas fa-star text-blue-400 mr-1"></i>
                                <span class="text-sm text-gray-500">${tienda.rating || 'N/A'}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="space-y-2 mb-4">
                    <p class="text-sm text-gray-500"><i class="fas fa-clock mr-2"></i>${tienda.horarios || 'Lun-Dom: 8:00 AM - 10:00 PM'}</p>
                    <p class="text-sm text-gray-500"><i class="fas fa-phone mr-2"></i>${tienda.telefono || '+57 300 651 8829'}</p>
                    <div class="flex flex-wrap gap-1">
                        ${(tienda.servicios || []).map(servicio => 
                            `<span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded">${servicio}</span>`
                        ).join('')}
                    </div>
                    ${tienda.descripcion ? `<p class="text-sm text-gray-500 mt-2">${tienda.descripcion}</p>` : ''}
                </div>
                <div class="flex space-x-2">
                    <button onclick="getDirections(${tienda.lat}, ${tienda.lng})" 
                            class="flex-1 px-4 py-2 bg-accent-600 text-white rounded-lg hover:bg-accent-700 transition duration-300">
                        <i class="fas fa-directions mr-2"></i>Direcciones
                    </button>
                    <button onclick="callLocal('${tienda.telefono || '+573006518829'}')" 
                            class="px-4 py-2 border border-accent-600 text-accent-600 rounded-lg hover:bg-accent-50 transition duration-300">
                        <i class="fas fa-phone"></i>
                    </button>
                </div>
            `;
            localesList.appendChild(localCard);
        });
    }

    function filterLocales() {
        const searchTerm = document.getElementById('search-locales').value.toLowerCase();
        const selectedZone = document.getElementById('filter-zone').value.toLowerCase();
        
        const filteredLocales = localesData.filter(tienda => {
            const matchesSearch = tienda.nombre.toLowerCase().includes(searchTerm) || 
                                (tienda.direccion && tienda.direccion.toLowerCase().includes(searchTerm));
            const matchesZone = !selectedZone || tienda.direccion.toLowerCase().includes(selectedZone);
            return matchesSearch && matchesZone;
        });

        if (document.getElementById('map-container').classList.contains('hidden') === false) {
            if (map && typeof L !== 'undefined' && L.map) {
                // Estamos usando Leaflet
                displayLocalesOnSimpleMap(filteredLocales);
            } else if (map && typeof google !== 'undefined' && google.maps) {
                // Estamos usando Google Maps
                displayLocalesOnGoogleMaps(filteredLocales);
            }
        } else {
            displayFilteredLocalesList(filteredLocales);
        }
    }

    function displayFilteredLocalesList(filteredLocales) {
        const localesList = document.getElementById('locales-list');
        localesList.innerHTML = '';

        if (filteredLocales.length === 0) {
            localesList.innerHTML = `
                <div class="col-span-full text-center py-12">
                    <i class="fas fa-search text-4xl text-gray-400 mb-4"></i>
                    <p class="text-gray-500">No se encontraron locales que coincidan con tu búsqueda.</p>
                </div>
            `;
            return;
        }

        filteredLocales.forEach(tienda => {
            const localCard = document.createElement('div');
            localCard.className = 'bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 hover:shadow-xl transition duration-300';
            localCard.innerHTML = `
                <div class="flex items-start mb-4">
                    <div class="flex-1">
                        <h3 class="text-xl font-semibold text-primary-800 dark:text-white">${tienda.nombre}</h3>
                        <p class="text-gray-600 dark:text-gray-300">${tienda.direccion || ''}</p>
                        <div class="flex items-center mt-2">
                            <div class="flex items-center">
                                <i class="fas fa-star text-blue-400 mr-1"></i>
                                <span class="text-sm text-gray-500">${tienda.rating || 'N/A'}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="space-y-2 mb-4">
                    <p class="text-sm text-gray-500"><i class="fas fa-clock mr-2"></i>${tienda.horarios || 'Lun-Dom: 8:00 AM - 10:00 PM'}</p>
                    <p class="text-sm text-gray-500"><i class="fas fa-phone mr-2"></i>${tienda.telefono || '+57 300 651 8829'}</p>
                    <div class="flex flex-wrap gap-1">
                        ${(tienda.servicios || []).map(servicio => 
                            `<span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded">${servicio}</span>`
                        ).join('')}
                    </div>
                    ${tienda.descripcion ? `<p class="text-sm text-gray-500 mt-2">${tienda.descripcion}</p>` : ''}
                </div>
                <div class="flex space-x-2">
                    <button onclick="getDirections(${tienda.lat}, ${tienda.lng})" 
                            class="flex-1 px-4 py-2 bg-accent-600 text-white rounded-lg hover:bg-accent-700 transition duration-300">
                        <i class="fas fa-directions mr-2"></i>Direcciones
                    </button>
                    <button onclick="callLocal('${tienda.telefono || '+573006518829'}')" 
                            class="px-4 py-2 border border-accent-600 text-accent-600 rounded-lg hover:bg-accent-50 transition duration-300">
                        <i class="fas fa-phone"></i>
                    </button>
                </div>
            `;
            localesList.appendChild(localCard);
        });
    }

    function getDirections(lat, lng) {
        // Si no hay coordenadas específicas, usar el centro de Medellín
        const coords = lat && lng ? { lat, lng } : coordenadasManuales.default;
        const url = `https://www.google.com/maps/dir/?api=1&destination=${coords.lat},${coords.lng}`;
        window.open(url, '_blank');
    }

    function callLocal(phoneNumber) {
        const url = `tel:${phoneNumber}`;
        window.location.href = url;
    }

    function toggleFavorite(localName) {
        // Aquí puedes implementar la funcionalidad de favoritos
        showNotification(`${localName} agregado a favoritos`, 'success');
    }

    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `fixed top-20 right-4 z-50 px-6 py-3 rounded-lg shadow-lg transition duration-300 ${
            type === 'success' ? 'bg-blue-500 text-white' : 
            type === 'error' ? 'bg-red-500 text-white' : 
            'bg-blue-500 text-white'
        }`;
        notification.textContent = message;
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.remove();
        }, 3000);
    }

    // Variables para la nueva funcionalidad
    let currentPage = 1;
    let itemsPerPage = 10;
    let currentSort = 'name';
    let filteredLocales = [];

    // Actualizar estadísticas
    function updateStatistics() {
        const totalLocales = localesData.length;
        const avgRating = localesData.reduce((sum, local) => sum + (parseFloat(local.rating) || 0), 0) / totalLocales || 0;
        const uniqueZones = new Set(localesData.map(local => {
            const address = local.direccion || '';
            if (address.toLowerCase().includes('centro')) return 'Centro';
            if (address.toLowerCase().includes('laureles')) return 'Laureles';
            if (address.toLowerCase().includes('poblado')) return 'El Poblado';
            if (address.toLowerCase().includes('envigado')) return 'Envigado';
            if (address.toLowerCase().includes('bello')) return 'Bello';
            return 'Otra';
        })).size;

        document.getElementById('total-locales').textContent = totalLocales;
        document.getElementById('avg-rating').textContent = avgRating.toFixed(1);
        document.getElementById('total-zones').textContent = uniqueZones;
    }

    // Cargar tabla de locales
    function loadLocalesTable() {
        const tbody = document.getElementById('locales-table-body');
        tbody.innerHTML = '';

        const startIndex = (currentPage - 1) * itemsPerPage;
        const endIndex = startIndex + itemsPerPage;
        const pageData = filteredLocales.slice(startIndex, endIndex);

        pageData.forEach(local => {
            const row = document.createElement('tr');
            row.className = 'border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700';
            
            const statusColor = local.estado === 'activo' ? 'text-blue-600 bg-blue-100' : 
                               local.estado === 'pendiente' ? 'text-blue-600 bg-blue-100' : 
                               'text-red-600 bg-red-100';

            row.innerHTML = `
                <td class="py-4 px-2">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-accent-100 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-store text-accent-600"></i>
                        </div>
                        <div>
                            <div class="font-semibold text-primary-800 dark:text-white">${local.nombre}</div>
                            <div class="text-sm text-gray-500">${local.propietario_nombre || ''}</div>
                        </div>
                    </div>
                </td>
                <td class="py-4 px-2 text-gray-600 dark:text-gray-300">${local.direccion || 'No especificada'}</td>
                <td class="py-4 px-2">
                    <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">${local.categoria || 'General'}</span>
                </td>
                <td class="py-4 px-2">
                    <div class="flex items-center">
                        <i class="fas fa-star text-yellow-400 mr-1"></i>
                        <span class="text-gray-600 dark:text-gray-300">${local.rating || 'N/A'}</span>
                    </div>
                </td>
                <td class="py-4 px-2">
                    <span class="px-2 py-1 text-xs rounded-full ${statusColor}">${local.estado || 'activo'}</span>
                </td>
                <td class="py-4 px-2">
                    <div class="flex items-center space-x-2">
                        <button onclick="viewLocalDetails('${local.nombre}')" class="text-accent-600 hover:text-accent-800 transition duration-300" title="Ver detalles">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button onclick="getDirections(${local.lat || 6.2442}, ${local.lng || -75.5812})" class="text-blue-600 hover:text-blue-800 transition duration-300" title="Direcciones">
                            <i class="fas fa-directions"></i>
                        </button>
                        <button onclick="callLocal('${local.telefono || '+573006518829'}')" class="text-blue-600 hover:text-blue-800 transition duration-300" title="Llamar">
                            <i class="fas fa-phone"></i>
                        </button>
                        <a href="<?= base_url('resenas/tienda/') ?>${local.id}" class="text-blue-600 hover:text-blue-800 transition duration-300" title="Ver reseñas">
                            <i class="fas fa-star"></i>
                        </a>
                    </div>
                </td>
            `;
            tbody.appendChild(row);
        });

        updatePagination();
    }

    // Actualizar paginación
    function updatePagination() {
        const totalPages = Math.ceil(filteredLocales.length / itemsPerPage);
        const startItem = (currentPage - 1) * itemsPerPage + 1;
        const endItem = Math.min(currentPage * itemsPerPage, filteredLocales.length);

        document.getElementById('showing-start').textContent = startItem;
        document.getElementById('showing-end').textContent = endItem;
        document.getElementById('total-count').textContent = filteredLocales.length;
        document.getElementById('current-page').textContent = currentPage;

        document.getElementById('prev-page').disabled = currentPage === 1;
        document.getElementById('next-page').disabled = currentPage === totalPages;
    }

    // Ordenar locales
    function sortLocales(sortBy) {
        currentSort = sortBy;
        
        // Actualizar botones
        document.getElementById('sort-by-name').className = 
            sortBy === 'name' ? 'px-4 py-2 bg-accent-600 text-white rounded-lg hover:bg-accent-700 transition duration-300' :
            'px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition duration-300';
        
        document.getElementById('sort-by-rating').className = 
            sortBy === 'rating' ? 'px-4 py-2 bg-accent-600 text-white rounded-lg hover:bg-accent-700 transition duration-300' :
            'px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition duration-300';

        if (sortBy === 'name') {
            filteredLocales.sort((a, b) => a.nombre.localeCompare(b.nombre));
        } else if (sortBy === 'rating') {
            filteredLocales.sort((a, b) => (parseFloat(b.rating) || 0) - (parseFloat(a.rating) || 0));
        }

        currentPage = 1;
        loadLocalesTable();
    }

    // Ver detalles del local
    function viewLocalDetails(localName) {
        const local = localesData.find(l => l.nombre === localName);
        if (!local) return;

        const modal = document.createElement('div');
        modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
        modal.innerHTML = `
            <div class="bg-white dark:bg-gray-800 rounded-xl p-8 max-w-2xl w-full mx-4 max-h-96 overflow-y-auto">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-2xl font-bold text-primary-800 dark:text-white">${local.nombre}</h3>
                    <button onclick="this.closest('.fixed').remove()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div class="space-y-4">
                    <div class="flex items-center">
                        <i class="fas fa-user text-accent-600 mr-3"></i>
                        <span class="text-gray-600 dark:text-gray-300">Propietario: ${local.propietario_nombre || 'No especificado'}</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-map-marker-alt text-accent-600 mr-3"></i>
                        <span class="text-gray-600 dark:text-gray-300">${local.direccion || 'No especificada'}</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-phone text-accent-600 mr-3"></i>
                        <span class="text-gray-600 dark:text-gray-300">${local.telefono || '+57 300 651 8829'}</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-tag text-accent-600 mr-3"></i>
                        <span class="text-gray-600 dark:text-gray-300">Categoría: ${local.categoria || 'General'}</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-clock text-accent-600 mr-3"></i>
                        <span class="text-gray-600 dark:text-gray-300">Horario: ${local.horario || 'Lun-Dom: 8:00 AM - 10:00 PM'}</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-star text-accent-600 mr-3"></i>
                        <span class="text-gray-600 dark:text-gray-300">Calificación: ${local.rating || 'N/A'}</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-info-circle text-accent-600 mr-3"></i>
                        <span class="text-gray-600 dark:text-gray-300">Estado: ${local.estado || 'activo'}</span>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 mt-6">
                    <button onclick="getDirections(${local.lat || 6.2442}, ${local.lng || -75.5812})" class="px-4 py-2 bg-accent-600 text-white rounded-lg hover:bg-accent-700 transition duration-300">
                        <i class="fas fa-directions mr-2"></i>Direcciones
                    </button>
                    <button onclick="callLocal('${local.telefono || '+573006518829'}')" class="px-4 py-2 border border-accent-600 text-accent-600 rounded-lg hover:bg-accent-50 transition duration-300">
                        <i class="fas fa-phone mr-2"></i>Llamar
                    </button>
                    <a href="<?= base_url('resenas/tienda/') ?>${local.id}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-300 text-center">
                        <i class="fas fa-star mr-2"></i>Ver Reseñas
                    </a>
                </div>
            </div>
        `;
        document.body.appendChild(modal);
    }

    const localRegisterModal = document.getElementById('localRegisterModal');
    const localRegisterForm = document.getElementById('localRegisterForm');
    const localRegisterStatus = document.getElementById('localRegisterStatus');
    const localStrengthMeter = document.getElementById('local-strength-meter');
    const localStrengthBar = document.getElementById('local-strength-bar');

    const localRegisterFields = {
        tienda_nombre: {
            input: document.getElementById('local-store-name'),
            error: document.getElementById('local-store-name-error')
        },
        propietario_nombre: {
            input: document.getElementById('local-owner-name'),
            error: document.getElementById('local-owner-name-error')
        },
        email: {
            input: document.getElementById('local-email'),
            error: document.getElementById('local-email-error')
        },
        telefono: {
            input: document.getElementById('local-phone'),
            error: document.getElementById('local-phone-error')
        },
        password: {
            input: document.getElementById('local-password'),
            error: document.getElementById('local-password-error')
        },
        cpass: {
            input: document.getElementById('local-confirm-password'),
            error: document.getElementById('local-confirm-password-error')
        },
        direccion: {
            input: document.getElementById('local-address'),
            error: document.getElementById('local-address-error')
        },
        categoria: {
            input: document.getElementById('local-category'),
            error: document.getElementById('local-category-error')
        },
        horario: {
            input: document.getElementById('local-schedule'),
            error: document.getElementById('local-schedule-error')
        }
    };

    function openRegisterModal() {
        if (!localRegisterModal) return;
        document.body.classList.add('overflow-hidden');
        localRegisterModal.classList.remove('hidden');
        localRegisterModal.classList.add('flex');
        localRegisterStatus?.classList.add('hidden');
        clearAllErrors();
    }

    function closeRegisterModal() {
        if (!localRegisterModal) return;
        document.body.classList.remove('overflow-hidden');
        localRegisterModal.classList.add('hidden');
        localRegisterForm?.reset();
        localStrengthMeter?.classList.add('hidden');
        clearAllErrors();
    }

    if (localRegisterModal) {
        localRegisterModal.querySelectorAll('[data-close-modal]').forEach(btn => btn.addEventListener('click', closeRegisterModal));
        localRegisterModal.addEventListener('click', (event) => {
            if (event.target === localRegisterModal) {
                closeRegisterModal();
            }
        });
    }

    function clearAllErrors() {
        Object.values(localRegisterFields).forEach(fieldConfig => {
            if (!fieldConfig.input || !fieldConfig.error) return;
            fieldConfig.input.classList.remove('border-red-500');
            fieldConfig.input.classList.remove('border-green-500');
            fieldConfig.error.textContent = '';
            fieldConfig.error.classList.add('hidden');
        });
    }

    function setFieldError(fieldName, message) {
        const fieldConfig = localRegisterFields[fieldName];
        if (!fieldConfig) return;
        fieldConfig.input.classList.add('border-red-500');
        fieldConfig.error.textContent = message;
        fieldConfig.error.classList.remove('hidden');
    }

    function clearFieldError(fieldName) {
        const fieldConfig = localRegisterFields[fieldName];
        if (!fieldConfig) return;
        fieldConfig.input.classList.remove('border-red-500');
        fieldConfig.error.classList.add('hidden');
    }

    function validateField(fieldName) {
        const fieldConfig = localRegisterFields[fieldName];
        if (!fieldConfig || !fieldConfig.input) return true;

        const value = fieldConfig.input.value.trim();
        let errorMessage = '';

        switch (fieldName) {
            case 'tienda_nombre':
                if (value.length < 3) {
                    errorMessage = 'El nombre del local debe tener al menos 3 caracteres';
                } else if (value.length > 100) {
                    errorMessage = 'El nombre del local no puede superar los 100 caracteres';
                }
                break;
            case 'propietario_nombre':
                if (value.length < 3) {
                    errorMessage = 'El nombre del propietario debe tener al menos 3 caracteres';
                } else if (value.length > 50) {
                    errorMessage = 'El nombre del propietario es demasiado largo';
                } else if (!/^[a-zA-Z\s]+$/.test(value)) {
                    errorMessage = 'Solo se permiten letras y espacios';
                }
                break;
            case 'email':
                const gmailPattern = /^[^\s@]+@gmail\.([a-zA-Z]{2,})(\.[a-zA-Z]{2,})?$/;
                if (!gmailPattern.test(value)) {
                    errorMessage = 'Usa un correo Gmail válido con al menos 2 letras después del punto';
                } else if (value.length > 100) {
                    errorMessage = 'El correo es muy extenso';
                }
                break;
            case 'telefono':
                if (!/^\d{7,15}$/.test(value)) {
                    errorMessage = 'El teléfono debe tener entre 7 y 15 dígitos';
                }
                else if (/^(\d)\1{6,}$/.test(value)) {
                    errorMessage = 'El teléfono no puede ser una repetición del mismo dígito';
                }
                break;
            case 'password':
                if (value.length < 8) {
                    errorMessage = 'La contraseña debe tener al menos 8 caracteres';
                } else if (!/(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/.test(value)) {
                    errorMessage = 'Incluye mayúscula, minúscula y número';
                } else if (value.length > 50) {
                    errorMessage = 'La contraseña es demasiado larga';
                }
                break;
            case 'cpass':
                const passwordValue = localRegisterFields.password?.input?.value || '';
                if (value !== passwordValue) {
                    errorMessage = 'Las contraseñas no coinciden';
                }
                break;
            case 'direccion':
                if (value.length < 10) {
                    errorMessage = 'Ingresa una dirección completa';
                }
                else if (!/\d/.test(value) || !/[A-Za-zÁÉÍÓÚáéíóú]/.test(value)) {
                    errorMessage = 'Incluye letras y números para ubicar tu local correctamente';
                }
                break;
            case 'categoria':
                if (value.length < 3) {
                    errorMessage = 'La categoría debe tener al menos 3 caracteres';
                } else if (!/^[\p{L}\s]+$/u.test(value)) {
                    errorMessage = 'Solo se permiten letras y espacios en la categoría';
                }
                break;
            case 'horario':
                if (value.length < 5) {
                    errorMessage = 'Describe al menos un horario breve';
                }
                else if (!/[0-9]{1,2}:[0-9]{2}/.test(value)) {
                    errorMessage = 'El horario debe incluir una hora (por ejemplo 8:00 AM)';
                }
                break;
        }

        if (errorMessage) {
            setFieldError(fieldName, errorMessage);
            return false;
        }

        fieldConfig.input.classList.remove('border-red-500');
        return true;
    }

    function updateStrengthMeter() {
        if (!localStrengthMeter || !localStrengthBar) return;

        const password = localRegisterFields.password.input.value || '';
        if (password.length === 0) {
            localStrengthMeter.classList.add('hidden');
            localStrengthBar.style.width = '0';
            return;
        }

        localStrengthMeter.classList.remove('hidden');

        let strength = 0;
        if (password.length >= 8) strength++;
        if (/[a-z]/.test(password)) strength++;
        if (/[A-Z]/.test(password)) strength++;
        if (/\d/.test(password)) strength++;
        if (/[^a-zA-Z\d]/.test(password)) strength++;

        const percentage = Math.min((strength / 5) * 100, 100);
        localStrengthBar.style.width = `${percentage}%`;
        localStrengthBar.style.backgroundColor = strength <= 2 ? '#dc2626' : strength === 3 ? '#f97316' : strength === 4 ? '#22c55e' : '#0f766e';
    }

    if (localRegisterForm) {
        Object.keys(localRegisterFields).forEach(fieldName => {
            const config = localRegisterFields[fieldName];
            if (!config || !config.input) return;

            config.input.addEventListener('blur', () => validateField(fieldName));
            config.input.addEventListener('input', () => {
                clearFieldError(fieldName);
                if (fieldName === 'password') {
                    updateStrengthMeter();
                }
                if (fieldName === 'cpass') {
                    validateField('cpass');
                }
            });
        });

        localRegisterForm.addEventListener('submit', (event) => {
            event.preventDefault();
            let isFormValid = true;
            Object.keys(localRegisterFields).forEach(fieldName => {
                const valid = validateField(fieldName);
                if (!valid) {
                    isFormValid = false;
                }
            });

            if (!isFormValid) {
                localRegisterStatus?.classList.add('hidden');
                return;
            }

            localRegisterStatus?.classList.remove('hidden');
            const submitButton = localRegisterForm.querySelector('button[type="submit"]');
            if (submitButton) {
                submitButton.disabled = true;
                const originalText = submitButton.textContent;
                submitButton.textContent = 'Solicitud enviada';
                setTimeout(() => {
                    submitButton.disabled = false;
                    submitButton.textContent = originalText;
                }, 4000);
            }
        });
    }

    // Inicializar funcionalidades adicionales
    function initializeAdditionalFeatures() {
        // Event listeners para ordenamiento
        document.getElementById('sort-by-name').addEventListener('click', () => sortLocales('name'));
        document.getElementById('sort-by-rating').addEventListener('click', () => sortLocales('rating'));

        // Event listeners para paginación
        document.getElementById('prev-page').addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage--;
                loadLocalesTable();
            }
        });

        document.getElementById('next-page').addEventListener('click', () => {
            const totalPages = Math.ceil(filteredLocales.length / itemsPerPage);
            if (currentPage < totalPages) {
                currentPage++;
                loadLocalesTable();
            }
        });

        // Inicializar datos
        filteredLocales = [...localesData];
        updateStatistics();
        loadLocalesTable();
    }
    </script>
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
    <!-- Enhanced Footer -->
       <footer class="bg-primary-900 text-white pt-20 pb-10">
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

    <?php if (session('logged_in')): ?>
    <?= view('partials/notification_badge_script') ?>
    <?php endif; ?>
    
    <!-- Dark Mode Script -->
    <script src="<?= base_url('js/dark-mode-simple.js') ?>"></script>
</body>
</html>


