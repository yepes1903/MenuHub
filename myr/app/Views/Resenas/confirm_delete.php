<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmar Eliminación - MenuHub</title>
    <link rel="icon" type="image/png" href="<?= base_url('images/Menu.png') ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Montserrat', sans-serif; }
        .nav-link { position: relative; font-weight: 500; }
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
        .nav-link:hover::after { width: 100%; }
        .nav-link[href='<?= base_url('resenas') ?>']::after { 
            width: 100% !important; 
            background-color: #2563eb; 
        }
    </style>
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
    <link rel="stylesheet" href="<?= base_url('css/navbar.css') ?>">
</head>
<body class="bg-gray-50">
<nav class="site-navbar bg-white dark:bg-gray-800 shadow-md fixed w-full z-50">
        <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="nav-wrapper flex justify-between h-20">
                <div class="flex items-center">
                    <a href="#" class="flex items-center space-x-3">
                        <span class="ml-64 text-xl font-bold text-primary-800 dark:text-white">
                            <?= esc(session('username')) ?>, bienvenid@ a Menu<span class="text-accent-600">Hub</span>
                        </span>
                    </a>
                </div>
                <div class="nav-links hidden md:flex items-center space-x-8 mr-62">
                    <a href="<?= base_url('quemas') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Inicio</a>
                    <a href="<?= base_url('productos') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Productos</a>
                    <a href="<?= base_url('locales') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Locales</a>
                    <a href="<?= base_url('resenas') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Reseñas
                        <style>
                            .nav-link[href='<?= base_url('resenas') ?>']::after {
                                width: 100% !important;
                                background-color: #2563eb;
                            }
                        </style>
                    </a>
                    <a href="<?= base_url('quemas') ?>" class="px-6 py-3 rounded-full bg-accent-600 text-white hover:bg-accent-700 transition-all duration-300 transform hover:scale-105 hover:shadow-xl">Volver</a>
                    <a href="<?= base_url('profile/edit') ?>" class="px-6 py-3 rounded-full border-2 border-accent-600 text-accent-600 hover:bg-accent-50 transition-all duration-300 transform hover:scale-105 hover:shadow-xl relative">
                        Perfil
                        <span id="profile-notification-badge" class="absolute -top-1 -right-1 bg-red-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center hidden">0</span>
                    </a>
                </div>
                <a href="<?= base_url('carrito') ?>" class="ml-16 flex items-center justify-center text-accent-600 hover:text-accent-800 relative" title="Carrito de compras">
                    <i class="fas fa-shopping-cart text-2xl"></i>
                    <span id="cart-counter" class="absolute -top-2 -right-2 md:-right-3 z-10 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs hidden">0</span>
                </a>
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-button" class="nav-toggle text-primary-600 hover:text-primary-800 focus:outline-none">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>
        <div id="mobile-menu" class="nav-mobile-panel hidden md:hidden bg-white dark:bg-gray-800 border-t border-gray-200">
            <div class="px-4 py-2 space-y-3">
                <a href="<?= base_url('quemas') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Inicio</a>
                <a href="#about" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Nosotros</a>
                <a href="#team" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Equipo</a>
                <a href="productos" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Productos</a>
                <a href="<?= base_url('resenas') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Reseñas</a>
                <div class="space-y-2 pt-2">
                    <a href="<?= base_url('login') ?>" class="block w-full text-center px-4 py-2 bg-accent-600 text-white rounded-full hover:bg-accent-700">Iniciar Sesión</a>
                    <a href="<?= base_url('signup') ?>" class="block w-full text-center px-4 py-2 border-2 border-accent-600 text-accent-600 rounded-full hover:bg-accent-50">Registrarse</a>
                </div>
                <a href="<?= base_url('carrito') ?>" class="flex items-center justify-center text-accent-600 hover:text-accent-800 relative py-2" title="Carrito de compras">
                    <i class="fas fa-shopping-cart text-xl mr-2"></i> Carrito
                    <span id="mobile-cart-counter" class="ml-2 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs">0</span>
                </a>
            </div>
        </div>
    </nav>
    <?php if (session('logged_in') || session('isLoggedIn')): ?>
    <?= view('partials/cart_counter_script') ?>
    <?php endif; ?>

    <div class="pt-32 pb-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-xl shadow-lg p-6 md:p-8">
                <div class="text-center mb-6">
                    <i class="fas fa-exclamation-triangle text-4xl text-yellow-500 mb-4"></i>
                    <h2 class="text-2xl font-bold text-gray-800">¿Estás seguro?</h2>
                </div>

                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                    <p class="text-red-800 text-center">
                        Estás a punto de eliminar tu reseña para:<br>
                        <strong class="text-lg">"<?= esc($review['title']) ?>"</strong>
                    </p>
                    <p class="text-red-600 text-sm mt-2 text-center">
                        Esta acción no se puede deshacer.
                    </p>
                </div>

                <div class="flex gap-4">
                    <a href="<?= base_url('resenas') ?>" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-3 px-4 rounded-lg text-center">
                        <i class="fas fa-times mr-2"></i>Cancelar
                    </a>
                    <form action="<?= base_url('resenas/eliminar/' . $review['id']) ?>" method="post" class="flex-1">
                        <?= csrf_field() ?>
                        <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-4 rounded-lg">
                            <i class="fas fa-trash mr-2"></i>Sí, Eliminar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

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
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Enlaces Rápidos</h3>
                    <ul class="space-y-2">
                        <li><a href="<?= base_url('quemas') ?>" class="text-gray-400 hover:text-white transition-colors">Inicio</a></li>
                        <li><a href="<?= base_url('productos') ?>" class="text-gray-400 hover:text-white transition-colors">Productos</a></li>
                        <li><a href="<?= base_url('locales') ?>" class="text-gray-400 hover:text-white transition-colors">Locales</a></li>
                        <li><a href="<?= base_url('resenas') ?>" class="text-gray-400 hover:text-white transition-colors">Reseñas</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Soporte</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Preguntas Frecuentes</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Términos y Condiciones</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Política de Privacidad</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Contáctanos</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Contacto</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li class="flex items-start">
                            <i class="fas fa-map-marker-alt mt-1 mr-3 text-accent-400"></i>
                            <span>Av. Principal 123, Ciudad</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone-alt mr-3 text-accent-400"></i>
                            <span>+1 234 567 890</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-envelope mr-3 text-accent-400"></i>
                            <span>info@menuhub.com</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-8">
                <p class="text-center text-gray-400">
                    &copy; <?= date('Y') ?> MenuHub. Todos los derechos reservados.
                </p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        if (mobileMenuButton && mobileMenu) {
            mobileMenuButton.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }

        // Initialize AOS
        if (typeof AOS !== 'undefined') {
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true
            });
        }
    </script>

    <?php if (session('logged_in')): ?>
    <?= view('partials/notification_badge_script') ?>
    <?php endif; ?>
</body>
</html>