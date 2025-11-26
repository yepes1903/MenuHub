<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reseñar Producto - MenuHub</title>
    <link rel="icon" type="image/png" href="<?= base_url('images/Menu.png') ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Dark Mode CSS -->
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
        .product-card {
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        .product-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .product-card.selected {
            border-color: #3b82f6;
            background-color: #eff6ff;
        }
    </style>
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
    <link rel="stylesheet" href="<?= base_url('css/navbar.css') ?>">
</head>
<body class="bg-gray-50 dark:bg-gray-900">
    <!-- Navbar -->
    <nav class="site-navbar bg-white dark:bg-gray-800 shadow-md fixed w-full z-50">
        <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="nav-wrapper flex justify-between h-20">
                <div class="flex items-center">
                    <a href="#" class="flex items-center space-x-3">
                        <span class="ml-64 text-xl font-bold text-primary-800 dark:text-white">
                            <?= esc(session('username')) ?> - Rese<span class="text-accent-600">ñas</span>
                        </span>
                    </a>
                </div>
                <div class="nav-links hidden md:flex items-center space-x-10">
                    <a href="<?= base_url('quemas') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">
                        Inicio
                    </a>
                    <a href="<?= base_url('productos') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Productos</a>
                    <a href="<?= base_url('locales') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Locales</a>
                    <a href="<?= base_url('resenas') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Reseñas</a>
                    <a href="<?= base_url('resenas') ?>"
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
                <div class="md:hidden">
                    <button id="mobile-menu-button" class="nav-toggle text-primary-600 hover:text-primary-800 dark:text-white">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>
        <div id="mobile-menu" class="nav-mobile-panel md:hidden hidden bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <a href="<?= base_url('quemas') ?>" class="block px-3 py-2 text-primary-600 hover:text-primary-800 dark:text-white">Inicio</a>
                <a href="<?= base_url('productos') ?>" class="block px-3 py-2 text-primary-600 hover:text-primary-800 dark:text-white">Productos</a>
                <a href="<?= base_url('locales') ?>" class="block px-3 py-2 text-primary-600 hover:text-primary-800 dark:text-white">Locales</a>
                <a href="<?= base_url('resenas') ?>" class="block px-3 py-2 text-primary-600 hover:text-primary-800 dark:text-white">Reseñas</a>
                <a href="<?= base_url('logout') ?>" class="block w-full text-center px-4 py-2 bg-accent-600 text-white rounded-full hover:bg-accent-700">Cerrar sesión</a>
                <a href="<?= base_url('profile/edit') ?>" class="block w-full text-center px-4 py-2 border-2 border-accent-600 text-accent-600 rounded-full hover:bg-accent-50">Perfil</a>
                <a href="<?= base_url('carrito') ?>" class="flex items-center justify-center text-accent-600 hover:text-accent-800 relative py-2" title="Carrito de compras">
                    <i class="fas fa-shopping-cart text-xl mr-2"></i> Carrito
                    <span id="mobile-cart-counter" class="ml-2 bg-blue-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs">0</span>
                </a>
            </div>
        </div>
    </nav>
    <div class="h-10 w-full invisible"></div>

    <div class="pt-24 pb-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-4">
                    <i class="fas fa-box text-blue-600 mr-3"></i>Reseñar Producto
                </h1>
                <p class="text-gray-600 dark:text-gray-300">Comparte tu experiencia con un producto específico</p>
            </div>

            <!-- Breadcrumb -->
            <div class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400 mb-8">
                <a href="<?= base_url('quemas') ?>" class="hover:text-blue-600">Inicio</a>
                <i class="fas fa-chevron-right"></i>
                <a href="<?= base_url('resenas') ?>" class="hover:text-blue-600">Reseñas</a>
                <i class="fas fa-chevron-right"></i>
                <span class="text-blue-600">Reseñar Producto</span>
            </div>

            <!-- Mensajes -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="bg-green-100 dark:bg-green-900 border border-green-400 text-green-700 dark:text-green-300 px-4 py-3 rounded mb-6">
                    <i class="fas fa-check-circle mr-2"></i><?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>
            
            <?php if (session()->getFlashdata('error')): ?>
                <div class="bg-red-100 dark:bg-red-900 border border-red-400 text-red-700 dark:text-red-300 px-4 py-3 rounded mb-6">
                    <i class="fas fa-exclamation-circle mr-2"></i><?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Selección de Producto -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                    <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-4">
                        <i class="fas fa-search text-blue-600 mr-2"></i>Selecciona un Producto
                    </h2>
                    
                    <!-- Búsqueda -->
                    <div class="mb-4">
                        <input type="text" id="product-search" placeholder="Buscar producto..." 
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent dark:bg-gray-700 dark:text-white">
                    </div>

                    <!-- Lista de Productos -->
                    <div class="max-h-96 overflow-y-auto space-y-3" id="products-list">
                        <?php if (!empty($products)): ?>
                            <?php foreach ($products as $product): ?>
                                <div class="product-card bg-gray-50 dark:bg-gray-700 p-4 rounded-lg cursor-pointer" 
                                     data-product-id="<?= $product['id'] ?>" 
                                     data-product-name="<?= esc($product['nombre']) ?>"
                                     data-product-price="<?= $product['precio'] ?>"
                                     data-product-image="<?= esc($product['imagen'] ?? '') ?>">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-12 h-12 bg-gray-200 dark:bg-gray-600 rounded-lg flex items-center justify-center">
                                            <?php if (!empty($product['imagen'])): ?>
                                                <img src="<?= base_url('uploads/' . $product['imagen']) ?>" alt="<?= esc($product['nombre']) ?>" class="w-full h-full object-cover rounded-lg">
                                            <?php else: ?>
                                                <i class="fas fa-box text-gray-400"></i>
                                            <?php endif; ?>
                                        </div>
                                        <div class="flex-1">
                                            <h3 class="font-semibold text-gray-800 dark:text-white"><?= esc($product['nombre']) ?></h3>
                                            <p class="text-sm text-gray-600 dark:text-gray-300">$<?= number_format($product['precio'], 0, ',', '.') ?></p>
                                            <?php if (!empty($product['categoria'])): ?>
                                                <span class="text-xs bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300 px-2 py-1 rounded-full"><?= esc($product['categoria']) ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                                <i class="fas fa-box text-4xl mb-4"></i>
                                <p>No hay productos disponibles para reseñar</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Formulario de Reseña -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                    <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-4">
                        <i class="fas fa-edit text-blue-600 mr-2"></i>Escribe tu Reseña
                    </h2>

                    <form action="<?= base_url('resenas/guardar-producto') ?>" method="post" enctype="multipart/form-data" id="review-form">
                        <?= csrf_field() ?>
                        
                        <!-- Producto Seleccionado (Hidden) -->
                        <input type="hidden" name="product_id" id="selected-product-id" required>
                        
                        <!-- Producto Seleccionado (Display) -->
                        <div id="selected-product-display" class="hidden mb-6 p-4 bg-blue-50 dark:bg-blue-900 rounded-lg border border-blue-200 dark:border-blue-700">
                            <div class="flex items-center space-x-3">
                                <div class="w-12 h-12 bg-gray-200 dark:bg-gray-600 rounded-lg flex items-center justify-center">
                                    <img id="selected-product-image" src="" alt="" class="w-full h-full object-cover rounded-lg hidden">
                                    <i class="fas fa-box text-gray-400" id="selected-product-icon"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-800 dark:text-white" id="selected-product-name"></h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-300" id="selected-product-price"></p>
                                </div>
                            </div>
                        </div>

                        <!-- Calificación General -->
                        <div class="mb-6">
                            <label class="block text-gray-700 dark:text-gray-300 mb-2 font-medium">Calificación General</label>
                            <div class="star-rating">
                                <input type="radio" id="star5" name="rating" value="5" <?= set_radio('rating', '5') ?>>
                                <label for="star5"><i class="fas fa-star"></i></label>
                                <input type="radio" id="star4" name="rating" value="4" <?= set_radio('rating', '4') ?>>
                                <label for="star4"><i class="fas fa-star"></i></label>
                                <input type="radio" id="star3" name="rating" value="3" <?= set_radio('rating', '3') ?>>
                                <label for="star3"><i class="fas fa-star"></i></label>
                                <input type="radio" id="star2" name="rating" value="2" <?= set_radio('rating', '2') ?>>
                                <label for="star2"><i class="fas fa-star"></i></label>
                                <input type="radio" id="star1" name="rating" value="1" <?= set_radio('rating', '1') ?>>
                                <label for="star1"><i class="fas fa-star"></i></label>
                            </div>
                            <?php if (isset($validation) && $validation->hasError('rating')): ?>
                                <p class="text-red-500 text-sm mt-1"><?= $validation->getError('rating') ?></p>
                            <?php endif; ?>
                        </div>

                        <!-- Calificaciones Específicas -->
                        <div class="mb-6">
                            <label class="block text-gray-700 dark:text-gray-300 mb-3 font-medium">Evaluación Detallada</label>
                            <div class="space-y-4">
                                <!-- Sabor -->
                                <div>
                                    <label class="block text-sm text-gray-600 dark:text-gray-400 mb-1">Sabor</label>
                                    <div class="star-rating text-lg">
                                        <input type="radio" id="sabor5" name="sabor" value="5">
                                        <label for="sabor5"><i class="fas fa-star"></i></label>
                                        <input type="radio" id="sabor4" name="sabor" value="4">
                                        <label for="sabor4"><i class="fas fa-star"></i></label>
                                        <input type="radio" id="sabor3" name="sabor" value="3">
                                        <label for="sabor3"><i class="fas fa-star"></i></label>
                                        <input type="radio" id="sabor2" name="sabor" value="2">
                                        <label for="sabor2"><i class="fas fa-star"></i></label>
                                        <input type="radio" id="sabor1" name="sabor" value="1">
                                        <label for="sabor1"><i class="fas fa-star"></i></label>
                                    </div>
                                </div>
                                
                                <!-- Calidad -->
                                <div>
                                    <label class="block text-sm text-gray-600 dark:text-gray-400 mb-1">Calidad</label>
                                    <div class="star-rating text-lg">
                                        <input type="radio" id="calidad5" name="calidad" value="5">
                                        <label for="calidad5"><i class="fas fa-star"></i></label>
                                        <input type="radio" id="calidad4" name="calidad" value="4">
                                        <label for="calidad4"><i class="fas fa-star"></i></label>
                                        <input type="radio" id="calidad3" name="calidad" value="3">
                                        <label for="calidad3"><i class="fas fa-star"></i></label>
                                        <input type="radio" id="calidad2" name="calidad" value="2">
                                        <label for="calidad2"><i class="fas fa-star"></i></label>
                                        <input type="radio" id="calidad1" name="calidad" value="1">
                                        <label for="calidad1"><i class="fas fa-star"></i></label>
                                    </div>
                                </div>
                                
                                <!-- Presentación -->
                                <div>
                                    <label class="block text-sm text-gray-600 dark:text-gray-400 mb-1">Presentación</label>
                                    <div class="star-rating text-lg">
                                        <input type="radio" id="presentacion5" name="presentacion" value="5">
                                        <label for="presentacion5"><i class="fas fa-star"></i></label>
                                        <input type="radio" id="presentacion4" name="presentacion" value="4">
                                        <label for="presentacion4"><i class="fas fa-star"></i></label>
                                        <input type="radio" id="presentacion3" name="presentacion" value="3">
                                        <label for="presentacion3"><i class="fas fa-star"></i></label>
                                        <input type="radio" id="presentacion2" name="presentacion" value="2">
                                        <label for="presentacion2"><i class="fas fa-star"></i></label>
                                        <input type="radio" id="presentacion1" name="presentacion" value="1">
                                        <label for="presentacion1"><i class="fas fa-star"></i></label>
                                    </div>
                                </div>
                                
                                <!-- Relación Precio-Calidad -->
                                <div>
                                    <label class="block text-sm text-gray-600 dark:text-gray-400 mb-1">Relación Precio-Calidad</label>
                                    <div class="star-rating text-lg">
                                        <input type="radio" id="precio5" name="precio_calidad" value="5">
                                        <label for="precio5"><i class="fas fa-star"></i></label>
                                        <input type="radio" id="precio4" name="precio_calidad" value="4">
                                        <label for="precio4"><i class="fas fa-star"></i></label>
                                        <input type="radio" id="precio3" name="precio_calidad" value="3">
                                        <label for="precio3"><i class="fas fa-star"></i></label>
                                        <input type="radio" id="precio2" name="precio_calidad" value="2">
                                        <label for="precio2"><i class="fas fa-star"></i></label>
                                        <input type="radio" id="precio1" name="precio_calidad" value="1">
                                        <label for="precio1"><i class="fas fa-star"></i></label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Título -->
                        <div class="mb-6">
                            <label class="block text-gray-700 dark:text-gray-300 mb-2 font-medium">Título de la reseña</label>
                            <input type="text" name="title" value="<?= old('title') ?>" 
                                   class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent dark:bg-gray-700 dark:text-white" 
                                   placeholder="Ej: ¡Excelente producto!" required>
                            <?php if (isset($validation) && $validation->hasError('title')): ?>
                                <p class="text-red-500 text-sm mt-1"><?= $validation->getError('title') ?></p>
                            <?php endif; ?>
                        </div>

                        <!-- Comentario -->
                        <div class="mb-6">
                            <label class="block text-gray-700 dark:text-gray-300 mb-2 font-medium">Tu experiencia</label>
                            <textarea name="comment" rows="5" 
                                      class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent dark:bg-gray-700 dark:text-white" 
                                      placeholder="Comparte tu experiencia con este producto..." required><?= old('comment') ?></textarea>
                            <?php if (isset($validation) && $validation->hasError('comment')): ?>
                                <p class="text-red-500 text-sm mt-1"><?= $validation->getError('comment') ?></p>
                            <?php endif; ?>
                        </div>

                        <!-- Imagen -->
                        <div class="mb-6">
                            <label class="block text-gray-700 dark:text-gray-300 mb-2 font-medium">Imagen (opcional)</label>
                            <input type="file" name="review_image" 
                                   class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent dark:bg-gray-700"
                                   accept="image/*">
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Formatos: JPG, PNG. Máx: 2MB</p>
                        </div>

                        <!-- Botones -->
                        <div class="flex gap-4">
                            <a href="<?= base_url('resenas') ?>" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-3 px-4 rounded-lg text-center transition duration-300">
                                <i class="fas fa-arrow-left mr-2"></i>Cancelar
                            </a>
                            <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition duration-300">
                                <i class="fas fa-paper-plane mr-2"></i>Publicar Reseña
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-primary-900 text-white pt-20 pb-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <span class="text-2xl font-bold">Menu<span class="text-accent-400">Hub</span></span>
                    </div>
                    <p class="text-gray-400">
                        Tu plataforma de confianza para ordenar productos de los mejores locales.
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
                        <li><a href="<?= base_url('locales') ?>" class="text-gray-400 hover:text-accent-400 transition duration-300">Locales</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-6">Juegos</h4>
                    <ul class="space-y-4">
                        <li><a href="<?= base_url('juegos/1') ?>" class="text-gray-400 hover:text-accent-400 transition duration-300">Top 20 <br> Mejores juegos</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-6">Contacto</h4>
                    <ul class="space-y-4">
                        <li>
                            <a href="mailto:menuhoficial@gmail.com" class="text-gray-400 hover:text-accent-400 transition duration-300 flex items-center">
                                <i class="fas fa-envelope mr-2 text-accent-400"></i>menuhoficial@gmail.com
                            </a>
                        </li>
                        <li>
                            <a href="https://wa.me/573006518829" target="_blank" class="text-gray-400 hover:text-accent-400 transition duration-300 flex items-center">
                                <i class="fab fa-whatsapp mr-2 text-green-400"></i>WhatsApp
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-8">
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

    <script>
        // Selección de producto
        document.addEventListener('DOMContentLoaded', function() {
            const productCards = document.querySelectorAll('.product-card');
            const selectedProductId = document.getElementById('selected-product-id');
            const selectedProductDisplay = document.getElementById('selected-product-display');
            const selectedProductName = document.getElementById('selected-product-name');
            const selectedProductPrice = document.getElementById('selected-product-price');
            const selectedProductImage = document.getElementById('selected-product-image');
            const selectedProductIcon = document.getElementById('selected-product-icon');
            const reviewForm = document.getElementById('review-form');

            // Búsqueda de productos
            const productSearch = document.getElementById('product-search');
            const productsList = document.getElementById('products-list');

            productSearch.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const products = productsList.querySelectorAll('.product-card');
                
                products.forEach(product => {
                    const productName = product.dataset.productName.toLowerCase();
                    if (productName.includes(searchTerm)) {
                        product.style.display = 'block';
                    } else {
                        product.style.display = 'none';
                    }
                });
            });

            // Selección de producto
            productCards.forEach(card => {
                card.addEventListener('click', function() {
                    // Remover selección anterior
                    productCards.forEach(c => c.classList.remove('selected'));
                    
                    // Seleccionar producto actual
                    this.classList.add('selected');
                    
                    // Actualizar formulario
                    selectedProductId.value = this.dataset.productId;
                    selectedProductName.textContent = this.dataset.productName;
                    selectedProductPrice.textContent = '$' + parseInt(this.dataset.productPrice).toLocaleString();
                    
                    // Actualizar imagen
                    if (this.dataset.productImage) {
                        selectedProductImage.src = '<?= base_url('uploads/') ?>' + this.dataset.productImage;
                        selectedProductImage.classList.remove('hidden');
                        selectedProductIcon.classList.add('hidden');
                    } else {
                        selectedProductImage.classList.add('hidden');
                        selectedProductIcon.classList.remove('hidden');
                    }
                    
                    // Mostrar producto seleccionado
                    selectedProductDisplay.classList.remove('hidden');
                });
            });

            // Validación del formulario
            reviewForm.addEventListener('submit', function(e) {
                if (!selectedProductId.value) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'warning',
                        title: 'Producto requerido',
                        text: 'Por favor selecciona un producto para reseñar',
                        confirmButtonColor: '#3b82f6'
                    });
                    return false;
                }
            });

            // Cargar contador del carrito
            if (<?= session('logged_in') ? 'true' : 'false' ?>) {
                loadCartCount();
            }
        });

        // Función para cargar contador del carrito
        function loadCartCount() {
            fetch('<?= base_url('carrito/count') ?>', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                const badge = document.getElementById('cart-badge');
                const mobileBadge = document.getElementById('mobile-cart-counter');
                
                if (badge && data.count > 0) {
                    badge.textContent = data.count > 99 ? '99+' : data.count;
                    badge.classList.remove('hidden');
                } else if (badge) {
                    badge.classList.add('hidden');
                }
                
                if (mobileBadge) {
                    mobileBadge.textContent = data.count;
                }
            })
            .catch(error => console.error('Error:', error));
        }
    </script>
</body>
</html>
