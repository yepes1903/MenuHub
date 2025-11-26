<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos - MenuHub</title>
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <!-- Dark Mode CSS -->
    <link rel="stylesheet" href="<?= base_url('css/dark-mode.css') ?>">

    <script>
        window.CSRF = {
            name: '<?= csrf_token() ?>',
            hash: '<?= csrf_hash() ?>'
        };
    </script>

    <style>
        body { font-family: 'Montserrat', sans-serif; }
        .nav-link { position: relative; font-weight: 500; }
        .nav-link::after { content: ''; position: absolute; width: 0; height: 2px; bottom: -4px; left: 0; background-color: #2563eb; transition: width 0.3s ease; }
        
        /* Estilos personalizados para SweetAlert */
        .swal2-confirm {
            background-color: #2563eb !important;
            border: none !important;
            border-radius: 8px !important;
            font-weight: 600 !important;
            padding: 10px 20px !important;
            transition: all 0.3s ease !important;
        }
        .swal2-confirm:hover {
            background-color: #1d4ed8 !important;
            transform: translateY(-1px) !important;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3) !important;
        }
        .swal2-cancel {
            background-color: #6b7280 !important;
            border: none !important;
            border-radius: 8px !important;
            font-weight: 600 !important;
            padding: 10px 20px !important;
            transition: all 0.3s ease !important;
        }
        .swal2-cancel:hover {
            background-color: #4b5563 !important;
            transform: translateY(-1px) !important;
            box-shadow: 0 4px 12px rgba(107, 114, 128, 0.3) !important;
        }
        .nav-link:hover::after { width: 100%; }
        .btn-comprar { transition: all 0.3s ease; }
        .btn-comprar:hover { transform: translateY(-2px); box-shadow: 0 4px 6px rgba(37, 99, 235, 0.2); }
        .product-card { transition: all 0.3s ease; }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1); }
        .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        #productModal { backdrop-filter: blur(4px); }
        .modal-content { animation: slideIn 0.3s ease-out; }
        @keyframes slideIn { from { opacity: 0; transform: scale(0.9); } to { opacity: 1; transform: scale(1); } }
    </style>
    <link rel="stylesheet" href="<?= base_url('css/navbar.css') ?>">
</head>
<body class="bg-gray-50 dark:bg-gray-900">
<?php 
    $isLoggedIn = session('logged_in') || session('isLoggedIn');
    $isStore = session('role') === 'tienda';
