<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reseñas - MenuHub</title>
    <link rel="icon" type="image/png" href="<?= base_url('images/Menu.png') ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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
        
        /* Estilos para el menú móvil - CORREGIDOS */
        #mobile-menu {
            transition: all 0.3s ease-in-out;
            max-height: 0;
            overflow: hidden;
            opacity: 0;
        }
        
        #mobile-menu.open {
            max-height: 500px;
            opacity: 1;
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
        .nav-link::after { content: ''; position: absolute; width: 0; height: 2px; bottom: -4px; left: 0; background-color: #2563eb; transition: width 0.3s ease; }
        .nav-link:hover::after { width: 100%; }
        .btn-comprar { transition: all 0.3s ease; }
        .btn-comprar:hover { transform: translateY(-2px); box-shadow: 0 4px 6px rgba(37, 99, 235, 0.2); }
    </style>

</head>
<body class="bg-gray-50 flex flex-col min-h-screen">
    <!-- Navbar -->
    <nav class="bg-white dark:bg-gray-800 shadow-md fixed w-full z-50">
        <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="#" class="flex items-center space-x-3">
                        <span class="text-xl font-bold text-primary-800 dark:text-white">
                            Reseñas - Menu<span class="text-accent-600">Hub</span>
                        </span>
                    </a>
                </div>
                
                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-6 lg:space-x-8">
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
                    
                    <div class="flex items-center space-x-4">
                        <a href="<?= base_url('quemas') ?>" class="px-4 py-2 lg:px-6 lg:py-3 rounded-full bg-accent-600 text-white hover:bg-accent-700 transition-all duration-300 transform hover:scale-105 hover:shadow-xl text-sm lg:text-base">Volver</a>
                        <a href="<?= base_url('profile/edit') ?>" class="px-4 py-2 lg:px-6 lg:py-3 rounded-full border-2 border-accent-600 text-accent-600 hover:bg-accent-50 transition-all duration-300 transform hover:scale-105 hover:shadow-xl relative text-sm lg:text-base">
                            Perfil
                            <span id="profile-notification-badge" class="absolute -top-1 -right-1 bg-blue-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center hidden">0</span>
                        </a>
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
        
        <!-- Mobile Menu - CORREGIDO -->
        <div id="mobile-menu" class="md:hidden bg-white dark:bg-gray-800 border-t border-gray-200 shadow-lg">
            <div class="px-4 py-4 space-y-4">
                <a href="<?= base_url('quemas') ?>" class="block py-3 text-primary-600 hover:text-primary-800 dark:text-white border-b border-gray-100">Inicio</a>
                <a href="<?= base_url('productos') ?>" class="block py-3 text-primary-600 hover:text-primary-800 dark:text-white border-b border-gray-100">Productos</a>
                <a href="<?= base_url('locales') ?>" class="block py-3 text-primary-600 hover:text-primary-800 dark:text-white border-b border-gray-100">Locales</a>
                <a href="<?= base_url('resenas') ?>" class="block py-3 text-primary-600 hover:text-primary-800 dark:text-white border-b border-gray-100">Reseñas</a>
              
            
            </div>
        </div>
    </nav>
    
    <?php if (session('logged_in') || session('isLoggedIn')): ?>
    <?= view('partials/cart_counter_script') ?>
    <?php endif; ?>

    <!-- Main Content -->
    <div class="content-wrapper flex-grow">
        <!-- Sección de Reseñas -->
        <section class="py-20 bg-gray-50 content-start">
            <div class="max-w-7xl mx-auto mt-20 px-4 sm:px-6 lg:px-8">
                <!-- Encabezado -->
                <div class="text-center mb-16">
                    <h2 class="text-3xl font-bold text-gray-800 mb-4">Reseñas de Nuestros Clientes</h2>
                    <p class="text-lg text-gray-600 max-w-2xl mx-auto mb-6">
                        Descubre las experiencias de quienes ya disfrutan de nuestros productos y locales
                    </p>
                    
                    <!-- Filtros de tipo de reseña -->
                    <div class="flex justify-center space-x-4 mb-8">
                        <?php 
                        $tiendaParam = $current_tienda_id ? '&tienda_id=' . $current_tienda_id : '';
                        ?>
                        <a href="<?= base_url('resenas?type=all' . $tiendaParam) ?>" 
                           class="px-6 py-3 rounded-lg transition duration-300 <?= ($current_type ?? 'all') === 'all' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' ?>">
                            <i class="fas fa-list mr-2"></i>Todas las Reseñas
                        </a>
                        <a href="<?= base_url('resenas?type=productos' . $tiendaParam) ?>" 
                           class="px-6 py-3 rounded-lg transition duration-300 <?= ($current_type ?? 'all') === 'productos' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-900 hover:bg-gray-300' ?>">
                            <i class="fas fa-box mr-2"></i>Productos
                        </a>
                        <a href="<?= base_url('resenas?type=tiendas' . $tiendaParam) ?>" 
                           class="px-6 py-3 rounded-lg transition duration-300 <?= ($current_type ?? 'all') === 'tiendas' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-900 hover:bg-gray-300' ?>">
                            <i class="fas fa-store mr-2"></i>Locales
                        </a>
                    </div>

                    <!-- Filtro de tienda específica -->
                    <?php if (!empty($tiendas) && is_array($tiendas)): ?>
                    <div class="flex justify-center mb-8">
                        <div class="bg-white rounded-lg shadow-md p-4 w-full max-w-md">
                            <label for="tienda-filter" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-filter mr-2"></i>Filtrar por Local Específico
                            </label>
                            <select id="tienda-filter" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300">
                                <option value="">-- Seleccionar Local --</option>
                                <?php foreach ($tiendas as $tienda): ?>
                                    <option value="<?= $tienda['id'] ?>" <?= ($current_tienda_id ?? '') == $tienda['id'] ? 'selected' : '' ?>>
                                        <?= esc($tienda['tienda_nombre']) ?> - <?= esc($tienda['categoria']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if ($current_tienda_id): ?>
                                <div class="mt-2 flex items-center justify-between">
                                    <span class="text-sm text-blue-600">
                                        <i class="fas fa-info-circle mr-1"></i>
                                        Mostrando reseñas de: <strong><?= esc($tiendas[array_search($current_tienda_id, array_column($tiendas, 'id'))]['tienda_nombre'] ?? 'Local') ?></strong>
                                    </span>
                                    <a href="<?= base_url('resenas?type=' . ($current_type ?? 'all')) ?>" 
                                       class="text-xs text-red-600 hover:text-red-800 transition duration-300">
                                        <i class="fas fa-times mr-1"></i>Limpiar filtro
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Botones para crear reseñas -->
                    <div class="flex justify-center space-x-4">
                        <a href="<?= base_url('resenas/crear-producto') ?>" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-300 transform hover:scale-105">
                            <i class="fas fa-box mr-2"></i>Reseñar Producto
                        </a>
                        <a href="<?= base_url('resenas/crear-local') ?>" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-300 transform hover:scale-105">
                            <i class="fas fa-store mr-2"></i>Reseñar Local
                        </a>
                    </div>
                </div>

                <!-- Mensajes de éxito/error -->
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-8 text-center">
                        <i class="fas fa-check-circle mr-2"></i><?= session()->getFlashdata('success') ?>
                    </div>
                <?php endif; ?>
                
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-8 text-center">
                        <i class="fas fa-exclamation-circle mr-2"></i><?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>

                <!-- Estadísticas -->
                <?php if (isset($stats)): ?>
                <div class="bg-white rounded-lg shadow p-6 mb-8">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Estadísticas de Reseñas</h3>
                    <?php if (isset($stats['productos']) && isset($stats['tiendas'])): ?>
                        <!-- Estadísticas por tipo -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="bg-blue-100 p-4 rounded-lg">
                                <h4 class="text-lg font-semibold text-blue-800 mb-3">
                                    <i class="fas fa-box mr-2"></i>Reseñas de Productos
                                </h4>
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="text-center">
                                        <div class="text-2xl font-bold text-blue-600"><?= $stats['productos']['total'] ?? 0 ?></div>
                                        <div class="text-sm text-blue-600">Total</div>
                                    </div>
                                    <div class="text-center">
                                        <div class="text-2xl font-bold text-blue-600"><?= $stats['productos']['average_rating'] ?? 0 ?></div>
                                        <div class="text-sm text-blue-600">Rating Promedio</div>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-blue-100 p-4 rounded-lg">
                                <h4 class="text-lg font-semibold text-blue-800 mb-3">
                                    <i class="fas fa-store mr-2"></i>Reseñas de Locales
                                </h4>
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="text-center">
                                        <div class="text-2xl font-bold text-blue-600"><?= $stats['tiendas']['total'] ?? 0 ?></div>
                                        <div class="text-sm text-blue-600">Total</div>
                                    </div>
                                    <div class="text-center">
                                        <div class="text-2xl font-bold text-blue-600"><?= $stats['tiendas']['average_rating'] ?? 0 ?></div>
                                        <div class="text-sm text-blue-600">Rating Promedio</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- Estadísticas simples -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="text-center">
                                <div class="text-2xl font-bold text-blue-600"><?= $stats['total'] ?? 0 ?></div>
                                <div class="text-gray-600">Reseñas Totales</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-blue-600"><?= $stats['total'] ?? 0 ?></div>
                                <div class="text-gray-600">Publicadas</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-yellow-600"><?= $stats['average_rating'] ?? 0 ?></div>
                                <div class="text-gray-600">Rating Promedio</div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <!-- Contador de reseñas -->
                <?php if (!empty($reviews) && is_array($reviews)): ?>
                <div class="text-center mb-6">
                    <div class="inline-flex items-center px-4 py-2 bg-blue-100 text-blue-800 rounded-full text-sm font-medium">
                        <i class="fas fa-comments mr-2"></i>
                        <?php if ($current_tienda_id): ?>
                            Mostrando <?= count($reviews) ?> reseña<?= count($reviews) !== 1 ? 's' : '' ?> de <?= esc($tiendas[array_search($current_tienda_id, array_column($tiendas, 'id'))]['tienda_nombre'] ?? 'Local') ?>
                        <?php else: ?>
                            Mostrando <?= count($reviews) ?> reseña<?= count($reviews) !== 1 ? 's' : '' ?> en total
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Grid de Reseñas - ORDEN CORREGIDO -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                    <?php if (!empty($reviews) && is_array($reviews)): ?>
                        <?php foreach ($reviews as $review): ?>
                            <?php 
                            $isTiendaReview = !empty($review['tienda_name']);
                            $borderColor = $isTiendaReview ? 'border-blue-500' : 'border-blue-500';
                            $bgColor = $isTiendaReview ? 'bg-blue-500' : 'bg-blue-500';
                            $iconClass = $isTiendaReview ? 'fa-store' : 'fa-box';
                            $textColor = $isTiendaReview ? 'text-blue-600' : 'text-blue-600';
                            ?>
                            <div class="bg-white rounded-xl shadow-lg overflow-hidden transition-all duration-300 hover:shadow-2xl hover:transform hover:-translate-y-2 border-l-4 <?= $borderColor ?>">
                                <div class="p-6">
                                    <!-- Header con tipo de reseña -->
                                    <div class="flex items-center justify-between mb-4">
                                        <div class="flex items-center">
                                            <div class="w-12 h-12 <?= $bgColor ?> rounded-full flex items-center justify-center text-white font-bold text-xl">
                                                <?= strtoupper(substr($review['username'] ?? 'U', 0, 1)) ?>
                                            </div>
                                            <div class="ml-4">
                                                <h4 class="text-lg font-semibold text-gray-800"><?= esc($review['username'] ?? 'Usuario') ?></h4>
                                                <div class="flex text-yellow-400">
                                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                                        <?php if ($i <= ($review['rating'] ?? 0)): ?>
                                                            <i class="fas fa-star"></i>
                                                        <?php else: ?>
                                                            <i class="far fa-star"></i>
                                                        <?php endif; ?>
                                                    <?php endfor; ?>
                                                    <span class="text-sm text-gray-500 ml-2">(<?= $review['rating'] ?? 0 ?>/5)</span>
                                                </div>
                                            </div>
                                        </div>
                                        <span class="text-xs px-2 py-1 rounded-full <?= $isTiendaReview ? 'bg-blue-100 text-blue-800' : 'bg-blue-100 text-blue-800' ?>">
                                            <i class="fas <?= $iconClass ?> mr-1"></i><?= $isTiendaReview ? 'Local' : 'Producto' ?>
                                        </span>
                                    </div>
                                    
                                    <h5 class="font-bold text-gray-800 mb-2 text-lg"><?= esc($review['title'] ?? 'Sin título') ?></h5>
                                    <p class="text-gray-600 mb-4 line-clamp-10"><?= esc($review['comment'] ?? '') ?></p>
                                    
                                    <!-- Información del producto o tienda -->
                                    <?php if (!empty($review['product_name'])): ?>
                                        <div class="text-sm <?= $textColor ?> mb-2 p-2 bg-blue-50 rounded-lg">
                                            <i class="fas fa-box mr-1"></i>
                                            <strong>Producto:</strong> <?= esc($review['product_name']) ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($review['tienda_name'])): ?>
                                        <div class="text-sm <?= $textColor ?> mb-2 p-2 bg-blue-50 rounded-lg">
                                            <i class="fas fa-store mr-1"></i>
                                            <strong>Local:</strong> <?= esc($review['tienda_name']) ?>
                                            <a href="<?= base_url('resenas/tienda/' . $review['tienda_id']) ?>" 
                                               class="ml-2 text-xs underline hover:no-underline">Ver más reseñas</a>
                                        </div>
                                        
                                        <!-- Mostrar aspectos evaluados si existen -->
                                        <?php if (!empty($review['aspectos_evaluacion'])): ?>
                                            <?php 
                                            $aspectos = json_decode($review['aspectos_evaluacion'], true);
                                            if ($aspectos && is_array($aspectos)): 
                                            ?>
                                                <div class="mt-3 p-3 bg-blue-50 rounded-lg border border-blue-200">
                                                    <h6 class="text-xs font-semibold text-blue-800 mb-2">
                                                        <i class="fas fa-chart-bar mr-1"></i>Evaluación Detallada
                                                    </h6>
                                                    <div class="grid grid-cols-2 gap-2 text-xs">
                                                        <?php 
                                                        $aspectosLabels = [
                                                            'sabor' => 'Sabor',
                                                            'presentacion' => 'Presentación',
                                                            'temperatura' => 'Temperatura',
                                                            'atencion' => 'Atención',
                                                            'velocidad' => 'Velocidad',
                                                            'amabilidad' => 'Amabilidad',
                                                            'limpieza' => 'Limpieza',
                                                            'decoracion' => 'Decoración',
                                                            'comodidad' => 'Comodidad',
                                                            'precios' => 'Precios',
                                                            'cantidad' => 'Cantidad',
                                                            'valor' => 'Valor'
                                                        ];
                                                        
                                                        $count = 0;
                                                        foreach ($aspectos as $aspecto => $valor): 
                                                            if ($count >= 4) break; // Mostrar solo los primeros 4
                                                            if (isset($aspectosLabels[$aspecto]) && $valor > 0):
                                                        ?>
                                                            <div class="flex items-center justify-between">
                                                                <span class="text-blue-700"><?= $aspectosLabels[$aspecto] ?></span>
                                                                <div class="flex items-center">
                                                                    <div class="w-8 h-1 bg-gray-200 rounded-full mr-1">
                                                                        <div class="h-1 bg-blue-500 rounded-full" style="width: <?= ($valor / 5) * 100 ?>%"></div>
                                                                    </div>
                                                                    <span class="text-blue-600 font-medium"><?= $valor ?></span>
                                                                </div>
                                                            </div>
                                                        <?php 
                                                            $count++;
                                                            endif;
                                                        endforeach; 
                                                        ?>
                                                    </div>
                                                    <?php if (count($aspectos) > 4): ?>
                                                        <p class="text-xs text-blue-600 mt-2">
                                                            <i class="fas fa-plus mr-1"></i><?= count($aspectos) - 4 ?> aspectos más
                                                        </p>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                        
                                        <!-- Mostrar aspectos destacados si existen -->
                                        <?php if (!empty($review['destacados'])): ?>
                                            <?php 
                                            $destacados = json_decode($review['destacados'], true);
                                            if ($destacados && is_array($destacados) && count($destacados) > 0): 
                                            ?>
                                                <div class="mt-2">
                                                    <h6 class="text-xs font-semibold text-blue-800 mb-2">
                                                        <i class="fas fa-star mr-1"></i>Destacado
                                                    </h6>
                                                    <div class="flex flex-wrap gap-1">
                                                        <?php 
                                                        $destacadosLabels = [
                                                            'comida_deliciosa' => '🍽️ Comida',
                                                            'servicio_rapido' => '⏰ Servicio',
                                                            'ambiente_agradable' => '❤️ Ambiente',
                                                            'buenos_precios' => '💰 Precios',
                                                            'personal_amable' => '😊 Personal',
                                                            'limpieza' => '🧹 Limpio',
                                                            'ubicacion_conveniente' => '📍 Ubicación',
                                                            'variedad_menu' => '📋 Variedad'
                                                        ];
                                                        
                                                        $count = 0;
                                                        foreach ($destacados as $destacado): 
                                                            if ($count >= 3) break; // Mostrar solo los primeros 3
                                                            if (isset($destacadosLabels[$destacado])):
                                                        ?>
                                                            <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">
                                                                <?= $destacadosLabels[$destacado] ?>
                                                            </span>
                                                        <?php 
                                                            $count++;
                                                            endif;
                                                        endforeach; 
                                                        ?>
                                                        <?php if (count($destacados) > 3): ?>
                                                            <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">
                                                                +<?= count($destacados) - 3 ?> más
                                                            </span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                    
                                    <!-- Imagen si existe -->
                                    <?php if (!empty($review['image'])): ?>
                                        <div class="mt-4">
                                            <img src="<?= base_url('uploads/reviews/' . $review['image']) ?>" 
                                                 alt="Imagen de reseña" 
                                                 class="rounded-lg w-full h-48 object-cover shadow-md">
                                        </div>
                                    <?php endif; ?>
                                    
                                    <!-- Footer con fecha y estado -->
                                    <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-100">
                                        <span class="text-sm text-gray-500">
                                            <i class="far fa-clock mr-1"></i>
                                            <?= date('d M Y', strtotime($review['created_at'] ?? 'now')) ?>
                                        </span>
                                        <span class="text-sm px-3 py-1 rounded-full bg-blue-100 text-blue-800">
                                            <i class="fas fa-check-circle mr-1"></i>Publicada
                                        </span>
                                    </div>

                                    <!-- Botones de acción -->
                                    <?php if (session('id') == $review['user_id']): ?>
                                    <div class="flex space-x-2 mt-4">
                                        <a href="<?= base_url('resenas/editar/' . $review['id']) ?>" 
                                           class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2 px-3 rounded text-center transition duration-300">
                                           <i class="fas fa-edit mr-1"></i>Editar
                                        </a>
                                        <a href="<?= base_url('resenas/confirmar-eliminar/' . $review['id']) ?>" 
                                           class="flex-1 bg-red-600 hover:bg-red-700 text-white text-sm font-medium py-2 px-3 rounded text-center transition duration-300">
                                           <i class="fas fa-trash mr-1"></i>Eliminar
                                        </a>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- Mostrar reseñas destacadas si no hay reseñas normales -->
                        <?php if (!empty($featured_reviews) && count($featured_reviews) > 0): ?>
                            <?php foreach ($featured_reviews as $review): ?>
                                <div class="bg-white rounded-xl shadow-lg overflow-hidden transition-all duration-300 hover:shadow-2xl hover:transform hover:-translate-y-2 border-l-4 border-blue-500">
                                    <div class="p-6">
                                        <div class="flex items-center mb-4">
                                            <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold text-xl">
                                                <?= strtoupper(substr($review['username'] ?? 'U', 0, 1)) ?>
                                            </div>
                                            <div class="ml-4">
                                                <h4 class="text-lg font-semibold text-gray-800"><?= esc($review['username'] ?? 'Usuario') ?></h4>
                                                <div class="flex text-yellow-400">
                                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                                        <?php if ($i <= ($review['rating'] ?? 0)): ?>
                                                            <i class="fas fa-star"></i>
                                                        <?php else: ?>
                                                            <i class="far fa-star"></i>
                                                        <?php endif; ?>
                                                    <?php endfor; ?>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <h5 class="font-bold text-gray-800 mb-2 text-lg"><?= esc($review['title'] ?? 'Sin título') ?></h5>
                                        <p class="text-gray-600 mb-4"><?= esc($review['comment'] ?? '') ?></p>
                                        
                                        <?php if (!empty($review['product_name'])): ?>
                                            <div class="text-sm text-blue-600 mb-2">
                                                <i class="fas fa-tag mr-1"></i>
                                                Producto: <?= esc($review['product_name']) ?>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <span class="text-sm text-gray-500">
                                            <i class="far fa-clock mr-1"></i>
                                            <?= date('d M Y', strtotime($review['created_at'] ?? 'now')) ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="col-span-3 text-center py-12">
                                <div class="bg-white rounded-lg shadow p-8">
                                    <i class="fas fa-comment-slash text-4xl text-gray-400 mb-4"></i>
                                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Aún no hay reseñas</h3>
                                    <p class="text-gray-600 mb-6">Sé el primero en compartir tu experiencia</p>
                                    <div class="flex space-x-4 justify-center">
                                        <a href="<?= base_url('resenas/crear-producto') ?>" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-300">
                                            <i class="fas fa-box mr-2"></i>Reseñar Producto
                                        </a>
                                        <a href="<?= base_url('resenas/crear-local') ?>" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-300">
                                            <i class="fas fa-store mr-2"></i>Reseñar Local
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

            
            </div>
        </section>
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
                        Tu plataforma de confianza para ordenar productos de los mejores locales.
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

                        <li><a href="<?= base_url('instructivo') ?>" class="text-gray-400 hover:text-accent-400 transition duration-300 text-sm">¿Como pedir?</a></li>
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
        // Mobile menu toggle - CORREGIDO
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            
            if (mobileMenuButton && mobileMenu) {
                mobileMenuButton.addEventListener('click', () => {
                    // Remover la clase 'hidden' completamente y usar solo 'open'
                    if (mobileMenu.classList.contains('open')) {
                        mobileMenu.classList.remove('open');
                        // Agregar un pequeño delay antes de ocultar completamente
                        setTimeout(() => {
                            mobileMenu.style.display = 'none';
                        }, 300);
                    } else {
                        mobileMenu.style.display = 'block';
                        // Pequeño delay para permitir que el display:block se aplique antes de la animación
                        setTimeout(() => {
                            mobileMenu.classList.add('open');
                        }, 10);
                    }
                    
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
                        setTimeout(() => {
                            mobileMenu.style.display = 'none';
                        }, 300);
                        const icon = mobileMenuButton.querySelector('i');
                        icon.classList.remove('fa-times');
                        icon.classList.add('fa-bars');
                    });
                });
            }

            // Funcionalidad básica para las estrellas
            // Smooth scroll para enlaces
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth'
                        });
                    }
                });
            });

            // Filtro de tiendas
            const tiendaFilter = document.getElementById('tienda-filter');
            if (tiendaFilter) {
                tiendaFilter.addEventListener('change', function() {
                    const selectedTiendaId = this.value;
                    const currentType = '<?= $current_type ?? 'all' ?>';
                    
                    let url = '<?= base_url('resenas') ?>?type=' + currentType;
                    
                    if (selectedTiendaId) {
                        url += '&tienda_id=' + selectedTiendaId;
                    }
                    
                    // Redirigir a la nueva URL
                    window.location.href = url;
                });
            }
        });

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

    <?php if (session('logged_in')): ?>
        <?= view('partials/notification_badge_script') ?>
    <?php endif; ?>
    
    <!-- Dark Mode Script -->
    <script src="<?= base_url('js/dark-mode-simple.js') ?>"></script>
</body>
</html>