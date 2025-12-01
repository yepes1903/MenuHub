<!DOCTYPE html>
<html lang="es">
<head>
    <title>Inicio - MenuHub</title>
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
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <!-- Dark Mode CSS -->
    <link rel="stylesheet" href="<?= base_url('css/dark-mode.css') ?>">
        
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
        
        .product-card {
            transition: all 0.3s ease;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .badge {
            top: 10px;
            right: 10px;
        }
        
        .payment-method {
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        
        .payment-method:hover {
            transform: translateY(-5px);
            border-color: #3b82f6;
            box-shadow: 0 10px 20px rgba(59, 130, 246, 0.1);
        }
        
        .payment-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        /* Estilos para el menú móvil */
        #mobile-menu {
            transition: all 0.3s ease-in-out;
            max-height: 0;
            overflow: hidden;
        }
        
        #mobile-menu.open {
            max-height: 500px;
        }
        
        /* Asegurar que el contenido no quede oculto detrás del navbar fijo */
        .content-start {
            padding-top: 5rem;
        }
    </style>
</head>

<body class="bg-gray-50 dark:bg-gray-900 flex flex-col min-h-screen">
    <!-- Navbar -->
    <nav class="bg-white dark:bg-gray-800 shadow-md fixed w-full z-50">
        <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="#" class="flex items-center space-x-3">
                        <span class="text-xl font-bold text-primary-800 dark:text-white">
                            <?= esc(session('username')) ?>, bienvenid@ a Menu<span class="text-accent-600">Hub</span>
                        </span>
                    </a>
                </div>
                
                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-6 lg:space-x-10">
                    <a href="<?= base_url('quemas') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">
                        Inicio
                        <style>
                            .nav-link[href='<?= base_url('quemas') ?>']::after {
                                width: 100% !important;
                                background-color: #2563eb;
                            }
                        </style>
                    </a>
                    <a href="<?= base_url('productos') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Productos</a>
                    <a href="<?= base_url('locales') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Locales</a>
                    <a href="<?= base_url('resenas') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Reseñas</a>
                    
                    <div class="flex items-center space-x-4">
                        <a href="<?= base_url('logout') ?>"
                            class="px-4 py-2 lg:px-6 lg:py-3 bg-accent-600 text-white rounded-full 
                                 hover:bg-accent-700 transform hover:scale-105 transition duration-300 ease-in-out text-sm lg:text-base">
                            Cerrar sesión
                        </a>
                        <a href="<?= base_url('profile/edit') ?>" class="px-4 py-2 lg:px-6 lg:py-3 rounded-full border-2 border-accent-600 text-accent-600 hover:bg-accent-50 transition-all duration-300 transform hover:scale-105 hover:shadow-xl relative text-sm lg:text-base">
                            Perfil
                            <span id="profile-notification-badge" class="absolute -top-1 -right-1 bg-blue-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center hidden">0</span>
                        </a>
                        <?php if (session('role') === 'tienda'): ?>
                        <a href="<?= base_url('tienda/dashboard') ?>" class="px-4 py-2 lg:px-6 lg:py-3 rounded-full bg-accent-600 text-white hover:bg-accent-700 transition-all duration-300 transform hover:scale-105 hover:shadow-xl text-sm lg:text-base">
                            Volver
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Cart and Mobile Menu Button -->
                <div class="flex items-center">
                    <a href="<?= base_url('carrito') ?>" class="flex items-center justify-center text-accent-600 hover:text-accent-800 relative mr-4" title="Carrito de compras">
                        <i class="fas fa-shopping-cart text-2xl"></i>
                        <span id="cart-badge" class="absolute -top-2.5 -right-2 bg-blue-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center hidden">0</span>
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
        <div id="mobile-menu" class="md:hidden bg-white dark:bg-gray-800 border-t border-gray-200 shadow-lg">
            <div class="px-4 py-4 space-y-4">
                <a href="<?= base_url('quemas') ?>" class="block py-3 text-primary-600 hover:text-primary-800 dark:text-white border-b border-gray-100">Inicio</a>
                <a href="<?= base_url('productos') ?>" class="block py-3 text-primary-600 hover:text-primary-800 dark:text-white border-b border-gray-100">Productos</a>
                <a href="<?= base_url('locales') ?>" class="block py-3 text-primary-600 hover:text-primary-800 dark:text-white border-b border-gray-100">Locales</a>
                <a href="<?= base_url('resenas') ?>" class="block py-3 text-primary-600 hover:text-primary-800 dark:text-white border-b border-gray-100">Reseñas</a>
                
                <div class="space-y-3 pt-2">
                    <a href="<?= base_url('logout') ?>" class="block w-full text-center py-3 bg-accent-600 text-white rounded-lg hover:bg-accent-700 transition-colors">
                        Cerrar Sesión
                    </a>
                    <a href="<?= base_url('profile/edit') ?>" class="block w-full text-center py-3 border-2 border-accent-600 text-accent-600 rounded-lg hover:bg-accent-50 transition-colors">
                        Perfil
                    </a>
                    <?php if (session('role') === 'tienda'): ?>
                    <a href="<?= base_url('tienda/dashboard') ?>" class="block w-full text-center py-3 bg-accent-600 text-white rounded-lg hover:bg-accent-700 transition-colors">
                        Volver al Dashboard
                    </a>
                    <?php endif; ?>
                </div>
                
                <a href="<?= base_url('carrito') ?>" class="flex items-center justify-center text-accent-600 hover:text-accent-800 relative py-3 border-t border-gray-100" title="Carrito de compras">
                    <i class="fas fa-shopping-cart text-xl mr-2"></i> Carrito
                    <span id="mobile-cart-counter" class="ml-2 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs">0</span>
                </a>
            </div>
        </div>
    </nav>
    
    <?php if (session('logged_in') || session('isLoggedIn')): ?>
    <?= view('partials/cart_counter_script') ?>
    <?php endif; ?>

    <?php $pedidoFinalizado = service('request')->getGet('pedido') === 'culminado'; ?>

    <!-- Main Content -->
    <div class="content-wrapper flex-grow">
        <?php if ($pedidoFinalizado): ?>
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 mt-24">
            <div class="rounded-2xl border-2 border-accent-200 bg-gradient-to-r from-accent-50 to-blue-50 dark:border-accent-600 dark:from-accent-900/50 dark:to-blue-900/30 shadow-lg p-6 flex flex-col md:flex-row items-start md:items-center gap-4">
                <div class="flex items-center justify-center w-14 h-14 rounded-2xl bg-white dark:bg-gray-800 text-accent-600">
                    <i class="fas fa-truck text-2xl"></i>
                </div>
                <div class="flex-1 space-y-1">
                    <p class="text-sm uppercase tracking-[0.35em] text-gray-400 dark:text-gray-300">Pedido completado</p>
                    <h3 class="text-2xl font-bold text-primary-800 dark:text-white">Tu pedido ha sido culminado</h3>
                    <p class="text-gray-600 dark:text-gray-300">
                        Gracias por confiar en MenuHub. Tu factura está lista y puedes seguir explorando productos o locales.
                    </p>
                </div>
                <a href="<?= base_url('productos') ?>" 
                   class="px-5 py-3 rounded-full bg-accent-600 hover:bg-accent-700 text-white font-semibold transition-all duration-300 transform hover:-translate-y-0.5 shadow-lg">
                    Ver mas productos
                </a>
            </div>
        </div>
        <?php endif; ?>
        <!-- Productos Section -->
        <section id="products" class="py-16 bg-gray-50 dark:bg-gray-900 content-start">
            <div class="max-w-7xl mt-20 mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-primary-800 dark:text-white mb-4">Algunos de los productos disponibles</h2>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <?php if (!empty($products)): ?>
                        <?php foreach ($products as $product): ?>
                        <div class="product-card bg-white dark:bg-gray-800 rounded-lg overflow-hidden shadow-md relative">
                            
                            <?php if(($product['categoria'] ?? '') == 'Nuevo'): ?>
                            <span class="badge absolute bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full">Nuevo</span>
                            <?php elseif(($product['categoria'] ?? '') == 'Popular'): ?>
                            <span class="badge absolute bg-green-500 text-white text-xs font-bold px-2 py-1 rounded-full">Popular</span>
                            <?php endif; ?>
                            
                            <img src="<?= base_url('uploads/' . esc($product['imagen'] ?? 'default.jpg')) ?>" alt="<?= esc($product['nombre'] ?? 'Producto') ?>" class="w-full h-48 object-cover">
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="text-xl font-bold text-gray-800 dark:text-white"><?= esc($product['nombre'] ?? 'Producto') ?></h3>
                                    <span class="text-lg font-bold text-accent-600">$<?= number_format($product['precio'] ?? 0, 2) ?></span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-500 dark:text-gray-400">Categoría: <?= esc($product['categoria'] ?? 'Sin categoría') ?></span>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-span-full text-center py-12">
                            <i class="fas fa-box text-6xl text-gray-400 mb-4"></i>
                            <h3 class="text-xl font-semibold text-gray-600 dark:text-gray-300 mb-2">No hay productos disponibles</h3>
                            <p class="text-gray-500 dark:text-gray-400">Pronto tendremos más productos para ti.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- Modal Detalle Tienda -->
        <div id="store-modal" class="fixed inset-0 z-50 hidden">
            <div id="store-modal-backdrop" class="absolute inset-0 bg-black bg-opacity-50"></div>
            <div class="relative mx-auto my-10 max-w-2xl w-[92%]">
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl overflow-hidden">
                    <div class="relative bg-blue-500 px-6 py-8 text-white">
                        <div class="flex items-start justify-between">
                            <div class="flex items-center space-x-4">
                                <div class="w-14 h-14 rounded-xl bg-white text-blue-600 flex items-center justify-center">
                                    <i class="fas fa-store text-2xl"></i>
                                </div>
                                <div>
                                    <h3 id="store-modal-nombre" class="text-2xl font-bold">Tienda</h3>
                                    <p class="text-white/80 text-sm">Información detallada</p>
                                </div>
                            </div>
                            <button id="store-modal-close" class="text-white hover:text-accent-100">
                                <i class="fas fa-times text-xl"></i>
                            </button>
                        </div>
                    </div>

                    <div class="px-6 py-6 space-y-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-accent-100 dark:bg-accent-900 text-accent-700 dark:text-accent-200 flex items-center justify-center mr-3">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Dirección</p>
                                    <p id="store-modal-direccion" class="text-sm text-gray-800 dark:text-gray-200">-</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-accent-100 dark:bg-accent-900 text-accent-700 dark:text-accent-200 flex items-center justify-center mr-3">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Teléfono</p>
                                    <p id="store-modal-telefono" class="text-sm text-gray-800 dark:text-gray-200">-</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-accent-100 dark:bg-accent-900 text-accent-700 dark:text-accent-200 flex items-center justify-center mr-3">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Correo</p>
                                    <p id="store-modal-email" class="text-sm text-gray-800 dark:text-gray-200 break-all">-</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-accent-100 dark:bg-accent-900 text-accent-700 dark:text-accent-200 flex items-center justify-center mr-3">
                                    <i class="fas fa-info-circle"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Estado</p>
                                    <p class="text-sm"><span class="px-2 py-0.5 rounded-full bg-blue-100 text-blue-800 text-xs">Activa</span></p>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                            <div class="flex items-center space-x-2 text-xs text-gray-500 dark:text-gray-400">
                                <span class="px-2 py-1 rounded-full bg-accent-50 text-accent-700 dark:bg-accent-900 dark:text-accent-200 border border-accent-100 dark:border-accent-800">Entrega rápida</span>
                                <span class="px-2 py-1 rounded-full bg-indigo-50 text-indigo-700 dark:bg-indigo-900 dark:text-indigo-200 border border-indigo-100 dark:border-indigo-800">Confiable</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <a id="store-modal-ver-productos" href="#" class="">
                                </a>
                                <a id="store-modal-whatsapp" href="#" target="_blank" class="inline-flex items-center px-3 py-2 rounded-lg bg-blue-500 text-white hover:bg-blue-600 transition-colors text-sm">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                                <button id="store-modal-cerrar" class="inline-flex items-center px-4 py-2 rounded-lg bg-gray-200 text-gray-700 hover:bg-gray-300 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600 text-sm">
                                    Cerrar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Para centrado vertical en móviles -->
            <div class="h-8"></div>
        </div>

        <!-- Sección de Categorías -->
        <section id="categories" class="py-16 bg-white dark:bg-gray-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-primary-800 dark:text-white mb-4">Nuestras Categorías</h2>
                    <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
                        Explora nuestros productos organizados por categorías para encontrar exactamente lo que necesitas.
                    </p>
                </div>
                
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
                    <?php
                    // Normalizar nombres, eliminar vacíos/duplicados y garantizar 6 elementos
                    $categoryNames = [];
                    foreach (($categorias ?? []) as $cat) {
                        $name = isset($cat['categoria']) ? trim((string) $cat['categoria']) : '';
                        if ($name !== '') {
                            $categoryNames[] = $name;
                        }
                    }
                    // Unicos (case-insensitive)
                    $uniqueNames = [];
                    foreach ($categoryNames as $n) {
                        $found = false;
                        foreach ($uniqueNames as $u) {
                            if (mb_strtolower($u) === mb_strtolower($n)) { $found = true; break; }
                        }
                        if (!$found) { $uniqueNames[] = $n; }
                    }
                    // Relleno por defecto para llegar a 6
                    $defaults = ['Lácteos','Carnes','Frutas','Verduras','Panadería','Bebidas','Snacks','Congelados','Limpieza','Cuidado personal'];
                    foreach ($defaults as $def) {
                        if (count($uniqueNames) >= 6) { break; }
                        $exists = false;
                        foreach ($uniqueNames as $u) { if (mb_strtolower($u) === mb_strtolower($def)) { $exists = true; break; } }
                        if (!$exists) { $uniqueNames[] = $def; }
                    }
                    // Limitar a 6
                    $uniqueNames = array_slice($uniqueNames, 0, 6);
                    ?>

                    <?php if (!empty($uniqueNames)): ?>
                        <?php foreach ($uniqueNames as $name): ?>
                            <a href="<?= base_url('productos?categoria=' . urlencode($name)) ?>" 
                               class="category-card bg-gray-50 dark:bg-gray-700 rounded-xl p-6 text-center hover:shadow-lg transition-all duration-300 transform hover:scale-105">
                                <div class="w-16 h-16 mx-auto mb-4 bg-accent-100 dark:bg-accent-900 rounded-full flex items-center justify-center">
                                    <?php
                                    $icon = 'fas fa-tags';
                                    switch (mb_strtolower($name)) {
                                        case 'lácteos':
                                        case 'lacteos':
                                            $icon = 'fas fa-cheese';
                                            break;
                                        case 'carnes':
                                            $icon = 'fas fa-drumstick-bite';
                                            break;
                                        case 'frutas':
                                            $icon = 'fas fa-apple-alt';
                                            break;
                                        case 'verduras':
                                            $icon = 'fas fa-carrot';
                                            break;
                                        case 'panadería':
                                        case 'panaderia':
                                            $icon = 'fas fa-bread-slice';
                                            break;
                                        case 'bebidas':
                                            $icon = 'fas fa-wine-bottle';
                                            break;
                                        case 'snacks':
                                            $icon = 'fas fa-cookie-bite';
                                            break;
                                        case 'postres':
                                            $icon = 'fas fa-ice-cream';
                                            break;
                                        case 'congelados':
                                            $icon = 'fas fa-snowflake';
                                            break;
                                        case 'limpieza':
                                            $icon = 'fas fa-broom';
                                            break;
                                        case 'productos de aseo':
                                        case 'aseo':
                                            $icon = 'fas fa-soap';
                                            break;
                                        case 'salud y bienestar':
                                            $icon = 'fas fa-spa';
                                            break;
                                        case 'cuidado personal':
                                            $icon = 'fas fa-user';
                                            break;
                                    }
                                    ?>
                                    <i class="<?= $icon ?> text-accent-600 dark:text-accent-400 text-2xl"></i>
                                </div>
                                <h3 class="text-sm font-semibold text-gray-800 dark:text-white"><?= esc($name) ?></h3>
                            </a>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-span-full text-center py-12">
                            <i class="fas fa-tags text-6xl text-gray-400 mb-4"></i>
                            <h3 class="text-xl font-semibold text-gray-600 dark:text-gray-300 mb-2">No hay categorías disponibles</h3>
                            <p class="text-gray-500 dark:text-gray-400">Pronto tendremos más categorías para ti.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- Métodos de Pago Section -->
        <section id="payment-methods" class="py-16 bg-white dark:bg-gray-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-primary-800 dark:text-white mb-4">Método de Pago</h2>
                    <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
                        Pago seguro y confiable con tarjeta de crédito o débito.
                    </p>
                </div>
                
                <div class="flex justify-center">
                    <div class="max-w-md w-full">
                        <!-- Tarjeta de Crédito/Débito -->
                        <div class="payment-method bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900 dark:to-blue-800 rounded-xl p-8 text-center border-2 border-blue-200 dark:border-blue-700">
                            <div class="payment-icon text-blue-600 dark:text-blue-400 mb-6">
                                <i class="fas fa-credit-card text-6xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">Pago con Tarjeta</h3>
                            <p class="text-gray-600 dark:text-gray-300 mb-6">
                                Aceptamos todas las tarjetas principales de crédito y débito
                            </p>
                            
                            <!-- Logos de tarjetas -->
                            <div class="flex justify-center space-x-4 mb-6">
                                <div class="bg-white dark:bg-gray-700 rounded-lg p-3 shadow-sm">
                                    <i class="fab fa-cc-visa text-2xl text-blue-600"></i>
                                </div>
                                <div class="bg-white dark:bg-gray-700 rounded-lg p-3 shadow-sm">
                                    <i class="fab fa-cc-mastercard text-2xl text-red-600"></i>
                                </div>
                                <div class="bg-white dark:bg-gray-700 rounded-lg p-3 shadow-sm">
                                    <i class="fab fa-cc-amex text-2xl text-blue-500"></i>
                                </div>
                            </div>
                            
                            <!-- Características de seguridad -->
                            <div class="space-y-2 text-sm text-gray-600 dark:text-gray-300">
                                <div class="flex items-center justify-center">
                                    <i class="fas fa-shield-alt text-green-500 mr-2"></i>
                                    <span>Pago 100% seguro</span>
                                </div>
                                <div class="flex items-center justify-center">
                                    <i class="fas fa-lock text-green-500 mr-2"></i>
                                    <span>Datos encriptados</span>
                                </div>
                                <div class="flex items-center justify-center">
                                    <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                    <span>Transacciones verificadas</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Sección de Tiendas Destacadas -->
        <section id="featured-stores" class="py-20 bg-gradient-to-b from-gray-50 to-white dark:from-gray-900 dark:to-gray-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-14">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-accent-100 text-accent-700 dark:bg-accent-900 dark:text-accent-200 mb-3">Destacadas</span>
                    <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight text-primary-800 dark:text-white mb-3">Nuestras Tiendas Destacadas</h2>
                    <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">Descubre tiendas increíbles y productos únicos cerca de ti.</p>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 xl:grid-cols-3 gap-8">
                    <?php if (!empty($tiendas)): ?>
                        <?php foreach ($tiendas as $tienda): ?>
                        <div class="group relative rounded-2xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700" data-aos="fade-up">
                            <div class="relative h-44 bg-blue-500">
                                <div class="absolute top-4 left-4 flex items-center space-x-2">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white text-blue-700">
                                        <i class="fas fa-star mr-1"></i> Top
                                    </span>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-500 text-white">
                                        Activa
                                    </span>
                                </div>
                                <div class="absolute inset-0 flex flex-col items-center justify-center text-white">
                                    <div class="w-16 h-16 rounded-xl bg-white flex items-center justify-center mb-2 group-hover:scale-110 transition-transform text-blue-600">
                                        <i class="fas fa-store text-2xl"></i>
                                    </div>
                                    <h3 class="text-xl font-bold text-center px-4 leading-snug">
                                        <?= esc($tienda['tienda_nombre'] ?? 'Tienda') ?>
                                    </h3>
                                </div>
                            </div>
                            
                            <div class="p-6">
                                <div class="flex items-start space-x-3 mb-3">
                                    <div class="flex-shrink-0 w-10 h-10 rounded-full bg-accent-100 dark:bg-accent-900 text-accent-700 dark:text-accent-200 flex items-center justify-center font-bold">
                                        <?php $ini = mb_strtoupper(mb_substr(($tienda['tienda_nombre'] ?? 'Tienda'), 0, 1)); echo esc($ini); ?>
                                    </div>
                                    <div>
                                        <div class="flex items-center space-x-2">
                                            <span class="text-sm text-gray-500 dark:text-gray-400">Calificación</span>
                                            <?php 
                                                $avg = (float) ($tienda['avg_rating'] ?? 0);
                                                $full = floor($avg);
                                                $half = ($avg - $full) >= 0.5 ? 1 : 0;
                                                $empty = 5 - $full - $half;
                                            ?>
                                            <div class="flex items-center text-blue-400">
                                                <?php for ($i = 0; $i < $full; $i++): ?>
                                                    <i class="fas fa-star"></i>
                                                <?php endfor; ?>
                                                <?php if ($half): ?>
                                                    <i class="fas fa-star-half-alt"></i>
                                                <?php endif; ?>
                                                <?php for ($i = 0; $i < $empty; $i++): ?>
                                                    <i class="far fa-star"></i>
                                                <?php endfor; ?>
                                                <span class="ml-2 text-xs text-gray-500 dark:text-gray-400">(<?= number_format($avg, 1) ?><?= isset($tienda['total_reviews']) ? ' · ' . (int)$tienda['total_reviews'] : '' ?>)</span>
                                            </div>
                                        </div>
                                        <p class="text-sm text-gray-600 dark:text-gray-300 line-clamp-2"><?= esc($tienda['direccion'] ?? 'Dirección no disponible') ?></p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-y-3 gap-x-2 text-sm text-gray-600 dark:text-gray-300 mb-5">
                                    <div class="inline-flex items-center"><i class="fas fa-phone text-accent-600 mr-2"></i> <?= esc($tienda['telefono'] ?? 'No disponible') ?></div>
                                    <div class="inline-flex items-center -ml-12"><i class="fas fa-envelope text-accent-600 mr-2"></i> <?= esc($tienda['email'] ?? 'No disponible') ?></div>
                                </div>

                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-2">
                                        <span class="px-2.5 py-1 rounded-full text-xs bg-accent-50 text-accent-700 dark:bg-accent-900 dark:text-accent-200 border border-accent-100 dark:border-accent-800">Entrega rápida</span>
                                        <span class="px-2.5 py-1 rounded-full text-xs bg-accent-50 text-accent-700 dark:bg-accent-900 dark:text-accent-200 border border-accent-100 dark:border-accent-800">Confiable</span>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <a href="#" 
                                           class="btn-ver-tienda inline-flex items-center px-4 py-2 rounded-lg bg-accent-600 text-white hover:bg-accent-700 transition-colors text-sm"
                                           data-id="<?= esc($tienda['id'] ?? '') ?>"
                                           data-nombre="<?= esc($tienda['tienda_nombre'] ?? 'Tienda') ?>"
                                           data-direccion="<?= esc($tienda['direccion'] ?? 'Dirección no disponible') ?>"
                                           data-telefono="<?= esc($tienda['telefono'] ?? 'No disponible') ?>"
                                           data-email="<?= esc($tienda['email'] ?? 'No disponible') ?>">
                                            Ver
                                        </a>
                                        <?php if (!empty($tienda['telefono'])): ?>
                                        <a href="<?= 'https://wa.me/' . preg_replace('/\D+/', '', ($tienda['telefono'] ?? '')) ?>" target="_blank" class="inline-flex items-center px-3 py-2 rounded-lg bg-blue-500 text-white hover:bg-blue-600 transition-colors text-sm">
                                            <i class="fab fa-whatsapp"></i>
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-span-full text-center py-12">
                            <i class="fas fa-store text-6xl text-gray-400 mb-4"></i>
                            <h3 class="text-xl font-semibold text-gray-600 dark:text-gray-300 mb-2">No hay tiendas disponibles</h3>
                            <p class="text-gray-500 dark:text-gray-400">Pronto tendremos más tiendas para ti.</p>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="text-center mt-10">
                    <a href="<?= base_url('locales') ?>" 
                       class="inline-flex items-center px-6 py-3 rounded-xl bg-blue-500 text-white hover:bg-blue-700 transition-colors">
                        <i class="fas fa-store mr-2"></i>
                        Ver todas las tiendas
                    </a>
                </div>
            </div>
        </section>

        <!-- Sección "Cómo Comprar" -->
        <section id="how-to-buy" class="py-16 bg-gray-50 dark:bg-gray-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-primary-800 dark:text-white mb-4">Cómo Comprar en MenuHub</h2>
                    <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
                        Solo necesitas 3 pasos para recibir tus productos favoritos.
                    </p>
                    <div class="mt-4 flex justify-center space-x-2">
          <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">Pago seguro</span>
          <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">Envío garantizado</span>
            </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Paso 1 -->
                    <div class="step-card bg-white dark:bg-gray-700 rounded-xl p-8 text-center hover:shadow-lg transition-all duration-300">
                        <div class="step-icon bg-accent-100 dark:bg-accent-900 w-20 h-20 mx-auto rounded-full flex items-center justify-center mb-6">
                            <i class="fas fa-search text-accent-600 dark:text-accent-400 text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-2">1. Elige</h3>
                        <p class="text-gray-600 dark:text-gray-300">
                            Explora nuestro catálogo y selecciona tus productos favoritos.
                        </p>
                    </div>
                    
                    <!-- Paso 2 -->
                    <div class="step-card bg-white dark:bg-gray-700 rounded-xl p-8 text-center hover:shadow-lg transition-all duration-300">
                        <div class="step-icon bg-accent-100 dark:bg-accent-900 w-20 h-20 mx-auto rounded-full flex items-center justify-center mb-6">
                            <i class="fas fa-shopping-cart text-accent-600 dark:text-accent-400 text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-2">2. Añade</h3>
                        <p class="text-gray-600 dark:text-gray-300">
                            Agrega los productos a tu carrito y revisa tu pedido.
                        </p>
                    </div>
                    
                    <!-- Paso 3 -->
                    <div class="step-card bg-white dark:bg-gray-700 rounded-xl p-8 text-center hover:shadow-lg transition-all duration-300">
                        <div class="step-icon bg-accent-100 dark:bg-accent-900 w-20 h-20 mx-auto rounded-full flex items-center justify-center mb-6">
                            <i class="fas fa-truck text-accent-600 dark:text-accent-400 text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-2">3. Recibe</h3>
                        <p class="text-gray-600 dark:text-gray-300">
                            ¡Listo! Tu pedido estara en el tiempo estimado de entrega o de recogida.
                        </p>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Sección de Categorías Mejorada para Supermercado -->
        <section class="py-16 mt-16 mb-32 bg-gradient-to-br from-accent-600 to-accent-800" id="juegos">
          <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
          
            <div class="text-center mb-16">
              <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
                <i class="fas fa-gamepad mr-3"></i> ¿Te gustan los juegos?
              </h2>
              <p class="text-xl text-accent-100 max-w-2xl mx-auto">
                Diviértete con nuestros juegos exclusivos mientras decides que comprar
              </p>
            </div>


            <div class="flex justify-center">
              <div class="w-full max-w-sm">
                <a href="<?= base_url('juegos/1') ?>" 
                   class="game-card bg-white/10 backdrop-blur-sm rounded-xl p-8 text-center border-2 border-white/20 hover:border-white/40 transition-all duration-300 transform hover:scale-[1.05] hover:shadow-2xl overflow-hidden relative group block">
                  
                  
                  <div class="w-24 h-24 mx-auto mb-6 bg-white/15 rounded-full flex items-center justify-center text-white text-4xl group-hover:bg-white/20 transition-all duration-300">
                    <i class="fas fa-puzzle-piece"></i>
                  </div>
               
                  <h3 class="text-2xl font-bold text-white mb-3 group-hover:text-accent-100 transition-colors duration-300">
                    20 Juegos
                  </h3>
                  
                
                  <p class="text-accent-100 text-base mb-6 leading-relaxed">
                    Pon a prueba tu memoria y tu habilidad para divertirte con estos divertidos juegos.
                  </p>
                  
                 
                  <div class="inline-flex items-center justify-center w-full py-3 px-6 bg-white/20 hover:bg-white/30 rounded-lg text-white font-semibold transition-all duration-300 group-hover:shadow-lg">
                    <i class="fas fa-play mr-2"></i>
                    ¡Jugar Ahora!
                  </div>
                  
                  
                  <div class="absolute inset-0 bg-white/0 group-hover:bg-white/5 transition-all duration-300 rounded-xl"></div>
                </a>
              </div>
            </div>
          </div>
        </section>
    </div>

    <!-- Enhanced Footer -->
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