?>
    <nav class="site-navbar bg-white dark:bg-gray-800 shadow-md fixed w-full z-50">
        <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="nav-wrapper flex justify-between h-20">
                <div class="flex items-center nav-brand">
                    <a href="#" class="flex items-center space-x-3">
                        <span class="text-xl font-bold text-primary-800 dark:text-white">
                            Productos - Menu<span class="text-accent-600">Hub</span>
                        </span>
                    </a>
                </div>
                <div class="nav-links hidden md:flex items-center space-x-8">
                    <a href="<?= base_url('quemas') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Inicio</a>
                    <a href="<?= base_url('productos') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Productos
                    <style>
                            .nav-link[href='<?= base_url('productos') ?>']::after {
                                width: 100% !important;
                                background-color: #2563eb;
                            }
                        </style>
                    </a>
                    
                    <a href="<?= base_url('locales') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Locales</a>
                    <a href="<?= base_url('resenas') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Reseñas</a>
                    <a href="<?= base_url('favorites') ?>" class="px-6 py-3 rounded-full border-2 border-blue-500 text-blue-500 hover:bg-blue-50 transition-all duration-300 transform hover:scale-105 hover:shadow-xl relative">
                        <i class="fas fa-heart mr-2"></i>Favoritos
                        <span id="favorites-count" class="absolute -top-1 -right-1 bg-blue-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center hidden">0</span>
                    </a>
                    <a href="<?= base_url('quemas') ?>" class="px-6 py-3 rounded-full bg-accent-600 text-white hover:bg-accent-700 transition-all duration-300 transform hover:scale-105 hover:shadow-xl">Volver</a>
                    <a href="<?= base_url('profile/edit') ?>" class="px-6 py-3 rounded-full border-2 border-accent-600 text-accent-600 hover:bg-accent-50 transition-all duration-300 transform hover:scale-105 hover:shadow-xl relative">
                        Perfil
                        <span id="profile-notification-badge" class="absolute -top-1 -right-1 bg-blue-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center hidden">0</span>
                    </a>
                </div>
                <div class="hidden md:flex items-center nav-actions">
                    <div class="relative">
                        <a href="<?= base_url('carrito') ?>" class="flex items-center justify-center text-accent-600 hover:text-accent-800" title="Carrito de compras">
                            <i class="fas fa-shopping-cart text-2xl"></i>
                        </a>
                        <span id="cart-badge" class="absolute -top-2.5 -right-2 bg-blue-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center hidden">0</span>
                    </div>
                </div>
                <div class="md:hidden flex items-center gap-4">
                    <a href="<?= base_url('carrito') ?>" class="text-accent-600 hover:text-accent-800" title="Carrito de compras">
                        <i class="fas fa-shopping-cart text-2xl"></i>
                    </a>
                    <button id="mobile-menu-button" class="nav-toggle text-primary-600 hover:text-primary-800 focus:outline-none" aria-label="Abrir menú">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>
        <div id="mobile-menu" class="nav-mobile-panel hidden md:hidden bg-white dark:bg-gray-800 border-t border-gray-200">
            <div class="px-4 py-2 space-y-3">
                <a href="<?= base_url('quemas') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Inicio</a>
                <a href="<?= base_url('productos') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Productos</a>
                <a href="<?= base_url('locales') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Locales</a>
                <a href="<?= base_url('resenas') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Reseñas</a>
                <a href="<?= base_url('favorites') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Favoritos</a>
                <a href="<?= base_url('carrito') ?>" class="flex items-center justify-between text-primary-600 hover:text-primary-800 py-2" title="Carrito de compras">
                    <span>Carrito</span>
                    <span id="mobile-cart-counter" class="bg-accent-600 text-white text-xs font-bold rounded-full px-2 py-0.5">0</span>
                </a>
                <?php if ($isLoggedIn): ?>
                <a href="<?= base_url('profile/edit') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Mi perfil</a>
                <a href="<?= base_url('logout') ?>" class="block py-2 text-red-600 hover:text-red-800">Cerrar sesión</a>
                <?php else: ?>
                <div class="space-y-2 pt-2">
                    <a href="<?= base_url('login') ?>" class="block w-full text-center px-4 py-2 bg-accent-600 text-white rounded-full hover:bg-accent-700">Iniciar Sesión</a>
                    <a href="<?= base_url('registro') ?>" class="block w-full text-center px-4 py-2 border-2 border-accent-600 text-accent-600 rounded-full hover:bg-accent-50">Registrarse</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <section class="py-16 bg-white dark:bg-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16">
            <!-- Barra de Búsqueda -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-primary-800 dark:text-white mb-4 text-center">Buscar Productos</h3>
                <form method="GET" action="<?= base_url('productos') ?>" class="max-w-2xl mx-auto">
                    <div class="flex flex-col sm:flex-row gap-3">
                        <div class="flex-1">
                            <input type="text" 
                                   name="buscar" 
                                   value="<?= esc($terminoBusqueda ?? '') ?>"
                                   placeholder="Buscar por nombre o descripción..." 
                                   class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-3xl focus:ring-2 focus:ring-accent-500 focus:border-transparent dark:bg-gray-700 dark:text-white placeholder-gray-500 dark:placeholder-gray-400">
                        </div>
                        <div class="flex gap-2">
                            <button type="submit" 
                                    class="px-6 py-3 bg-accent-600 text-white rounded-3xl hover:bg-accent-700 transition-all duration-300 flex items-center justify-center">
                                <i class="fas fa-search mr-2"></i>Buscar
                            </button>
                            <?php if (!empty($terminoBusqueda)): ?>
                            <a href="<?= base_url('productos') ?>" 
                               class="px-6 py-3 bg-gray-500 text-white rounded-3xl hover:bg-gray-600 transition-all duration-300 flex items-center justify-center">
                                <i class="fas fa-times mr-2"></i>Limpiar
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <!-- Mantener filtros existentes en la búsqueda -->
                    <?php if (!empty($category)): ?>
                        <input type="hidden" name="categoria" value="<?= esc($category) ?>">
                    <?php endif; ?>
                    <?php if (!empty($tienda)): ?>
                        <input type="hidden" name="tienda" value="<?= esc($tienda) ?>">
                    <?php endif; ?>
                </form>
                
                <!-- Mostrar resultados de búsqueda -->
                <?php if (!empty($terminoBusqueda)): ?>
                <div class="mt-4 text-center">
                    <p class="text-gray-600 dark:text-gray-300">
                        Resultados para: <span class="font-semibold text-accent-600">"<?= esc($terminoBusqueda) ?>"</span>
                        <?php if (!empty($products)): ?>
                            - <?= count($products) ?> producto(s) encontrado(s)
                        <?php else: ?>
                            - No se encontraron productos
                        <?php endif; ?>
                    </p>
                </div>
                <?php endif; ?>
            </div>

            <!-- Filtros por Categoría -->
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-primary-800 dark:text-white mb-4 text-center">Filtrar por Categoría</h3>
                <div class="flex flex-wrap justify-center gap-3">
                    <?php 
                    $urlBase = base_url('productos');
                    $params = [];
                    if (!empty($terminoBusqueda)) $params['buscar'] = $terminoBusqueda;
                    if (!empty($tienda)) $params['tienda'] = $tienda;
                    $queryString = !empty($params) ? '?' . http_build_query($params) : '';
                    ?>
                    <a href="<?= $urlBase . $queryString ?>" class="px-4 py-2 rounded-full <?= (strtolower($selectedCategory ?? '') === 'todos') ? 'bg-accent-600 text-white' : 'border border-gray-300 dark:border-gray-600 text-primary-700 dark:text-gray-200' ?> hover:bg-gray-100 dark:hover:bg-gray-700 transition-all">Todos</a>
                    <?php if (!empty($categories)): ?>
                        <?php foreach ($categories as $cat): ?>
                            <?php 
                            $params['categoria'] = $cat;
                            $queryString = '?' . http_build_query($params);
                            ?>
                            <a href="<?= $urlBase . $queryString ?>" class="px-4 py-2 rounded-full <?= ($selectedCategory ?? '') === $cat ? 'bg-accent-600 text-white' : 'border border-gray-300 dark:border-gray-600 text-primary-700 dark:text-gray-200' ?> hover:bg-gray-100 dark:hover:bg-gray-700 transition-all"><?= esc($cat) ?></a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Filtros por Tienda -->
            <?php if (!empty($tiendas)): ?>
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-primary-800 dark:text-white mb-4 text-center">Filtrar por Tienda</h3>
                <div class="flex flex-wrap justify-center gap-3">
                    <?php 
                    $paramsTienda = [];
                    if (!empty($terminoBusqueda)) $paramsTienda['buscar'] = $terminoBusqueda;
                    if (!empty($category)) $paramsTienda['categoria'] = $category;
                    $queryStringTienda = !empty($paramsTienda) ? '?' . http_build_query($paramsTienda) : '';
                    ?>
                    <a href="<?= $urlBase . $queryStringTienda ?>" class="px-4 py-2 rounded-full <?= (strtolower($selectedTienda ?? '') === 'todas') ? 'bg-accent-600 text-white' : 'border border-gray-300 dark:border-gray-600 text-primary-700 dark:text-gray-200' ?> hover:bg-gray-100 dark:hover:bg-gray-700 transition-all">
                        <i class="fas fa-store mr-2"></i>Todas las Tiendas
                    </a>
                    <?php foreach ($tiendas as $tienda): ?>
                        <?php 
                        $paramsTienda['tienda'] = $tienda['id'];
                        $queryStringTienda = '?' . http_build_query($paramsTienda);
                        ?>
                        <a href="<?= $urlBase . $queryStringTienda ?>" class="px-4 py-2 rounded-full <?= ($selectedTienda ?? '') == $tienda['id'] ? 'bg-accent-600 text-white' : 'border border-gray-300 dark:border-gray-600 text-primary-700 dark:text-gray-200' ?> hover:bg-gray-100 dark:hover:bg-gray-700 transition-all">
                            <i class="fas fa-store mr-2"></i><?= esc($tienda['nombre']) ?>
                            <span class="ml-2 text-xs bg-gray-200 dark:bg-gray-600 px-2 py-1 rounded-full"><?= $tienda['total_productos'] ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <section id="products" class="py-16 bg-gray-50 dark:bg-gray-900">
                <div class="max-w-7xl mt-8 mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <?php if (empty($products)): ?>
                            <div class="col-span-3 text-center py-12">
                                <?php if (!empty($terminoBusqueda)): ?>
                                    <p class="text-xl text-blue-600 font-bold">No se encontraron productos</p>
                                    <p class="text-gray-600 mb-4">No hay productos que coincidan con "<?= esc($terminoBusqueda) ?>"</p>
                                    <div class="flex flex-col sm:flex-row gap-3 justify-center">
                                        <a href="<?= base_url('productos') ?>" class="px-6 py-2 bg-blue-600 text-white rounded-3xl hover:bg-blue-700 transition-colors">Ver todos los productos</a>
                                        <a href="<?= base_url('quemas') ?>" class="px-6 py-2 bg-gray-600 text-white rounded-3xl hover:bg-gray-700 transition-colors">Volver al inicio</a>
                                    </div>
                                <?php else: ?>
                                    <p class="text-xl text-red-600 font-bold">No hay productos disponibles</p>
                                    <p class="text-gray-600 mb-4">Contacta al administrador</p>
                                    <a href="<?= base_url('quemas') ?>" class="px-6 py-2 bg-blue-600 text-white rounded-lg">Volver al inicio</a>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <?php foreach ($products as $product): ?>
                            <div class="bg-white dark:bg-gray-800 rounded-lg overflow-hidden shadow-md relative product-card cursor-pointer hover:shadow-lg transition-all duration-300" 
                                 data-product='<?= htmlspecialchars(json_encode($product), ENT_QUOTES, 'UTF-8') ?>'
                                 onclick="abrirModalProductoFromCard(this)">
                                <?php if(isset($product['categoria']) && $product['categoria'] == 'Nuevo'): ?>
                                <span class="absolute top-2 left-2 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full z-10">Nuevo</span>
                                <?php elseif(isset($product['categoria']) && $product['categoria'] == 'Popular'): ?>
                                <span class="absolute top-2 left-2 bg-green-500 text-white text-xs font-bold px-2 py-1 rounded-full z-10">Popular</span>
                                <?php endif; ?>
                                
                                <!-- Botón de Favoritos -->
                                <button class="absolute top-2 right-2 bg-white dark:bg-gray-700 rounded-full p-2 shadow-md hover:shadow-lg transition-all duration-300 z-10 favorite-btn" 
                                        data-product-id="<?= $product['id'] ?>"
                                        data-is-favorite="<?= in_array($product['id'], $favoriteIds ?? []) ? 'true' : 'false' ?>"
                                        onclick="event.stopPropagation(); toggleFavorite(<?= $product['id'] ?>)"
                                        title="<?= in_array($product['id'], $favoriteIds ?? []) ? 'Remover de favoritos' : 'Añadir a favoritos' ?>">
                                    <i class="fas fa-heart <?= in_array($product['id'], $favoriteIds ?? []) ? 'text-blue-500' : 'text-gray-400 hover:text-blue-500 transition-colors duration-300' ?>"></i>
                                </button>
                                
                                <!-- Indicador de Stock -->
                                <?php 
                                $stock = $product['stock'] ?? 0;
                                $estadoStock = $product['estado_stock'] ?? 'disponible';
                                $stockMinimo = $product['stock_minimo'] ?? 5;
                                
                                // Avisos de stock removidos según solicitud del usuario
                                ?>
                                
                                <img src="<?= base_url('uploads/' . esc($product['imagen'])) ?>" 
                                    alt="<?= esc($product['nombre']) ?>" 
                                    class="w-full h-48 object-cover"
                                    onerror="this.src='https://via.placeholder.com/300x200/3B82F6/FFFFFF?text=<?= urlencode($product['nombre']) ?>'">
                                
                                <div class="p-6">
                                    <div class="flex justify-between items-start mb-2">
                                        <h3 class="text-xl font-bold text-gray-800 dark:text-white"><?= esc($product['nombre']) ?></h3>
                                        <span class="text-lg font-bold text-accent-600">$<?= number_format($product['precio'], 2) ?></span>
                                    </div>
                                    <div class="flex items-center text-sm text-gray-500 dark:text-gray-400 mb-3">
                                        <i class="fas fa-store text-blue-500 mr-2"></i>
                                        <span><?= esc($product['tienda_nombre'] ?? 'Tienda desconocida') ?></span>
                                    </div>
                                    <p class="text-gray-600 dark:text-gray-300 mb-4 line-clamp-2"><?= esc($product['descripcion']) ?></p>
                                    
                                    <!-- Información de stock removida según solicitud del usuario -->
                                    <div class="flex justify-between items-center">
                                        <?php if ($estadoStock === 'agotado'): ?>
                                            <button class="btn-comprar px-4 py-2 bg-gray-400 text-white rounded-full cursor-not-allowed flex items-center" disabled>
                                                <i class="fas fa-times-circle mr-2"></i>Agotado
                                            </button>
                                        <?php else: ?>
                                            <button class="btn-comprar px-4 py-2 bg-accent-600 text-white rounded-full hover:bg-accent-700 transition-all duration-300 flex items-center" 
                                                    data-id="<?= $product['id'] ?>" 
                                                    data-nombre="<?= esc($product['nombre']) ?>"
                                                    data-precio="<?= $product['precio'] ?>">
                                                <i class="fas fa-shopping-cart mr-2"></i>Agregar (<?= $stock ?>)
                                            </button>
                                        <?php endif; ?>
                                        <button class="btn-ver-mas px-4 py-2 border border-accent-600 text-accent-600 rounded-full hover:bg-accent-50 transition-all duration-300 flex items-center"
                                                data-product='<?= htmlspecialchars(json_encode($product), ENT_QUOTES, 'UTF-8') ?>'
                                                onclick="event.stopPropagation(); abrirModalProductoFromButton(this)">
                                            Ver más
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
        </div>
    </section>

    <!-- Modal de Producto Detallado -->
