<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Reseña - MenuHub</title>
    <link rel="icon" type="image/png" href="<?= base_url('images/Menu.png') ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="<?= base_url('css/dark-mode.css') ?>">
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
        .star-rating { direction: rtl; display: inline-block; }
        .star-rating input[type=radio] { display: none; }
        .star-rating label { color: #ccc; cursor: pointer; font-size: 2rem; padding: 0 5px; }
        .star-rating input[type=radio]:checked ~ label { color: #f5b301; }
        .star-rating label:hover,
        .star-rating label:hover ~ label { color: #f5b301; }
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
<body class="bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100 transition-colors duration-300">
<nav class="site-navbar bg-white dark:bg-gray-800 shadow-md fixed w-full z-50 transition-colors duration-300">
        <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="nav-wrapper flex justify-between h-20">
                <div class="flex items-center">
                    <a href="#" class="flex items-center space-x-3">
                        <span class="ml-64 text-xl font-bold text-primary-800 dark:text-white">
                            <?= esc(session('username')) ?>, Edita<span class="text-accent-600"> tu reseña</span>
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
                    <a href="<?= base_url('quemas') ?>" class="px-6 py-3 rounded-full bg-accent-600 text-white hover:bg-accent-700 transition-all duration-300 transform hover:scale-105 hover:shadow-xl">Inicio</a>
                    <a href="<?= base_url('profile/edit') ?>" class="px-6 py-3 rounded-full border-2 border-accent-600 text-accent-600 hover:bg-accent-50 dark:border-accent-400 dark:text-accent-200 dark:hover:bg-gray-700 transition-all duration-300 transform hover:scale-105 hover:shadow-xl relative">
                        Perfil
                        <span id="profile-notification-badge" class="absolute -top-1 -right-1 bg-accent-600 text-white text-xs font-semibold rounded-full w-6 h-6 flex items-center justify-center hidden">0</span>
                    </a>
                </div>
                <div class="flex items-center space-x-4 ml-12">
                    <a href="<?= base_url('carrito') ?>" class="flex items-center justify-center text-accent-600 hover:text-accent-800 dark:text-accent-300 relative" title="Carrito de compras">
                        <i class="fas fa-shopping-cart text-2xl"></i>
                        <span id="cart-counter" class="absolute -top-2 -right-2 md:-right-3 z-10 bg-accent-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs font-semibold hidden">0</span>
                    </a>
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
                <a href="<?= base_url('quemas') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Inicio</a>
                <a href="#about" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Nosotros</a>
                <a href="#team" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Equipo</a>
                <a href="productos" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Productos</a>
                <a href="<?= base_url('resenas') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Reseñas</a>
                <div class="space-y-2 pt-2">
                    <a href="<?= base_url('login') ?>" class="block w-full text-center px-4 py-2 bg-accent-600 text-white rounded-full hover:bg-accent-700">Iniciar Sesión</a>
                    <a href="<?= base_url('signup') ?>" class="block w-full text-center px-4 py-2 border-2 border-accent-600 text-accent-600 rounded-full hover:bg-accent-50">Registrarse</a>
                </div>
                <a href="<?= base_url('carrito') ?>" class="flex items-center justify-center text-accent-600 hover:text-accent-800 dark:text-accent-300 relative py-2" title="Carrito de compras">
                    <i class="fas fa-shopping-cart text-xl mr-2"></i> Carrito
                    <span id="mobile-cart-counter" class="ml-2 bg-accent-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs font-semibold hidden">0</span>
                </a>
            </div>
        </div>
    </nav>
    <?php if (session('logged_in') || session('isLoggedIn')): ?>
    <?= view('partials/cart_counter_script') ?>
    <?php endif; ?>

    <div class="pt-32 pb-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mx-auto">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 md:p-8 transition-colors duration-300">
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">Editar Tu Reseña</h2>
                
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('resenas/actualizar/' . $review['id']) ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    
                    <div class="mb-6">
                        <label class="block text-gray-700 dark:text-gray-200 mb-2 font-medium">Producto</label>
                        <input type="text" value="<?= esc($review['product_name']) ?>" 
                               class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-100 dark:bg-gray-700 dark:text-white" readonly>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">No puedes cambiar el producto de la reseña</p>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 dark:text-gray-200 mb-2 font-medium">Calificación</label>
                        <div class="star-rating">
                            <?php for ($i = 5; $i >= 1; $i--): ?>
                                <input type="radio" id="star<?= $i ?>" name="rating" 
                                       value="<?= $i ?>" <?= $review['rating'] == $i ? 'checked' : '' ?>>
                                <label for="star<?= $i ?>"><i class="fas fa-star"></i></label>
                            <?php endfor; ?>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 dark:text-gray-200 mb-2 font-medium">Título de la reseña</label>
                        <input type="text" name="title" value="<?= old('title', $review['title']) ?>" 
                               class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-600 dark:bg-gray-700 dark:text-white" 
                               placeholder="Ej: ¡Excelente producto!" required>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 dark:text-gray-200 mb-2 font-medium">Tu experiencia</label>
                        <textarea name="comment" rows="5" 
                                  class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-600 dark:bg-gray-700 dark:text-white" 
                                  placeholder="Comparte tu experiencia con este producto..." 
                                  required><?= old('comment', $review['comment']) ?></textarea>
                    </div>

                    <?php if (!empty($review['image'])): ?>
                    <div class="mb-4">
                        <label class="block text-gray-700 dark:text-gray-200 mb-2 font-medium">Imagen Actual</label>
                        <img src="<?= base_url('uploads/reviews/' . $review['image']) ?>" 
                             alt="Imagen actual" class="rounded-lg w-48 h-48 object-cover mb-2">
                    </div>
                    <?php endif; ?>

                    <div class="mb-6">
                        <label class="block text-gray-700 dark:text-gray-200 mb-2 font-medium"><?= empty($review['image']) ? 'Imagen' : 'Nueva Imagen' ?> (opcional)</label>
                        <input type="file" name="review_image" 
                               class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-600 dark:bg-gray-700 dark:text-white"
                               accept="image/*">
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Formatos: JPG, PNG. Máx: 1MB</p>
                    </div>

                    <div class="flex gap-4">
                        <a href="<?= base_url('resenas') ?>" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 dark:text-gray-900 font-bold py-3 px-4 rounded-lg text-center">
                            Cancelar
                        </a>
                        <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg">
                            <i class="fas fa-save mr-2"></i>Actualizar Reseña
                        </button>
                    </div>
                </form>

                <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-600">
                    <a href="<?= base_url('resenas/confirmar-eliminar/' . $review['id']) ?>" 
                       class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-4 rounded-lg text-center block">
                       <i class="fas fa-trash mr-2"></i>Eliminar Reseña
                    </a>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-primary-900 dark:bg-gray-950 text-white pt-20 pb-10 transition-colors duration-300">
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
    <script src="<?= base_url('js/dark-mode-simple.js') ?>"></script>
</body>
</html>