<style>
 
  .category-card {
    position: relative;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }
  
  .category-card:hover {
    transform: translateY(-5px);
  }
  
  .ribbon {
    position: absolute;
    right: -5px; top: -5px;
    z-index: 1;
    overflow: hidden;
    width: 75px; height: 75px;
    text-align: right;
  }
  
  .ribbon span {
    font-size: 10px;
    font-weight: bold;
    color: #FFF;
    text-transform: uppercase;
    text-align: center;
    line-height: 20px;
    transform: rotate(45deg);
    -webkit-transform: rotate(45deg);
    width: 100px;
    display: block;
    background: #F44336;
    box-shadow: 0 3px 10px -5px rgba(0, 0, 0, 1);
    position: absolute;
    top: 19px; right: -21px;
  }
  
  .ribbon span::before {
    content: "";
    position: absolute; left: 0px; top: 100%;
    z-index: -1;
    border-left: 3px solid #D32F2F;
    border-right: 3px solid transparent;
    border-bottom: 3px solid transparent;
    border-top: 3px solid #D32F2F;
  }
  
  .ribbon span::after {
    content: "";
    position: absolute; right: 0px; top: 100%;
    z-index: -1;
    border-left: 3px solid transparent;
    border-right: 3px solid #D32F2F;
    border-bottom: 3px solid transparent;
    border-top: 3px solid #D32F2F;
  }