<div id="productModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl max-w-5xl w-full max-h-[90vh] overflow-hidden">
        <div class="flex flex-col lg:flex-row h-full">
            <!-- Imagen del Producto - REDIMENSIONADA -->
            <div class="lg:w-1/2 p-6 flex items-center justify-center">
                <div class="relative w-full h-full">
                    <img id="modalProductImage" src="" alt="" class="w-full h-96 lg:h-[500px] object-cover rounded-lg">
                    <div id="modalProductBadge" class="absolute top-4 left-4"></div>
                </div>
            </div>
            
            <!-- Información del Producto -->
            <div class="lg:w-1/2 p-6 flex flex-col">
                <div class="flex justify-between items-start mb-4">
                    <h2 id="modalProductName" class="text-2xl font-bold text-gray-800 dark:text-white"></h2>
                    <div class="flex items-center gap-3">
                        <!-- Botón de Favoritos en Modal -->
                        <button id="modalFavoriteBtn" class="bg-white dark:bg-gray-700 rounded-full p-2 shadow-md hover:shadow-lg transition-all duration-300" 
                                title="Añadir a favoritos">
                            <i class="fas fa-heart text-gray-400 hover:text-blue-500 transition-colors duration-300"></i>
                        </button>
                        <button id="closeModal" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                </div>
                
                <div class="mb-4">
                    <span id="modalProductPrice" class="text-3xl font-bold text-accent-600"></span>
                </div>
                
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">Descripción</h3>
                    <p id="modalProductDescription" class="text-gray-600 dark:text-gray-300 leading-relaxed"></p>
                </div>
                
                <!-- Información Adicional -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-3">Información del Producto</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-gray-50 dark:bg-gray-700 p-3 rounded-lg col-span-2">
                            <div class="flex items-center mb-1">
                                <i class="fas fa-store text-blue-500 mr-2"></i>
                                <span class="text-sm font-medium text-gray-600 dark:text-gray-300">Tienda</span>
                            </div>
                            <span id="modalProductStore" class="text-sm text-gray-800 dark:text-white"></span>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700 p-3 rounded-lg">
                            <div class="flex items-center mb-1">
                                <i class="fas fa-tag text-accent-600 mr-2"></i>
                                <span class="text-sm font-medium text-gray-600 dark:text-gray-300">Categoría</span>
                            </div>
                            <span id="modalProductCategory" class="text-sm text-gray-800 dark:text-white"></span>
                        </div>
                        <!-- Información de stock removida del modal según solicitud del usuario -->
                    </div>
                </div>
                
                <!-- Controles de Cantidad -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-3">Cantidad</h3>
                    <div class="flex items-center space-x-4">
                        <button id="decreaseQuantity" class="w-10 h-10 bg-gray-200 dark:bg-gray-600 rounded-full flex items-center justify-center hover:bg-gray-300 dark:hover:bg-gray-500 transition-colors">
                            <i class="fas fa-minus text-gray-600 dark:text-gray-300"></i>
                        </button>
                        <span id="quantityDisplay" class="text-xl font-semibold text-gray-800 dark:text-white min-w-[2rem] text-center">1</span>
                        <button id="increaseQuantity" class="w-10 h-10 bg-gray-200 dark:bg-gray-600 rounded-full flex items-center justify-center hover:bg-gray-300 dark:hover:bg-gray-500 transition-colors">
                            <i class="fas fa-plus text-gray-600 dark:text-gray-300"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Botones de Acción -->
                <div class="flex flex-col sm:flex-row gap-3 mt-auto">
                    <button id="addToCartModal" class="flex-1 bg-accent-600 text-white py-3 px-6 rounded-lg hover:bg-accent-700 transition-colors font-semibold flex items-center justify-center">
                        <i class="fas fa-shopping-cart mr-2"></i>
                        Agregar al Carrito
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>


    <script>
        // Variables globales para el modal
        let currentProduct = null;
        let currentQuantity = 1;
        let favoriteIds = <?= json_encode($favoriteIds ?? []) ?>;

        // Función para toggle favorito
        function toggleFavorite(productId) {
            console.log('Toggle favorite para producto:', productId);
            
            fetch('<?= base_url('favorites/toggle') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: `${encodeURIComponent(window.CSRF.name)}=${encodeURIComponent(window.CSRF.hash)}&product_id=${productId}`
            })
            .then(response => {
                console.log('Respuesta del servidor:', response.status);
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                console.log('Datos recibidos:', data);
                if (data.success) {
                    // Actualizar el estado visual
                    updateFavoriteButton(productId, data.is_favorite);
                    
                    // Actualizar la lista de favoritos
                    if (data.is_favorite) {
                        if (!favoriteIds.includes(productId)) {
                            favoriteIds.push(productId);
                        }
                    } else {
                        favoriteIds = favoriteIds.filter(id => id !== productId);
                    }
                    
                    // Actualizar contador de favoritos
                    cargarContadorFavoritos();
                    
                    // Mostrar mensaje de éxito
                    Swal.fire({
                        icon: 'success',
                        title: data.message,
                        timer: 1500,
                        showConfirmButton: false,
                        background: '#FFFFFF',
                        color: '#1e3a8a',
                        iconColor: '#2563eb',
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
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.error,
                        background: '#FFFFFF',
                        color: '#1e3a8a',
                        iconColor: '#dc2626',
                        confirmButtonColor: '#dc2626',
                        customClass: {
                            popup: 'rounded-xl shadow-lg border border-red-200',
                            confirmButton: 'swal2-confirm'
                        },
                        showClass: {
                            popup: 'animate__animated animate__fadeInDown'
                        },
                        hideClass: {
                            popup: 'animate__animated animate__fadeOutUp'
                        }
                    });
                }
            })
            .catch(error => {
                console.error('Error completo:', error);
                console.error('Error message:', error.message);
                console.error('Error stack:', error.stack);
                
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: `Error: ${error.message}`,
                    background: '#FFFFFF',
                    color: '#1e3a8a',
                    iconColor: '#dc2626',
                    confirmButtonColor: '#dc2626',
                    customClass: {
                        popup: 'rounded-xl shadow-lg border border-red-200',
                        confirmButton: 'swal2-confirm'
                    },
                    showClass: {
                        popup: 'animate__animated animate__fadeInDown'
                    },
                    hideClass: {
                        popup: 'animate__animated animate__fadeOutUp'
                    }
                });
            });
        }

        // Función para actualizar el botón de favorito
        function updateFavoriteButton(productId, isFavorite) {
            // Actualizar todos los botones con este product-id (puede haber múltiples en la página)
            const cardButtons = document.querySelectorAll(`[data-product-id="${productId}"]`);
            cardButtons.forEach(cardButton => {
                const icon = cardButton.querySelector('i');
                if (isFavorite) {
                    icon.className = 'fas fa-heart text-blue-500';
                    cardButton.setAttribute('data-is-favorite', 'true');
                    cardButton.title = 'Remover de favoritos';
                } else {
                    icon.className = 'fas fa-heart text-gray-400 hover:text-blue-500 transition-colors duration-300';
                    cardButton.setAttribute('data-is-favorite', 'false');
                    cardButton.title = 'Añadir a favoritos';
                }
            });

            // Actualizar botón en el modal si es el producto actual
            if (currentProduct && currentProduct.id == productId) {
                const modalButton = document.getElementById('modalFavoriteBtn');
                if (modalButton) {
                    const icon = modalButton.querySelector('i');
                    if (isFavorite) {
                        icon.className = 'fas fa-heart text-blue-500';
                        modalButton.title = 'Remover de favoritos';
                    } else {
                        icon.className = 'fas fa-heart text-gray-400 hover:text-blue-500 transition-colors duration-300';
                        modalButton.title = 'Añadir a favoritos';
                    }
                }
            }
        }

        // Función para abrir el modal desde la tarjeta
        function abrirModalProductoFromCard(element) {
            const productData = element.getAttribute('data-product');
            try {
                const product = JSON.parse(productData);
                abrirModalProducto(product);
            } catch (error) {
                console.error('Error parsing product data:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo cargar la información del producto',
                    background: '#FFFFFF',
                    color: '#1e3a8a',
                    iconColor: '#dc2626',
                    confirmButtonColor: '#dc2626',
                    customClass: {
                        popup: 'rounded-xl shadow-lg border border-red-200',
                        confirmButton: 'swal2-confirm'
                    },
                    showClass: {
                        popup: 'animate__animated animate__fadeInDown'
                    },
                    hideClass: {
                        popup: 'animate__animated animate__fadeOutUp'
                    }
                });
            }
        }

        // Función para abrir el modal desde el botón "Ver más"
        function abrirModalProductoFromButton(element) {
            const productData = element.getAttribute('data-product');
            try {
                const product = JSON.parse(productData);
                abrirModalProducto(product);
            } catch (error) {
                console.error('Error parsing product data:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo cargar la información del producto',
                    background: '#FFFFFF',
                    color: '#1e3a8a',
                    iconColor: '#dc2626',
                    confirmButtonColor: '#dc2626',
                    customClass: {
                        popup: 'rounded-xl shadow-lg border border-red-200',
                        confirmButton: 'swal2-confirm'
                    },
                    showClass: {
                        popup: 'animate__animated animate__fadeInDown'
                    },
                    hideClass: {
                        popup: 'animate__animated animate__fadeOutUp'
                    }
                });
            }
        }

        // Función para abrir el modal del producto
        function abrirModalProducto(product) {
            currentProduct = product;
            currentQuantity = 1;
            
            try {
                // Llenar la información del modal
                document.getElementById('modalProductName').textContent = product.nombre || 'Producto';
                document.getElementById('modalProductPrice').textContent = '$' + parseFloat(product.precio || 0).toFixed(2);
                document.getElementById('modalProductDescription').textContent = product.descripcion || 'Sin descripción';
                document.getElementById('modalProductCategory').textContent = product.categoria || 'Sin categoría';
                const storeName = product.tienda_nombre || 'Tienda desconocida';
                const storeEl = document.getElementById('modalProductStore');
                if (storeEl) { storeEl.textContent = storeName; }
                document.getElementById('quantityDisplay').textContent = currentQuantity;
                
                // Llenar información de stock
                const stock = product.stock || 0;
                const stockMinimo = product.stock_minimo || 5;
                const estadoStock = product.estado_stock || 'disponible';
                
                let stockText = '';
                let stockClass = '';
                
                // Información de stock removida del modal según solicitud del usuario
                stockText = '';
                stockClass = '';
                
                // Información de stock removida del modal
                
                // Configurar imagen
                const imageUrl = '<?= base_url('uploads/') ?>' + (product.imagen || 'default.jpg');
                document.getElementById('modalProductImage').src = imageUrl;
                document.getElementById('modalProductImage').alt = product.nombre || 'Producto';
                
                // Configurar badge
                const badgeContainer = document.getElementById('modalProductBadge');
                badgeContainer.innerHTML = '';
                
                if (product.categoria === 'Nuevo') {
                    badgeContainer.innerHTML = '<span class="bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full">Nuevo</span>';
                } else if (product.categoria === 'Popular') {
                    badgeContainer.innerHTML = '<span class="bg-green-500 text-white text-xs font-bold px-2 py-1 rounded-full">Popular</span>';
                }
                
                // Configurar botón de favoritos en el modal
                const modalFavoriteBtn = document.getElementById('modalFavoriteBtn');
                if (modalFavoriteBtn) {
                    const isFavorite = favoriteIds.includes(parseInt(product.id));
                    const icon = modalFavoriteBtn.querySelector('i');
                    
                    if (isFavorite) {
                        icon.className = 'fas fa-heart text-blue-500';
                        modalFavoriteBtn.title = 'Remover de favoritos';
                    } else {
                        icon.className = 'fas fa-heart text-gray-400 hover:text-blue-500 transition-colors duration-300';
                        modalFavoriteBtn.title = 'Añadir a favoritos';
                    }
                    
                    // Configurar evento click
                    modalFavoriteBtn.onclick = function(e) {
                        e.stopPropagation();
                        toggleFavorite(product.id);
                    };
                }
                
                // Configurar botón según el estado del stock
                const addToCartBtn = document.getElementById('addToCartModal');
                
                if (estadoStock === 'agotado') {
                    addToCartBtn.disabled = true;
                    addToCartBtn.className = 'flex-1 bg-gray-400 text-white py-3 px-6 rounded-lg cursor-not-allowed font-semibold flex items-center justify-center';
                    addToCartBtn.innerHTML = '<i class="fas fa-times-circle mr-2"></i>Producto Agotado';
                } else {
                    addToCartBtn.disabled = false;
                    addToCartBtn.className = 'flex-1 bg-accent-600 text-white py-3 px-6 rounded-lg hover:bg-accent-700 transition-colors font-semibold flex items-center justify-center';
                    addToCartBtn.innerHTML = `<i class="fas fa-shopping-cart mr-2"></i>Agregar al Carrito (${stock})`;
                }
                
                // Mostrar modal
                document.getElementById('productModal').classList.remove('hidden');
                document.body.style.overflow = 'hidden';
                
            } catch (error) {
                console.error('Error al llenar el modal:', error);
                // Mostrar modal con datos básicos
                document.getElementById('modalProductName').textContent = 'Producto';
                document.getElementById('modalProductPrice').textContent = '$0.00';
                document.getElementById('modalProductDescription').textContent = 'Error al cargar la información';
                document.getElementById('productModal').classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
        }

        // Función para cerrar el modal
        function cerrarModal() {
            document.getElementById('productModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
            currentProduct = null;
            currentQuantity = 1;
        }

        // Función para agregar producto al carrito
        function agregarAlCarrito(productId, productName, productPrice) {
            Swal.fire({
                title: 'Agregando...',
                text: 'Por favor espere',
                allowOutsideClick: false,
                background: '#FFFFFF',
                color: '#1e3a8a',
                iconColor: '#2563eb',
                customClass: {
                    popup: 'rounded-xl shadow-lg border border-blue-200',
                    confirmButton: 'swal2-confirm'
                },
                showClass: {
                    popup: 'animate__animated animate__fadeInDown'
                },
                hideClass: {
                    popup: 'animate__animated animate__fadeOutUp'
                },
                didOpen: () => { Swal.showLoading(); }
            });

            fetch('<?= base_url('carrito/agregar') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: `${encodeURIComponent(window.CSRF.name)}=${encodeURIComponent(window.CSRF.hash)}&producto_id=${productId}&cantidad=1`
            })
            .then(response => response.json())
            .then(data => {
                Swal.close();
                if (data.success) {
                    // Actualizar contadores
                    const cartCounter = document.getElementById('cart-counter');
                    const mobileCartCounter = document.getElementById('mobile-cart-counter');
                    
                    if (cartCounter) {
                        cartCounter.textContent = data.count;
                        cartCounter.classList.toggle('hidden', data.count === 0);
                    }
                    
                    if (mobileCartCounter) {
                        mobileCartCounter.textContent = data.count;
                        mobileCartCounter.classList.toggle('hidden', data.count === 0);
                    }
                    
                    Swal.fire({
                        icon: 'success',
                        title: '¡Agregado!',
                        text: productName + ' añadido al carrito',
                        timer: 1500,
                        showConfirmButton: false,
                        background: '#FFFFFF',
                        color: '#1e3a8a',
                        iconColor: '#2563eb',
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
                } else {
                    // Manejar error de stock insuficiente
                    if (data.error === 'stock_insuficiente') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Stock insuficiente',
                            html: data.message + '<br><br><small class="text-gray-600">Stock disponible: <strong>' + data.stock_disponible + '</strong> unidades</small>',
                            background: '#FFFFFF',
                            color: '#1e3a8a',
                            iconColor: '#f59e0b',
                            confirmButtonColor: '#f59e0b',
                            customClass: {
                                popup: 'rounded-xl shadow-lg border border-yellow-200',
                                confirmButton: 'swal2-confirm'
                            },
                            showClass: {
                                popup: 'animate__animated animate__fadeInDown'
                            },
                            hideClass: {
                                popup: 'animate__animated animate__fadeOutUp'
                            }
                        });
                    }
                    // Manejar error de tienda diferente
                    else if (data.error === 'tienda_diferente') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Carrito de otra tienda',
                            html: data.message + '<br><br><small class="text-gray-600">¿Deseas reemplazarlo?</small>',
                            showCancelButton: true,
                            confirmButtonText: 'Vaciar y agregar',
                            cancelButtonText: 'Cancelar',
                            background: '#FFFFFF',
                            color: '#1e3a8a',
                            iconColor: '#f59e0b',
                            confirmButtonColor: '#2563eb',
                            cancelButtonColor: '#6b7280',
                            customClass: {
                                popup: 'rounded-xl shadow-lg border border-yellow-200',
                                confirmButton: 'swal2-confirm',
                                cancelButton: 'swal2-cancel'
                            },
                            showClass: {
                                popup: 'animate__animated animate__fadeInDown'
                            },
                            hideClass: {
                                popup: 'animate__animated animate__fadeOutUp'
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                vaciarCarritoYAgregar(productId, productName, productPrice);
                            }
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: data.error,
                            background: '#FFFFFF',
                            color: '#1e3a8a',
                            iconColor: '#dc2626',
                            confirmButtonColor: '#dc2626',
                            customClass: {
                                popup: 'rounded-xl shadow-lg border border-red-200',
                                confirmButton: 'swal2-confirm'
                            },
                            showClass: {
                                popup: 'animate__animated animate__fadeInDown'
                            },
                            hideClass: {
                                popup: 'animate__animated animate__fadeOutUp'
                            }
                        });
                    }
                }
            })
            .catch(error => {
                Swal.close();
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo agregar el producto',
                    background: '#FFFFFF',
                    color: '#1e3a8a',
                    iconColor: '#dc2626',
                    confirmButtonColor: '#dc2626',
                    customClass: {
                        popup: 'rounded-xl shadow-lg border border-red-200',
                        confirmButton: 'swal2-confirm'
                    },
                    showClass: {
                        popup: 'animate__animated animate__fadeInDown'
                    },
                    hideClass: {
                        popup: 'animate__animated animate__fadeOutUp'
                    }
                });
            });
        }

        // Función para vaciar carrito y agregar nuevo producto
        function vaciarCarritoYAgregar(productId, productName, productPrice) {
            Swal.fire({
                title: 'Actualizando tu carrito...',
                text: 'Estamos ajustándolo a esta tienda',
                allowOutsideClick: false,
                background: '#FFFFFF',
                color: '#1e3a8a',
                iconColor: '#2563eb',
                customClass: {
                    popup: 'rounded-xl shadow-lg border border-blue-200',
                    confirmButton: 'swal2-confirm'
                },
                showClass: {
                    popup: 'animate__animated animate__fadeInDown'
                },
                hideClass: {
                    popup: 'animate__animated animate__fadeOutUp'
                },
                didOpen: () => { Swal.showLoading(); }
            });

            // Primero vaciar el carrito
            fetch('<?= base_url('carrito/vaciar') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: `${encodeURIComponent(window.CSRF.name)}=${encodeURIComponent(window.CSRF.hash)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Ahora agregar el nuevo producto
                    agregarAlCarrito(productId, productName, productPrice);
                } else {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'No se pudo vaciar el carrito',
                        background: '#FFFFFF',
                        color: '#1e3a8a',
                        iconColor: '#dc2626',
                        confirmButtonColor: '#dc2626',
                        customClass: {
                            popup: 'rounded-xl shadow-lg border border-red-200',
                            confirmButton: 'swal2-confirm'
                        },
                        showClass: {
                            popup: 'animate__animated animate__fadeInDown'
                        },
                        hideClass: {
                            popup: 'animate__animated animate__fadeOutUp'
                        }
                    });
                }
            })
            .catch(error => {
                Swal.close();
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error de conexión',
                    background: '#FFFFFF',
                    color: '#1e3a8a',
                    iconColor: '#dc2626',
                    confirmButtonColor: '#dc2626',
                    customClass: {
                        popup: 'rounded-xl shadow-lg border border-red-200',
                        confirmButton: 'swal2-confirm'
                    },
                    showClass: {
                        popup: 'animate__animated animate__fadeInDown'
                    },
                    hideClass: {
                        popup: 'animate__animated animate__fadeOutUp'
                    }
                });
            });
        }

        // Función para vaciar carrito y agregar desde el modal
        function vaciarCarritoYAgregarModal() {
            if (!currentProduct) return;
            
            Swal.fire({
                title: 'Actualizando tu carrito...',
                text: 'Estamos ajustándolo a esta tienda',
                allowOutsideClick: false,
                background: '#FFFFFF',
                color: '#1e3a8a',
                iconColor: '#2563eb',
                customClass: {
                    popup: 'rounded-xl shadow-lg border border-blue-200',
                    confirmButton: 'swal2-confirm'
                },
                showClass: {
                    popup: 'animate__animated animate__fadeInDown'
                },
                hideClass: {
                    popup: 'animate__animated animate__fadeOutUp'
                },
                didOpen: () => { Swal.showLoading(); }
            });

            // Primero vaciar el carrito
            fetch('<?= base_url('carrito/vaciar') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: `${encodeURIComponent(window.CSRF.name)}=${encodeURIComponent(window.CSRF.hash)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Ahora agregar el nuevo producto desde el modal
                    agregarAlCarritoModal();
                } else {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'No se pudo vaciar el carrito',
                        background: '#FFFFFF',
                        color: '#1e3a8a',
                        iconColor: '#dc2626',
                        confirmButtonColor: '#dc2626',
                        customClass: {
                            popup: 'rounded-xl shadow-lg border border-red-200',
                            confirmButton: 'swal2-confirm'
                        },
                        showClass: {
                            popup: 'animate__animated animate__fadeInDown'
                        },
                        hideClass: {
                            popup: 'animate__animated animate__fadeOutUp'
                        }
                    });
                }
            })
            .catch(error => {
                Swal.close();
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error de conexión',
                    background: '#FFFFFF',
                    color: '#1e3a8a',
                    iconColor: '#dc2626',
                    confirmButtonColor: '#dc2626',
                    customClass: {
                        popup: 'rounded-xl shadow-lg border border-red-200',
                        confirmButton: 'swal2-confirm'
                    },
                    showClass: {
                        popup: 'animate__animated animate__fadeInDown'
                    },
                    hideClass: {
                        popup: 'animate__animated animate__fadeOutUp'
                    }
                });
            });
        }

        // Cargar contador del carrito
        function cargarContadorCarrito() {
            fetch('<?= base_url('carrito/count') ?>')
            .then(response => response.json())
            .then(data => {
                const cartCounter = document.getElementById('cart-counter');
                const mobileCartCounter = document.getElementById('mobile-cart-counter');
                
                if (cartCounter) {
                    cartCounter.textContent = data.count;
                    cartCounter.classList.toggle('hidden', data.count === 0);
                }
                
                if (mobileCartCounter) {
                    mobileCartCounter.textContent = data.count;
                    mobileCartCounter.classList.toggle('hidden', data.count === 0);
                }
            })
            .catch(error => console.error('Error:', error));
        }

        // Cargar contador de favoritos
        function cargarContadorFavoritos() {
            console.log('Iniciando carga de contador de favoritos...');
            fetch('<?= base_url('favorites/count') ?>', {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                console.log('Respuesta del servidor:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Datos del contador:', data);
                const favoritesCount = document.getElementById('favorites-count');
                console.log('Elemento del contador encontrado:', favoritesCount);
                if (favoritesCount) {
                    favoritesCount.textContent = data.count > 99 ? '99+' : data.count;
                    favoritesCount.classList.toggle('hidden', data.count === 0);
                    console.log('Contador actualizado a:', data.count);
                } else {
                    console.error('No se encontró el elemento favorites-count');
                }
            })
            .catch(error => console.error('Error cargando contador:', error));
        }

        // Función para agregar al carrito desde el modal
        function agregarAlCarritoModal() {
            if (!currentProduct) return;
            
            const totalPrice = parseFloat(currentProduct.precio) * currentQuantity;
            
            Swal.fire({
                title: 'Agregando al carrito...',
                text: 'Por favor espere',
                allowOutsideClick: false,
                background: '#FFFFFF',
                color: '#1e3a8a',
                iconColor: '#2563eb',
                customClass: {
                    popup: 'rounded-xl shadow-lg border border-blue-200',
                    confirmButton: 'swal2-confirm'
                },
                showClass: {
                    popup: 'animate__animated animate__fadeInDown'
                },
                hideClass: {
                    popup: 'animate__animated animate__fadeOutUp'
                },
                didOpen: () => { Swal.showLoading(); }
            });

            fetch('<?= base_url('carrito/agregar') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: `${encodeURIComponent(window.CSRF.name)}=${encodeURIComponent(window.CSRF.hash)}&producto_id=${currentProduct.id}&cantidad=${currentQuantity}`
            })
            .then(response => response.json())
            .then(data => {
                Swal.close();
                if (data.success) {
                    // Actualizar contadores
                    const cartCounter = document.getElementById('cart-counter');
                    const mobileCartCounter = document.getElementById('mobile-cart-counter');
                    
                    if (cartCounter) {
                        cartCounter.textContent = data.count;
                        cartCounter.classList.toggle('hidden', data.count === 0);
                    }
                    
                    if (mobileCartCounter) {
                        mobileCartCounter.textContent = data.count;
                        mobileCartCounter.classList.toggle('hidden', data.count === 0);
                    }
                    
                    Swal.fire({
                        icon: 'success',
                        title: '¡Agregado!',
                        text: `${currentQuantity}x ${currentProduct.nombre} añadido al carrito`,
                        timer: 1500,
                        showConfirmButton: false,
                        background: '#FFFFFF',
                        color: '#1e3a8a',
                        iconColor: '#2563eb',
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
                    
                    cerrarModal();
                } else {
                    // Manejar error de stock insuficiente en el modal
                    if (data.error === 'stock_insuficiente') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Stock insuficiente',
                            html: data.message + '<br><br><small class="text-gray-600">Stock disponible: <strong>' + data.stock_disponible + '</strong> unidades</small>',
                            background: '#FFFFFF',
                            color: '#1e3a8a',
                            iconColor: '#f59e0b',
                            confirmButtonColor: '#f59e0b',
                            customClass: {
                                popup: 'rounded-xl shadow-lg border border-yellow-200',
                                confirmButton: 'swal2-confirm'
                            },
                            showClass: {
                                popup: 'animate__animated animate__fadeInDown'
                            },
                            hideClass: {
                                popup: 'animate__animated animate__fadeOutUp'
                            }
                        });
                    }
                    // Manejar error de tienda diferente en el modal
                    else if (data.error === 'tienda_diferente') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Carrito de otra tienda',
                            html: data.message + '<br><br><small class="text-gray-600">¿Deseas reemplazarlo?</small>',
                            showCancelButton: true,
                            confirmButtonText: 'Vaciar y agregar',
                            cancelButtonText: 'Cancelar',
                            background: '#FFFFFF',
                            color: '#1e3a8a',
                            iconColor: '#f59e0b',
                            confirmButtonColor: '#2563eb',
                            cancelButtonColor: '#6b7280',
                            customClass: {
                                popup: 'rounded-xl shadow-lg border border-yellow-200',
                                confirmButton: 'swal2-confirm',
                                cancelButton: 'swal2-cancel'
                            },
                            showClass: {
                                popup: 'animate__animated animate__fadeInDown'
                            },
                            hideClass: {
                                popup: 'animate__animated animate__fadeOutUp'
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                vaciarCarritoYAgregarModal();
                            }
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: data.error,
                            background: '#FFFFFF',
                            color: '#1e3a8a',
                            iconColor: '#dc2626',
                            confirmButtonColor: '#dc2626',
                            customClass: {
                                popup: 'rounded-xl shadow-lg border border-red-200',
                                confirmButton: 'swal2-confirm'
                            },
                            showClass: {
                                popup: 'animate__animated animate__fadeInDown'
                            },
                            hideClass: {
                                popup: 'animate__animated animate__fadeOutUp'
                            }
                        });
                    }
                }
            })
            .catch(error => {
                Swal.close();
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo agregar el producto',
                    background: '#FFFFFF',
                    color: '#1e3a8a',
                    iconColor: '#dc2626',
                    confirmButtonColor: '#dc2626',
                    customClass: {
                        popup: 'rounded-xl shadow-lg border border-red-200',
                        confirmButton: 'swal2-confirm'
                    },
                    showClass: {
                        popup: 'animate__animated animate__fadeInDown'
                    },
                    hideClass: {
                        popup: 'animate__animated animate__fadeOutUp'
                    }
                });
            });
        }

        // Función para comprar ahora
        function comprarAhora() {
            if (!currentProduct) return;
            
            Swal.fire({
                title: '¿Proceder al pago?',
                html: `
                    <div class="text-left">
                        <p class="font-semibold">${currentProduct.nombre}</p>
                        <p class="text-blue-600 font-bold">Cantidad: ${currentQuantity}</p>
                        <p class="text-green-600 font-bold">Total: $${(parseFloat(currentProduct.precio) * currentQuantity).toFixed(2)}</p>
                    </div>
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Proceder al Pago',
                cancelButtonText: 'Cancelar',
                background: '#FFFFFF',
                color: '#1e3a8a',
                iconColor: '#2563eb',
                confirmButtonColor: '#2563eb',
                cancelButtonColor: '#6b7280',
                customClass: {
                    popup: 'rounded-xl shadow-lg border border-blue-200',
                    confirmButton: 'swal2-confirm',
                    cancelButton: 'swal2-cancel'
                },
                showClass: {
                    popup: 'animate__animated animate__fadeInDown'
                },
                hideClass: {
                    popup: 'animate__animated animate__fadeOutUp'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Agregar al carrito y redirigir
                    agregarAlCarritoModal();
                    setTimeout(() => {
                        window.location.href = '<?= base_url('carrito') ?>';
                    }, 1500);
                }
            });
        }

        // Event listeners
        document.addEventListener('DOMContentLoaded', function() {
            // Inicializar AOS
            if (typeof AOS !== 'undefined') {
                AOS.init({ duration: 1000, once: true });
            }

            // Cargar contadores
            cargarContadorCarrito();
            cargarContadorFavoritos();

            // Mejorar la experiencia de búsqueda
            const searchInput = document.querySelector('input[name="buscar"]');
            if (searchInput) {
                // Limpiar búsqueda con tecla Escape
                searchInput.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        this.value = '';
                        this.blur();
                    }
                });

                // Auto-enfoque en el campo de búsqueda si hay un término
                if (searchInput.value) {
                    searchInput.focus();
                    searchInput.select();
                }
            }

            // Inicializar botones de favoritos
            document.querySelectorAll('.favorite-btn').forEach(button => {
                const productId = parseInt(button.getAttribute('data-product-id'));
                const isFavorite = favoriteIds.includes(productId);
                const icon = button.querySelector('i');
                
                if (isFavorite) {
                    icon.className = 'fas fa-heart text-blue-500';
                    button.title = 'Remover de favoritos';
                } else {
                    icon.className = 'fas fa-heart text-gray-400 hover:text-blue-500 transition-colors duration-300';
                    button.title = 'Añadir a favoritos';
                }
            });

            // Botones de agregar
            document.querySelectorAll('.btn-comprar').forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    const productId = this.getAttribute('data-id');
                    const productName = this.getAttribute('data-nombre');
                    const productPrice = this.getAttribute('data-precio');
                    
                    // Agregar directamente al carrito sin confirmación
                    agregarAlCarrito(productId, productName, productPrice);
                });
            });

            // Menú móvil
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            if (mobileMenuButton && mobileMenu) {
                mobileMenuButton.addEventListener('click', () => {
                    mobileMenu.classList.toggle('hidden');
                });
            }

            // Botón volver arriba
            const backToTopButton = document.getElementById('back-to-top');
            if (backToTopButton) {
                window.addEventListener('scroll', () => {
                    backToTopButton.classList.toggle('hidden', window.pageYOffset <= 300);
                });

                backToTopButton.addEventListener('click', () => {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
            }

            // Event listeners del modal
            const modal = document.getElementById('productModal');
            const closeModalBtn = document.getElementById('closeModal');
            const addToCartModalBtn = document.getElementById('addToCartModal');
            const decreaseQuantityBtn = document.getElementById('decreaseQuantity');
            const increaseQuantityBtn = document.getElementById('increaseQuantity');

            // Cerrar modal
            if (closeModalBtn) {
                closeModalBtn.addEventListener('click', cerrarModal);
            }

            // Cerrar modal al hacer clic fuera
            if (modal) {
                modal.addEventListener('click', function(e) {
                    if (e.target === modal) {
                        cerrarModal();
                    }
                });
            }

            // Cerrar modal con tecla Escape
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                    cerrarModal();
                }
            });

            // Botones del modal
            if (addToCartModalBtn) {
                addToCartModalBtn.addEventListener('click', agregarAlCarritoModal);
            }

            // Controles de cantidad
            if (decreaseQuantityBtn) {
                decreaseQuantityBtn.addEventListener('click', function() {
                    if (currentQuantity > 1) {
                        currentQuantity--;
                        document.getElementById('quantityDisplay').textContent = currentQuantity;
                    }
                });
            }

            if (increaseQuantityBtn) {
                increaseQuantityBtn.addEventListener('click', function() {
                    currentQuantity++;
                    document.getElementById('quantityDisplay').textContent = currentQuantity;
                });
            }

        });

    </script>
    <script>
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
                    <div>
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