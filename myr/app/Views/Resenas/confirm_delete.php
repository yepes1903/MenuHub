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
        body { 
            font-family: 'Montserrat', sans-serif; 
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .content-wrapper {
            flex: 1 0 auto;
        }
        .footer {
            flex-shrink: 0;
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
        .nav-link:hover::after { width: 100%; }
        .nav-link[href='<?= base_url('resenas') ?>']::after { 
            width: 100% !important; 
            background-color: #2563eb; 
        }
        
        /* Estilos para el menú móvil */
        #mobile-menu {
            transition: all 0.3s ease-in-out;
        }
        
        /* Asegurar que el contenido no quede oculto detrás del navbar fijo */
        .content-start {
            padding-top: 5rem;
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
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white dark:bg-gray-800 shadow-md fixed w-full z-50">
        <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="#" class="flex items-center space-x-3">
                        <span class="text-xl font-bold text-primary-800 dark:text-white">
                            <?= esc(session('username')) ?>, Eliminar Rese<span class="text-accent-600">ñas</span>
                        </span>
                    </a>
                </div>
                
                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-8 mr-12">
                    <a href="<?= base_url('quemas') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Inicio</a>
                    <a href="<?= base_url('productos') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Productos</a>
                    <a href="<?= base_url('locales') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Locales</a>
                    <a href="<?= base_url('resenas') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Reseñas</a>
                    <a href="<?= base_url('quemas') ?>" class="px-4 py-2 md:px-6 md:py-3 rounded-full bg-accent-600 text-white hover:bg-accent-700 transition-all duration-300 transform hover:scale-105 hover:shadow-xl text-sm md:text-base">Volver</a>
                    <a href="<?= base_url('profile/edit') ?>" class="px-4 py-2 md:px-6 md:py-3 rounded-full border-2 border-accent-600 text-accent-600 hover:bg-accent-50 transition-all duration-300 transform hover:scale-105 hover:shadow-xl relative text-sm md:text-base">
                        Perfil
                        <span id="profile-notification-badge" class="absolute -top-1 -right-1 bg-red-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center hidden">0</span>
                    </a>
                </div>
                
                <!-- Cart and Mobile Menu Button -->
                <div class="flex items-center">
                    <a href="<?= base_url('juegos/1') ?>" class="flex items-center justify-center text-accent-600 hover:text-accent-800 relative mr-4" title="Carrito de compras">
                        <i class="fas fa-dice text-2xl"></i>
                    </a>
                    
                    <div class="md:hidden flex items-center">
                        <button id="mobile-menu-button" class="text-primary-600 hover:text-primary-800 focus:outline-none">
                            <i class="fas fa-bars text-2xl"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white dark:bg-gray-800 border-t border-gray-200 shadow-lg">
            <div class="px-4 py-4 space-y-4">
                <a href="<?= base_url('quemas') ?>" class="block py-3 text-primary-600 hover:text-primary-800 dark:text-white border-b border-gray-100">Inicio</a>
                <a href="<?= base_url('productos') ?>" class="block py-3 text-primary-600 hover:text-primary-800 dark:text-white border-b border-gray-100">Productos</a>
                <a href="<?= base_url('locales') ?>" class="block py-3 text-primary-600 hover:text-primary-800 dark:text-white border-b border-gray-100">Locales</a>
                <a href="<?= base_url('resenas') ?>" class="block py-3 text-primary-600 hover:text-primary-800 dark:text-white border-b border-gray-100">Reseñas</a>
                <a href="<?= base_url('quemas') ?>" class="block w-full text-center py-3 bg-accent-600 text-white rounded-lg hover:bg-accent-700">Volver</a>
                <a href="<?= base_url('profile/edit') ?>" class="block w-full text-center py-3 border-2 border-accent-600 text-accent-600 rounded-lg hover:bg-accent-50">Perfil</a>
                <a href="<?= base_url('carrito') ?>" class="flex items-center justify-center text-accent-600 hover:text-accent-800 relative py-3 border-t border-gray-100" title="Carrito de compras">
                    <i class="fas fa-dice text-xl mr-2"></i> Carrito
                    <span id="mobile-cart-counter" class="ml-2 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs">0</span>
                </a>
            </div>
        </div>
    </nav>

    <?php if (session('logged_in') || session('isLoggedIn')): ?>
    <?= view('partials/cart_counter_script') ?>
    <?php endif; ?>

    <!-- Main Content -->
    <div class="content-wrapper flex-grow">
        <div class="pt-32 pb-12 px-4 sm:px-6 lg:px-8 content-start">
            <div class="max-w-2xl mx-auto">
                <div class="bg-white rounded-xl shadow-lg p-6 md:p-8" data-aos="fade-up">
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

                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="<?= base_url('resenas') ?>" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-3 px-4 rounded-lg text-center transition duration-300">
                            <i class="fas fa-times mr-2"></i>Cancelar
                        </a>
                        <form action="<?= base_url('resenas/eliminar/' . $review['id']) ?>" method="post" class="flex-1">
                            <?= csrf_field() ?>
                            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-4 rounded-lg transition duration-300">
                                <i class="fas fa-trash mr-2"></i>Sí, Eliminar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-primary-900 text-white pt-12 pb-8 footer">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
                <div class="space-y-4">
                    <div class="flex items-center space-x-3">
                        <span class="text-2xl font-bold">Menu<span class="text-accent-400">Hub</span></span>
                    </div>
                    <p class="text-gray-400 text-sm">
                        Tu plataforma de confianza para ordenar comida de los mejores locales.
                    </p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Información</h4>
                    <ul class="space-y-3">
                        <li><a href="#about" class="text-gray-400 hover:text-accent-400 transition duration-300 text-sm">Sobre Nosotros</a></li>
                        <li>
                            <a href="https://wa.me/573006518829" target="_blank" class="text-gray-400 hover:text-accent-400 transition duration-300 text-sm">
                                Whatsapp
                            </a>
                        </li>
                        <li><a href="<?= base_url('instructivo') ?>" class="text-gray-400 hover:text-accent-400 transition duration-300 text-sm">¿Cómo pedir?</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Servicios</h4>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-400 hover:text-accent-400 transition duration-300 text-sm">Pedidos Online</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-accent-400 transition duration-300 text-sm">Vista de productos</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-accent-400 transition duration-300 text-sm">Testimonios o reseñas</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Juegos</h4>
                    <ul class="space-y-3">
                        <li><a href="<?= base_url('juegos/1') ?>" class="text-gray-400 hover:text-accent-400 transition duration-300 text-sm">Top 20 Mejores juegos</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-primary-800 pt-6">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <p class="text-gray-400 text-sm text-center md:text-left">
                        &copy; 2025 MenuHub. Todos los derechos reservados.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            
            if (mobileMenuButton && mobileMenu) {
                mobileMenuButton.addEventListener('click', () => {
                    mobileMenu.classList.toggle('hidden');
                    
                    // Cambiar ícono del botón
                    const icon = mobileMenuButton.querySelector('i');
                    if (mobileMenu.classList.contains('hidden')) {
                        icon.classList.remove('fa-times');
                        icon.classList.add('fa-bars');
                    } else {
                        icon.classList.remove('fa-bars');
                        icon.classList.add('fa-times');
                    }
                });
                
                // Cerrar menú al hacer clic en un enlace
                const mobileLinks = mobileMenu.querySelectorAll('a');
                mobileLinks.forEach(link => {
                    link.addEventListener('click', () => {
                        mobileMenu.classList.add('hidden');
                        const icon = mobileMenuButton.querySelector('i');
                        icon.classList.remove('fa-times');
                        icon.classList.add('fa-bars');
                    });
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
        });
    </script>

    <?php if (session('logged_in')): ?>
    <?= view('partials/notification_badge_script') ?>
    <?php endif; ?>
</body>
</html>