</style>

<script>
  // Efecto hover para móviles
  document.querySelectorAll('.category-card').forEach(card => {
    card.addEventListener('touchstart', function() {
      this.classList.add('hover:shadow-md', 'hover:border-accent-300');
    });
  });
</script>

     
    <?php if (session()->getFlashdata('success')): ?>
<style>
  .swal2-confirm {
    border-radius: 9999px !important;
    padding: 0.75rem 1.5rem !important;
    font-weight: 600;
    font-size: 1rem;
  }
</style>

<script>
Swal.fire({
  title: '¡Bienvenido!',
  text: 'Nos alegra tenerte en nuestra pagina.',
  icon: 'success',
  background: '#FFFFFF',
  color: '#1e3a8a',
  iconColor: '#2563eb',
  confirmButtonText: 'Explorar',
  confirmButtonColor: '#2563eb',
  customClass: {
    popup: 'rounded-xl shadow-lg border border-blue-200',
    confirmButton: 'swal2-confirm'
  },
  showClass: {
    popup: 'animate__animated animate__fadeInDown'
  },
  hideClass: {
    popup: 'animate__animated animate__fadeOutUp'
  }
});
</script>
<?php endif; ?>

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
});
</script>

    <script>
        // Mobile menu toggle
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            
            if (mobileMenuButton && mobileMenu) {
                mobileMenuButton.addEventListener('click', () => {
                    mobileMenu.classList.toggle('open');
                    mobileMenu.classList.toggle('hidden');
                    
                    // Cambiar ícono del botón
                    const icon = mobileMenuButton.querySelector('i');
                    if (mobileMenu.classList.contains('open')) {
                        icon.classList.remove('fa-bars');
                        icon.classList.add('fa-times');
                    } else {
                        icon.classList.remove('fa-times');
                        icon.classList.add('fa-bars');
                    }
                });
                
                // Cerrar menú al hacer clic en un enlace
                const mobileLinks = mobileMenu.querySelectorAll('a');
                mobileLinks.forEach(link => {
                    link.addEventListener('click', () => {
                        mobileMenu.classList.remove('open');
                        mobileMenu.classList.add('hidden');
                        const icon = mobileMenuButton.querySelector('i');
                        icon.classList.remove('fa-times');
                        icon.classList.add('fa-bars');
                    });
                });
            }
            
            // Initialize AOS animation library
            if (typeof AOS !== 'undefined') {
                AOS.init({
                    duration: 800,
                    easing: 'ease-in-out',
                    once: true
                });
            }
        });

        // Modal Tienda - Abrir y Poblar
        const modal = document.getElementById('store-modal');
        const backdrop = document.getElementById('store-modal-backdrop');
        const btnCerrar = document.getElementById('store-modal-cerrar');
        const btnCloseIcon = document.getElementById('store-modal-close');
        const elNombre = document.getElementById('store-modal-nombre');
        const elDir = document.getElementById('store-modal-direccion');
        const elTel = document.getElementById('store-modal-telefono');
        const elMail = document.getElementById('store-modal-email');
        const btnVerProductos = document.getElementById('store-modal-ver-productos');
        const btnWhatsapp = document.getElementById('store-modal-whatsapp');

        function openStoreModal(data) {
            elNombre.textContent = data.nombre || 'Tienda';
            elDir.textContent = data.direccion || 'Dirección no disponible';
            elTel.textContent = data.telefono || 'No disponible';
            elMail.textContent = data.email || 'No disponible';

            const tiendaId = data.id || '';
            btnVerProductos.setAttribute('href', `<?= base_url('productos?tienda=') ?>${tiendaId}`);

            const telNum = (data.telefono || '').replace(/\D+/g, '');
            if (telNum) {
                btnWhatsapp.classList.remove('hidden');
                btnWhatsapp.setAttribute('href', `https://wa.me/${telNum}`);
            } else {
                btnWhatsapp.classList.add('hidden');
                btnWhatsapp.setAttribute('href', '#');
            }

            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        function closeStoreModal() {
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        document.querySelectorAll('.btn-ver-tienda').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const data = {
                    id: btn.getAttribute('data-id'),
                    nombre: btn.getAttribute('data-nombre'),
                    direccion: btn.getAttribute('data-direccion'),
                    telefono: btn.getAttribute('data-telefono'),
                    email: btn.getAttribute('data-email')
                };
                openStoreModal(data);
            });
        });

        [backdrop, btnCerrar, btnCloseIcon].forEach(el => {
            if (el) el.addEventListener('click', closeStoreModal);
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeStoreModal();
            }
        });

        // Cargar contador de notificaciones no leídas
        async function loadNotificationCount() {
            try {
                const response = await fetch('<?= base_url('user/notifications') ?>?offset=0&limit=1', {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                
                if (response.ok) {
                    const data = await response.json();
                    const badge = document.getElementById('profile-notification-badge');
                    
                    if (badge && data.unread_count > 0) {
                        badge.textContent = data.unread_count > 99 ? '99+' : data.unread_count;
                        badge.classList.remove('hidden');
                    } else if (badge) {
                        badge.classList.add('hidden');
                    }
                }
            } catch (error) {
                console.log('No se pudieron cargar las notificaciones');
            }
        }

        // Cargar contador al cargar la página
        if (<?= session('logged_in') ? 'true' : 'false' ?>) {
            loadNotificationCount();
            loadCartCount();
            cargarContadorFavoritos();
            // Actualizar cada 30 segundos
            setInterval(loadNotificationCount, 30000);
            setInterval(loadCartCount, 10000); // Actualizar carrito cada 10 segundos
            setInterval(cargarContadorFavoritos, 15000); // Actualizar favoritos cada 15 segundos
        }

        // Cargar contador de productos en el carrito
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

        // Cargar contador de favoritos
        async function cargarContadorFavoritos() {
            try {
                const response = await fetch('<?= base_url('favorites/count') ?>', {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                
                if (response.ok) {
                    const data = await response.json();
                    const favoritesCount = document.getElementById('favorites-count');
                    
                    if (favoritesCount && data.count > 0) {
                        favoritesCount.textContent = data.count > 99 ? '99+' : data.count;
                        favoritesCount.classList.remove('hidden');
                    } else if (favoritesCount) {
                        favoritesCount.classList.add('hidden');
                    }
                }
            } catch (error) {
                console.log('No se pudo cargar el contador de favoritos');
            }
        }

        // Función para alternar favoritos
        async function toggleFavorite(productId) {
            try {
                const response = await fetch('<?= base_url('favorites/toggle') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ product_id: productId })
                });

                const data = await response.json();
                
                if (data.success) {
                    // Actualizar el botón visualmente
                    updateFavoriteButton(productId, data.is_favorite);
                    
                    // Actualizar contador
                    cargarContadorFavoritos();
                    
                    // Mostrar mensaje
                    Swal.fire({
                        title: data.is_favorite ? '¡Agregado a favoritos!' : 'Eliminado de favoritos',
                        text: data.message,
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    });
                } else {
                    Swal.fire({
                        title: 'Error',
                        text: data.message || 'Ocurrió un error',
                        icon: 'error'
                    });
                }
            } catch (error) {
                console.error('Error:', error);
                Swal.fire({
                    title: 'Error',
                    text: 'No se pudo procesar la solicitud',
                    icon: 'error'
                });
            }
        }

        // Función para actualizar el botón de favoritos
        function updateFavoriteButton(productId, isFavorite) {
            const button = document.querySelector(`[data-product-id="${productId}"]`);
            if (button) {
                const icon = button.querySelector('i');
                if (isFavorite) {
                    icon.classList.remove('text-gray-400');
                    icon.classList.add('text-red-500');
                } else {
                    icon.classList.remove('text-red-500');
                    icon.classList.add('text-gray-400');
                }
            }
        }

        // Inicializar favoritos desde PHP
        let favoriteIds = <?= json_encode($favoriteIds ?? []) ?>;

        // Event listeners para botones de favoritos
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.favorite-btn').forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const productId = this.getAttribute('data-product-id');
                    toggleFavorite(productId);
                });
            });
        });
    </script>
    
    <!-- Interacción con la lista de locales -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Interacción con la lista de locales
            document.querySelectorAll('#local-list li').forEach((item, index) => {
                item.addEventListener('click', function() {
                    // Remover clase activa de todos los elementos
                    document.querySelectorAll('#local-list li').forEach(li => {
                        li.classList.remove('bg-accent-100', 'border-accent-300');
                        li.classList.add('hover:bg-gray-100', 'dark:hover:bg-gray-600');
                    });
                    
                    // Agregar clase activa al elemento clickeado
                    this.classList.add('bg-accent-100', 'border-accent-300');
                    this.classList.remove('hover:bg-gray-100', 'dark:hover:bg-gray-600');
                    
                    // Mostrar información del local seleccionado
                    const localInfo = [
                        {
                            title: 'MenuHub Centro',
                            address: 'Cra 7 # 12-34, Centro',
                            status: 'Principal',
                            statusColor: 'bg-blue-100 text-blue-800'
                        },
                        {
                            title: 'MenuHub Norte',
                            address: 'Av. 45 # 110-20, Norte',
                            status: 'Abierto',
                            statusColor: 'bg-green-100 text-green-800'
                        },
                        {
                            title: 'MenuHub Sur',
                            address: 'Cl. 30 # 50-15, Sur',
                            status: 'Alta demanda',
                            statusColor: 'bg-yellow-100 text-yellow-800'
                        }
                    ];
                    
                    const selectedLocal = localInfo[index];
                    
                    // Mostrar información en el área del mapa
                    const mapElement = document.getElementById('map');
                    mapElement.innerHTML = `
                        <div class="text-center p-8">
                            <i class="fas fa-map-marked-alt text-6xl text-accent-600 mb-4"></i>
                            <h3 class="text-2xl font-bold text-gray-800 dark:text-white mb-2">${selectedLocal.title}</h3>
                            <p class="text-gray-600 dark:text-gray-300 mb-4">${selectedLocal.address}</p>
                            <span class="inline-block text-xs ${selectedLocal.statusColor} px-3 py-1 rounded-full mb-6">${selectedLocal.status}</span>
                            
                            <div class="bg-white dark:bg-gray-700 rounded-lg p-6 shadow-sm border border-gray-200 dark:border-gray-600 max-w-md mx-auto">
                                <h4 class="font-bold text-gray-800 dark:text-white mb-3">Información del Local</h4>
                                <div class="space-y-2 text-sm text-gray-600 dark:text-gray-300">
                                    <p><i class="fas fa-clock mr-2"></i> Horario: 8:00 AM - 10:00 PM</p>
                                    <p><i class="fas fa-phone mr-2"></i> Teléfono: +57 300 651 8829</p>
                                    <p><i class="fas fa-envelope mr-2"></i> Email: info@menuhub.com</p>
                                </div>
                            </div>
                            
                            <div class="mt-6 space-x-4">
                                <a href="https://wa.me/573006518829" target="_blank" class="inline-flex items-center px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                                    <i class="fab fa-whatsapp mr-2"></i>
                                    WhatsApp
                                </a>
                                <a href="tel:+573006518829" class="inline-flex items-center px-6 py-3 bg-accent-600 text-white rounded-lg hover:bg-accent-700 transition-colors">
                                    <i class="fas fa-phone mr-2"></i>
                                    Llamar
                                </a>
                            </div>
                        </div>
                    `;
                });
            });
        });
    </script>
    
    <!-- Dark Mode Script -->
    <script src="<?= base_url('js/dark-mode-simple.js') ?>"></script>
</body>
</html>