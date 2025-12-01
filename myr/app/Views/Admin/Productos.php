<!DOCTYPE html>
<html lang="es">
<head>
    <title>Productos - Admin | MenuHub</title>
    <link rel="icon" type="image/png" href="<?= base_url('images/Menu.png') ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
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
        .nav-link[href='<?= base_url('admin/productos') ?>']::after { width: 100% !important; background-color: #2563eb; }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900">
    <!-- Navbar -->
    <nav class="bg-white dark:bg-gray-800 shadow-md fixed w-full z-50">
        <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8 mr-64">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="#" class="flex items-center space-x-3">
                        <span class="ml-64 text-xl font-bold text-primary-800 dark:text-white">
                            Admin -<span class="text-accent-600"> Panel de Productos</span>
                        </span>
                    </a>
                </div>
                <div class="hidden md:flex items-center space-x-10">
                    <a href="<?= base_url('admin') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Dashboard</a>
                    <a href="<?= base_url('admin/usuarios') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Usuarios</a>
                    <a href="<?= base_url('admin/tiendas') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Tiendas</a>
                    <a href="<?= base_url('admin/productos') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Productos</a>
                    <a href="<?= base_url('admin/resenas') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Reseñas</a>
                    <a href="<?= base_url('admin/pedidos') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Pedidos</a>
                    <?php if (session('role') === 'admin'): ?>
                    <div class="relative">
                        <a href="<?= base_url('admin-notifications') ?>" class="flex items-center text-primary-600 hover:text-primary-800 dark:text-white relative" title="Notificaciones Admin">
                            <i class="fas fa-bell text-xl"></i>
                            <?php if (isset($notificationCount) && $notificationCount > 0): ?>
                                <span id="notification-badge" class="absolute -top-2 -right-2 bg-blue-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center"><?= $notificationCount > 99 ? '99+' : $notificationCount ?></span>
                            <?php endif; ?>
                        </a>
                    </div>
                    <?php endif; ?>
                    <a href="<?= base_url('logout') ?>" class="block w-full text-center px-6 py-3 bg-accent-600 text-white rounded-full hover:bg-accent-700 transform hover:scale-105 transition duration-300 ease-in-out" id="btn-logout">Cerrar sesión</a>
                </div>
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-button" class="text-primary-600 hover:text-primary-800 focus:outline-none">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>
        <div id="mobile-menu" class="hidden md:hidden bg-white dark:bg-gray-800 border-t border-gray-200">
            <div class="px-4 py-2 space-y-3">
                <a href="<?= base_url('admin') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Dashboard</a>
                <a href="<?= base_url('admin/usuarios') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Usuarios</a>
                <a href="<?= base_url('admin/tiendas') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Tiendas</a>
                <a href="<?= base_url('admin/productos') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Productos</a>
                <a href="<?= base_url('admin/resenas') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Reseñas</a>
                <a href="<?= base_url('admin/pedidos') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Pedidos</a>
                <?php if (session('role') === 'admin'): ?>
                <a href="<?= base_url('admin-notifications') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Notificaciones <span class="ml-2 bg-blue-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center inline-flex"><?= isset($notificationCount) && $notificationCount > 99 ? '99+' : ($notificationCount ?? 0) ?></span></a>
                <?php endif; ?>
                <a href="<?= base_url('logout') ?>" class="block py-2 text-red-600 hover:text-red-800" id="btn-logout">Cerrar Sesión</a>
            </div>
        </div>
    </nav>


    <div class="h-24 md:h-44"></div>
    <section>
        <div class="max-w-7xl mx-auto mb-10 p-8 bg-white dark:bg-gray-800 rounded-xl shadow-lg">
            <?php if (session('success')): ?>
                <div class="mb-4 px-4 py-3 rounded-lg bg-green-100 dark:bg-green-800 text-green-800 dark:text-green-100 text-sm text-center animate-fade-in border border-green-300 dark:border-green-600">
                    <i class="fas fa-check-circle mr-2"></i><?= session('success') ?>
                </div>
            <?php endif; ?>
            <?php if (session('error')): ?>
                <div class="mb-4 px-4 py-3 rounded-lg bg-red-100 dark:bg-red-800 text-red-800 dark:text-red-100 text-sm text-center animate-fade-in border border-red-300 dark:border-red-600">
                    <i class="fas fa-exclamation-circle mr-2"></i><?= session('error') ?>
                </div>
            <?php endif; ?>
            <?php if (session('errors')): ?>
                <div class="mb-4 px-4 py-3 rounded-lg bg-red-100 dark:bg-red-800 text-red-800 dark:text-red-100 text-sm animate-fade-in border border-red-300 dark:border-red-600">
                    <div class="font-semibold mb-2"><i class="fas fa-exclamation-triangle mr-2"></i>Errores de validación:</div>
                    <ul class="list-disc list-inside space-y-1">
                        <?php foreach (session('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-primary-800 dark:text-white">Gestión de Productos</h2>
                <button onclick="openAddProductModal()" class="px-5 py-2 bg-accent-600 text-white rounded-full hover:bg-accent-700 transition flex items-center gap-2"><i class="fas fa-plus"></i> Añadir producto</button>
            </div>
            <?php if (isset($productStats)): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
                <div class="p-4 rounded-xl bg-primary-50 dark:bg-gray-700">
                    <div class="text-sm text-gray-500 dark:text-gray-300">Total de productos</div>
                    <div class="text-2xl font-bold text-primary-800 dark:text-white"><?= esc($productStats['total'] ?? 0) ?></div>
                </div>
                <div class="p-4 rounded-xl bg-primary-50 dark:bg-gray-700">
                    <div class="text-sm text-gray-500 dark:text-gray-300">Con imagen</div>
                    <div class="text-2xl font-bold text-primary-800 dark:text-white"><?= esc($productStats['with_image'] ?? 0) ?></div>
                </div>
                <div class="p-4 rounded-xl bg-primary-50 dark:bg-gray-700">
                    <div class="text-sm text-gray-500 dark:text-gray-300">Sin imagen</div>
                    <div class="text-2xl font-bold text-primary-800 dark:text-white"><?= esc($productStats['without_image'] ?? 0) ?></div>
                </div>
                <div class="p-4 rounded-xl bg-primary-50 dark:bg-gray-700">
                    <div class="text-sm text-gray-500 dark:text-gray-300">Precio promedio</div>
                    <div class="text-2xl font-bold text-primary-800 dark:text-white">$<?= esc(number_format($productStats['avg_price'] ?? 0, 2)) ?></div>
                </div>
                <div class="p-4 rounded-xl bg-primary-50 dark:bg-gray-700">
                    <div class="text-sm text-gray-500 dark:text-gray-300">Categorías</div>
                    <div class="text-2xl font-bold text-primary-800 dark:text-white"><?= esc(is_countable($productStats['by_category'] ?? []) ? count($productStats['by_category']) : 0) ?></div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Tabla de productos -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-primary-100 dark:bg-primary-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Nombre</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Descripción</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Precio</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Stock</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Tienda</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Imagen</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        <?php if (!empty($products)): ?>
                            <?php foreach ($products as $product): ?>
                                <tr>
                                    <td class="px-6 py-4 text-sm"> <?= esc($product['id']) ?> </td>
                                    <td class="px-6 py-4 text-sm"> <?= esc($product['nombre']) ?> </td>
                                    <td class="px-6 py-4 text-sm"> <?= esc($product['descripcion']) ?> </td>
                                    <td class="px-6 py-4 text-sm"> $<?= esc($product['precio']) ?> </td>
                                    <td class="px-6 py-4 text-sm">
                                        <?php 
                                        $stock = $product['stock'] ?? 0;
                                        $stockMinimo = $product['stock_minimo'] ?? 5;
                                        $estadoStock = $product['estado_stock'] ?? 'disponible';
                                        
                                        // Determinar color según estado
                                        if ($estadoStock === 'agotado') {
                                            $badgeClass = 'bg-red-100 text-red-800';
                                            $icon = 'fa-times-circle';
                                        } elseif ($estadoStock === 'bajo_stock') {
                                            $badgeClass = 'bg-yellow-100 text-yellow-800';
                                            $icon = 'fa-exclamation-triangle';
                                        } else {
                                            $badgeClass = 'bg-green-100 text-green-800';
                                            $icon = 'fa-check-circle';
                                        }
                                        ?>
                                        <div class="flex flex-col gap-1">
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium <?= $badgeClass ?>">
                                                <i class="fas <?= $icon ?> mr-1"></i>
                                                <?= esc($stock) ?> unidades
                                            </span>
                                            <span class="text-xs text-gray-500">Mín: <?= esc($stockMinimo) ?></span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        <?php if (!empty($product['tienda_id']) && isset($tiendas[$product['tienda_id']])): ?>
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                <i class="fas fa-store mr-1"></i>
                                                <?= esc($tiendas[$product['tienda_id']]) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                <i class="fas fa-question-circle mr-1"></i>
                                                Sin tienda
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        <?php if (!empty($product['imagen'])): ?>
                                            <img src="<?= base_url('uploads/' . $product['imagen']) ?>" alt="Imagen" class="h-12 w-12 object-cover rounded-full mx-auto" />
                                        <?php else: ?>
                                            <span class="text-gray-400">Sin imagen</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        <button type="button" class="px-3 py-1 bg-blue-700 text-white rounded-full mr-2" onclick='openEditProductModal(<?= json_encode($product, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>)'>Editar</button>
                                        <form action="<?= base_url('productos/eliminar/' . $product['id']) ?>" method="post" style="display:inline;">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded-full" onclick="return confirm('¿Eliminar este producto?')">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="px-6 py-4 text-center text-gray-500 dark:text-gray-300">No hay productos registrados.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Modal para editar producto -->
    <div id="editProductModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40 hidden">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-8 w-full max-w-md relative animate-fade-in">
            <button onclick="closeEditProductModal()" class="absolute top-2 right-2 text-gray-400 hover:text-gray-700 text-2xl">&times;</button>
            <h2 class="text-2xl font-bold mb-6 text-primary-800 dark:text-white">Editar Producto</h2>
            <form id="editProductForm" method="post" action="#" enctype="multipart/form-data" class="space-y-4">
                <?= csrf_field() ?>
                <input type="hidden" name="id" id="edit-id">
                <div>
                    <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Nombre</label>
                    <input type="text" name="nombre" id="edit-nombre" class="w-full px-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-600 text-sm" required>
                    <p class="text-xs text-red-600 mt-1 hidden" data-error="edit-nombre"></p>
                </div>
                <div>
                    <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Descripción</label>
                    <textarea name="descripcion" id="edit-descripcion" class="w-full px-4 py-2 rounded-2xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-600 text-sm" rows="2" required></textarea>
                    <p class="text-xs text-red-600 mt-1 hidden" data-error="edit-descripcion"></p>
                </div>
                <div>
                    <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Precio</label>
                    <input type="number" name="precio" id="edit-precio" step="0.01" min="0" class="w-full px-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-600 text-sm" required>
                    <p class="text-xs text-red-600 mt-1 hidden" data-error="edit-precio"></p>
                </div>
                <div>
                    <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Categoría</label>
                    <select name="categoria" id="edit-categoria" class="w-full px-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-600 text-sm" required>
                        <option value="">Selecciona una categoría</option>
                        <option value="Bebidas">Bebidas</option>
                        <option value="Comida rápida">Comida rápida</option>
                        <option value="Postres">Postres</option>
                        <option value="Snacks">Snacks</option>
                        <option value="Lacteos">Lacteos</option>
                        <option value="Frutas">Frutas</option>
                        <option value="Verduras">Verduras</option>
                        <option value="Carnes">Carnes</option>
                        <option value="Pescados y Mariscos">Pescados y Mariscos</option>
                        <option value="Lácteos">Lácteos</option>
                        <option value="Panadería y Pastelería">Panadería y Pastelería</option>
                        <option value="Cereales y Granos">Cereales y Granos</option>
                        <option value="Bebidas">Bebidas</option>
                        <option value="Snacks">Snacks</option>
                        <option value="Abarrotes">Abarrotes</option>
                        <option value="Aceites y Grasas">Aceites y Grasas</option>
                        <option value="Salsas y Condimentos">Salsas y Condimentos</option>
                        <option value="Congelados">Congelados</option>
                        <option value="Dulces y Golosinas">Dulces y Golosinas</option>
                        <option value="Higiene Personal">Higiene Personal</option>
                        <option value="Limpieza del Hogar">Limpieza del Hogar</option>
                        <option value="Cuidado del Bebé">Cuidado del Bebé</option>
                        <option value="Mascotas">Mascotas</option>
                        <option value="Productos de Aseo">Productos de Aseo</option>
                        <option value="Bebidas Alcohólicas">Bebidas Alcohólicas</option>
                        <option value="Enlatados y Conservas">Enlatados y Conservas</option>
                        <option value="Despensa">Despensa</option>
                        <option value="Productos Orgánicos">Productos Orgánicos</option>
                        <option value="Salud y Bienestar">Salud y Bienestar</option>
                        <option value="Electrodomésticos">Electrodomésticos</option>
                        <option value="Utensilios de Cocina">Utensilios de Cocina</option>
                        <option value="Papelería y Oficina">Papelería y Oficina</option>
                        <option value="Ropa y Calzado">Ropa y Calzado</option>
                        <option value="Temporada y Festividades">Temporada y Festividades</option>

                    </select>
                    <p class="text-xs text-red-600 mt-1 hidden" data-error="edit-categoria"></p>
                </div>
                <div>
                    <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Proveedor</label>
                    <select name="proveedor" id="edit-proveedor" class="w-full px-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-600 text-sm" required>
                        <option value="">Selecciona un proveedor</option>
                        <option value="Alpina">Alpina</option>
                    <option value="Colanta">Colanta</option>
                    <option value="Postobón">Postobón</option>
                    <option value="Bavaria">Bavaria</option>
                    <option value="Ramo">Ramo</option>
                    <option value="Noel">Noel</option>
                    <option value="Zenú">Zenú</option>
                    <option value="Doria">Doria</option>
                    <option value="Familia">Familia</option>
                    <option value="La Fina">La Fina</option>
                    <option value="Alquería">Alquería</option>
                    <option value="Super de Alimentos">Super de Alimentos</option>
                    <option value="Sello Rojo">Sello Rojo</option>
                    <option value="Café Águila Roja">Café Águila Roja</option>
                    <option value="Nutresa">Nutresa</option>
                    <option value="Fruco">Fruco</option>
                    <option value="Pasta La Muñeca">Pasta La Muñeca</option>
                    <option value="Bimbo Colombia">Bimbo Colombia</option>
                    <option value="Aceite Premier">Aceite Premier</option>
                    <option value="Comapan">Comapan</option>
                    <option value="Corona">Corona</option>
                    <option value="Colombina">Colombina</option>
                    <option value="Clover">Clover</option>
                    <option value="La Constancia">La Constancia</option>
                    <option value="Harina Haz de Oros">Harina Haz de Oros</option>
                    <option value="Jet">Jet</option>
                    <option value="Yupi">Yupi</option>
                    <option value="Leona">Leona</option>
                    <option value="Brisa">Brisa</option>
                    <option value="Toning">Toning</option>

                    </select>
                    <p class="text-xs text-red-600 mt-1 hidden" data-error="edit-proveedor"></p>
                </div>
                <?php if (session('role') === 'admin'): ?>
                <div>
                    <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Tienda</label>
                    <select name="tienda_id" id="edit-tienda_id" class="w-full px-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-600 text-sm">
                        <option value="">Selecciona una tienda (opcional)</option>
                        <?php 
                        $tiendaModel = new \App\Models\TiendaModel();
                        $tiendasActivas = $tiendaModel->getTiendasActivas();
                        foreach ($tiendasActivas as $tienda): 
                        ?>
                            <option value="<?= esc($tienda['id']) ?>"><?= esc($tienda['tienda_nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <p class="text-xs text-gray-500 mt-1">Deja vacío si el producto no pertenece a una tienda específica</p>
                    <p class="text-xs text-red-600 mt-1 hidden" data-error="edit-tienda_id"></p>
                </div>
                <?php endif; ?>
                <div>
                    <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Stock Disponible</label>
                    <input type="number" name="stock" id="edit-stock" min="0" class="w-full px-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-600 text-sm" required>
                    <p class="text-xs text-gray-500 mt-1">Cantidad disponible en inventario</p>
                    <p class="text-xs text-red-600 mt-1 hidden" data-error="edit-stock"></p>
                </div>
                <div>
                    <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Stock Mínimo</label>
                    <input type="number" name="stock_minimo" id="edit-stock_minimo" min="0" class="w-full px-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-600 text-sm" required>
                    <p class="text-xs text-gray-500 mt-1">Alerta cuando el stock esté por debajo de este valor</p>
                    <p class="text-xs text-red-600 mt-1 hidden" data-error="edit-stock_minimo"></p>
                </div>
                <div>
                    <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Imagen (opcional)</label>
                    <input type="file" name="imagen" accept="image/*" class="w-full text-sm">
                    <p class="text-xs text-red-600 mt-1 hidden" data-error="edit-imagen"></p>
                </div>
                <div class="flex justify-end gap-4 mt-4">
                    <button type="button" onclick="closeEditProductModal()" class="px-4 py-2 bg-gray-400 text-white rounded-full hover:bg-gray-500 transition">Cancelar</button>
                    <button type="submit" class="px-4 py-2 bg-accent-600 text-white rounded-full hover:bg-accent-700 transition">Actualizar</button>
                </div>
            </form>
        </div>
    </div>
<script>
    function openEditProductModal(product) {
        document.getElementById('edit-id').value = product.id;
        document.getElementById('edit-nombre').value = product.nombre;
        document.getElementById('edit-descripcion').value = product.descripcion;
        document.getElementById('edit-precio').value = product.precio;
        document.getElementById('edit-categoria').value = product.categoria;
        document.getElementById('edit-proveedor').value = product.proveedor;
        
        // Establecer la tienda si existe
        const tiendaSelect = document.getElementById('edit-tienda_id');
        if (tiendaSelect) {
            tiendaSelect.value = product.tienda_id || '';
        }
        
        // Establecer valores de stock
        document.getElementById('edit-stock').value = product.stock || 0;
        document.getElementById('edit-stock_minimo').value = product.stock_minimo || 5;
        
        // Cambiar la acción del formulario para enviar al endpoint correcto (URL absoluta)
        document.getElementById('editProductForm').action = '<?= base_url('productos/editar/') ?>' + product.id;
        document.getElementById('editProductModal').classList.remove('hidden');
    }  // <-- Esta llave estaba faltando
    
    function closeEditProductModal() {
        document.getElementById('editProductModal').classList.add('hidden');
    }
</script>
    
    <div id="addProductModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40 hidden">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-8 w-full max-w-md relative animate-fade-in">
            <button onclick="closeAddProductModal()" class="absolute top-2 right-2 text-gray-400 hover:text-gray-700 text-2xl">&times;</button>
            <h2 class="text-2xl font-bold mb-6 text-primary-800 dark:text-white">Añadir Producto</h2>
                    <form id="addProductForm" method="post" action="<?= base_url('productos/agregar') ?>" enctype="multipart/form-data" class="space-y-4">
    <?= csrf_field() ?>
    <div>
        <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Nombre</label>
        <input type="text" name="nombre" minlength="2" maxlength="100" class="w-full px-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-600 text-sm" required>
        <p class="text-xs text-red-600 mt-1 hidden" data-error="add-nombre"></p>
    </div>
    <div>
        <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Descripción</label>
        <textarea name="descripcion" minlength="10" class="w-full px-4 py-2 rounded-2xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-600 text-sm" rows="2" required></textarea>
        <p class="text-xs text-red-600 mt-1 hidden" data-error="add-descripcion"></p>
    </div>
    <div>
        <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Precio</label>
        <input type="number" name="precio" step="0.01" min="0.01" class="w-full px-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-600 text-sm" required>
        <p class="text-xs text-red-600 mt-1 hidden" data-error="add-precio"></p>
    </div>
            <div>
    <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Categoría</label>
    <select name="categoria" class="w-full px-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-600 text-sm" required>
        <option value="">Selecciona una categoría</option>
        <option value="Bebidas">Bebidas</option>
        <option value="Comida rápida">Comida rápida</option>
        <option value="Postres">Postres</option>
        <option value="Snacks">Snacks</option>
        <option value="Frutas">Frutas</option>
        <option value="Verduras">Verduras</option>
        <option value="Carnes">Carnes</option>
        <option value="Pescados y Mariscos">Pescados y Mariscos</option>
        <option value="Lácteos">Lácteos</option>
        <option value="Panadería y Pastelería">Panadería y Pastelería</option>
        <option value="Cereales y Granos">Cereales y Granos</option>
        <option value="Bebidas">Bebidas</option>
        <option value="Snacks">Snacks</option>
        <option value="Abarrotes">Abarrotes</option>
        <option value="Aceites y Grasas">Aceites y Grasas</option>
        <option value="Salsas y Condimentos">Salsas y Condimentos</option>
        <option value="Congelados">Congelados</option>
        <option value="Dulces y Golosinas">Dulces y Golosinas</option>
        <option value="Higiene Personal">Higiene Personal</option>
        <option value="Limpieza del Hogar">Limpieza del Hogar</option>
        <option value="Cuidado del Bebé">Cuidado del Bebé</option>
        <option value="Mascotas">Mascotas</option>
        <option value="Productos de Aseo">Productos de Aseo</option>
        <option value="Bebidas Alcohólicas">Bebidas Alcohólicas</option>
        <option value="Enlatados y Conservas">Enlatados y Conservas</option>
        <option value="Despensa">Despensa</option>
        <option value="Productos Orgánicos">Productos Orgánicos</option>
        <option value="Salud y Bienestar">Salud y Bienestar</option>
        <option value="Electrodomésticos">Electrodomésticos</option>
        <option value="Utensilios de Cocina">Utensilios de Cocina</option>
        <option value="Papelería y Oficina">Papelería y Oficina</option>
        <option value="Ropa y Calzado">Ropa y Calzado</option>
        <option value="Temporada y Festividades">Temporada y Festividades</option>

        <!-- Agrega más opciones según tu necesidad -->
    </select>
    <p class="text-xs text-red-600 mt-1 hidden" data-error="add-categoria"></p>
</div>
<div>
    <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Proveedor</label>
    <select name="proveedor" class="w-full px-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-600 text-sm" required>
        <option value="">Selecciona un proveedor</option>

        <option value="Alpina">Alpina</option>
        <option value="Colanta">Colanta</option>
        <option value="Postobón">Postobón</option>
        <option value="Bavaria">Bavaria</option>
        <option value="Ramo">Ramo</option>
        <option value="Noel">Noel</option>
        <option value="Zenú">Zenú</option>
        <option value="Doria">Doria</option>
        <option value="Familia">Familia</option>
        <option value="La Fina">La Fina</option>
        <option value="Alquería">Alquería</option>
        <option value="Super de Alimentos">Super de Alimentos</option>
        <option value="Sello Rojo">Sello Rojo</option>
        <option value="Café Águila Roja">Café Águila Roja</option>
        <option value="Nutresa">Nutresa</option>
        <option value="Fruco">Fruco</option>
        <option value="Pasta La Muñeca">Pasta La Muñeca</option>
        <option value="Bimbo Colombia">Bimbo Colombia</option>
        <option value="Aceite Premier">Aceite Premier</option>
        <option value="Comapan">Comapan</option>
        <option value="Corona">Corona</option>
        <option value="Colombina">Colombina</option>
        <option value="Clover">Clover</option>
        <option value="La Constancia">La Constancia</option>
        <option value="Harina Haz de Oros">Harina Haz de Oros</option>
        <option value="Jet">Jet</option>
        <option value="Yupi">Yupi</option>
        <option value="Leona">Leona</option>
        <option value="Brisa">Brisa</option>
        <option value="Toning">Toning</option>

    </select>
    <p class="text-xs text-red-600 mt-1 hidden" data-error="add-proveedor"></p>
</div>
<?php if (session('role') === 'admin'): ?>
<div>
    <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Tienda</label>
    <select name="tienda_id" class="w-full px-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-600 text-sm">
        <option value="">Selecciona una tienda (opcional)</option>
        <?php 
        $tiendaModel = new \App\Models\TiendaModel();
        $tiendasActivas = $tiendaModel->getTiendasActivas();
        foreach ($tiendasActivas as $tienda): 
        ?>
            <option value="<?= esc($tienda['id']) ?>"><?= esc($tienda['tienda_nombre']) ?></option>
        <?php endforeach; ?>
    </select>
    <p class="text-xs text-gray-500 mt-1">Deja vacío si el producto no pertenece a una tienda específica</p>
    <p class="text-xs text-red-600 mt-1 hidden" data-error="add-tienda_id"></p>
</div>
<?php endif; ?>
    <div>
        <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Stock Disponible</label>
        <input type="number" name="stock" min="0" value="0" class="w-full px-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-600 text-sm" required>
        <p class="text-xs text-gray-500 mt-1">Cantidad disponible en inventario</p>
        <p class="text-xs text-red-600 mt-1 hidden" data-error="add-stock"></p>
    </div>
    <div>
        <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Stock Mínimo</label>
        <input type="number" name="stock_minimo" min="0" value="5" class="w-full px-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-600 text-sm" required>
        <p class="text-xs text-gray-500 mt-1">Alerta cuando el stock esté por debajo de este valor</p>
        <p class="text-xs text-red-600 mt-1 hidden" data-error="add-stock_minimo"></p>
    </div>
    <div>
        <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Imagen</label>
        <input type="file" name="imagen" accept="image/*" class="w-full text-sm">
        <p class="text-xs text-gray-500 mt-1">Opcional. Máx 3 MB. Formatos: JPG, PNG, JPEG, WEBP.</p>
        <p class="text-xs text-red-600 mt-1 hidden" data-error="add-imagen"></p>
    </div>
    <div class="flex justify-end gap-4 mt-4">
        <button type="button" onclick="closeAddProductModal()" class="px-4 py-2 bg-gray-400 text-white rounded-full hover:bg-gray-500 transition">Cancelar</button>
        <button type="submit" class="px-4 py-2 bg-accent-600 text-white rounded-full hover:bg-accent-700 transition">Guardar</button>
    </div>
</form>
        </div>
    </div>
    <script>
        function openAddProductModal() {
            document.getElementById('addProductModal').classList.remove('hidden');
        }
        function closeAddProductModal() {
            document.getElementById('addProductModal').classList.add('hidden');
        }
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
    </script>
    <script>
        // Validación de formularios de producto (crear y editar)
        function validarProducto(form) {
            const nombre = form.querySelector('[name="nombre"]').value.trim();
            const descripcion = form.querySelector('[name="descripcion"]').value.trim();
            const precio = parseFloat(form.querySelector('[name="precio"]').value);
            const categoria = form.querySelector('[name="categoria"]').value;
            const proveedor = form.querySelector('[name="proveedor"]').value;
            const stockInput = form.querySelector('[name="stock"]');
            const stockMinInput = form.querySelector('[name="stock_minimo"]');
            const stock = stockInput ? parseInt(stockInput.value, 10) : 0;
            const stockMinimo = stockMinInput ? parseInt(stockMinInput.value, 10) : 0;
            const imagenInput = form.querySelector('[name="imagen"]');
            const errores = [];

            // Validar nombre (sin espacios al inicio o al final, pero permite espacios en el medio)
            const nombreTrimmed = nombre.trim();
            const hasLeadingSpace = nombre.length > 0 && nombre[0] === ' ';
            const hasTrailingSpace = nombre.length > 0 && nombre[nombre.length - 1] === ' ';
            
            if (hasLeadingSpace || hasTrailingSpace) {
                errores.push('El nombre no puede tener espacios al inicio o al final.');
            }
            if (nombreTrimmed.length < 2) {
                errores.push('El nombre debe tener al menos 2 caracteres.');
            } else if (nombreTrimmed.length > 100) {
                errores.push('El nombre no puede exceder 100 caracteres.');
            }

            // Validar descripción
            if (descripcion.length < 10) {
                errores.push('La descripción debe tener al menos 10 caracteres.');
            } else if (descripcion.length > 500) {
                errores.push('La descripción no puede exceder 500 caracteres.');
            }

            // Validar precio
            if (!isFinite(precio) || precio <= 0) {
                errores.push('El precio debe ser un número mayor a 0.');
            }

            // Validar categoría
            if (!categoria) {
                errores.push('Debes seleccionar una categoría.');
            }

            // Validar proveedor
            if (!proveedor) {
                errores.push('Debes seleccionar un proveedor.');
            }

            // Validar stock
            if (stockInput) {
                if (isNaN(stock) || stock < 0) {
                    errores.push('El stock disponible debe ser un número entero mayor o igual a 0.');
                }
            }

            // Validar stock mínimo (stock máximo)
            if (stockMinInput) {
                if (isNaN(stockMinimo) || stockMinimo < 0) {
                    errores.push('El stock máximo debe ser un número entero mayor o igual a 0.');
                } else if (stock > stockMinimo) {
                    errores.push('El stock disponible no puede ser mayor que el stock máximo.');
                }
            }

            // Validar imagen
            if (imagenInput && imagenInput.files && imagenInput.files[0]) {
                const file = imagenInput.files[0];
                const maxBytes = 3 * 1024 * 1024; // 3MB
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
                
                if (!allowedTypes.includes(file.type)) {
                    errores.push('La imagen debe ser JPG, JPEG, PNG o WEBP.');
                }
                if (file.size > maxBytes) {
                    errores.push('La imagen no debe superar 3 MB.');
                }
            }

            if (errores.length) {
                Swal.fire({
                    icon: 'error',
                    title: 'Errores de validación',
                    html: errores.map(e => `• ${e}`).join('<br>'),
                    confirmButtonText: 'Entendido',
                    confirmButtonColor: '#2563eb'
                });
                return false;
            }
            return true;
        }

        function setFieldError(form, fieldSelector, errorSelector, message) {
            const field = form.querySelector(fieldSelector);
            const err = form.querySelector(`[data-error="${errorSelector}"]`);
            if (!field || !err) return;
            if (message) {
                err.textContent = message;
                err.classList.remove('hidden');
                field.classList.add('border-red-400');
            } else {
                err.textContent = '';
                err.classList.add('hidden');
                field.classList.remove('border-red-400');
            }
        }

        function attachRealtimeValidation(form, prefix) {
            if (!form) return;
            const nombreEl = form.querySelector('[name="nombre"]');
            const descripcionEl = form.querySelector('[name="descripcion"]');
            const precioEl = form.querySelector('[name="precio"]');
            const categoriaEl = form.querySelector('[name="categoria"]');
            const proveedorEl = form.querySelector('[name="proveedor"]');
            const stockEl = form.querySelector('[name="stock"]');
            const stockMinEl = form.querySelector('[name="stock_minimo"]');
            const imagenEl = form.querySelector('[name="imagen"]');

            if (nombreEl) nombreEl.addEventListener('blur', () => {
                // Solo al perder el foco, eliminar espacios al inicio y al final
                let v = nombreEl.value;
                const trimmed = v.trim();
                if (v !== trimmed) {
                    nombreEl.value = trimmed;
                    v = trimmed;
                }
            });
            
            if (nombreEl) nombreEl.addEventListener('input', () => {
                let v = nombreEl.value;
                // Verificar si tiene espacios al inicio o al final
                const hasLeadingSpace = v.length > 0 && v[0] === ' ';
                const hasTrailingSpace = v.length > 0 && v[v.length - 1] === ' ';
                let msg = '';
                if (hasLeadingSpace || hasTrailingSpace) {
                    msg = 'No se permiten espacios al inicio o al final.';
                } else if (v.trim().length < 2) {
                    msg = 'Mínimo 2 caracteres.';
                } else if (v.trim().length > 100) {
                    msg = 'Máximo 100 caracteres.';
                }
                setFieldError(form, '[name="nombre"]', `${prefix}-nombre`, msg);
            });
            
            if (descripcionEl) descripcionEl.addEventListener('input', () => {
                const v = descripcionEl.value.trim();
                let msg = '';
                if (v.length < 10) msg = 'Mínimo 10 caracteres.';
                else if (v.length > 500) msg = 'Máximo 500 caracteres.';
                setFieldError(form, '[name="descripcion"]', `${prefix}-descripcion`, msg);
            });
            
            if (precioEl) precioEl.addEventListener('input', () => {
                const v = parseFloat(precioEl.value);
                setFieldError(form, '[name="precio"]', `${prefix}-precio`, (!isFinite(v) || v <= 0) ? 'Debe ser un número mayor a 0.' : '');
            });
            
            if (categoriaEl) categoriaEl.addEventListener('change', () => {
                setFieldError(form, '[name="categoria"]', `${prefix}-categoria`, !categoriaEl.value ? 'Selecciona una categoría.' : '');
            });
            
            if (proveedorEl) proveedorEl.addEventListener('change', () => {
                setFieldError(form, '[name="proveedor"]', `${prefix}-proveedor`, !proveedorEl.value ? 'Selecciona un proveedor.' : '');
            });

            // Validación de stock disponible
            if (stockEl) stockEl.addEventListener('input', () => {
                const stock = parseInt(stockEl.value, 10);
                let msg = '';
                if (isNaN(stock) || stock < 0) {
                    msg = 'Debe ser un número entero mayor o igual a 0.';
                } else if (stockMinEl) {
                    const stockMin = parseInt(stockMinEl.value, 10);
                    if (!isNaN(stockMin) && stock > stockMin) {
                        msg = 'No puede ser mayor que el stock máximo.';
                    }
                }
                setFieldError(form, '[name="stock"]', `${prefix}-stock`, msg);
            });

            // Validación de stock mínimo (stock máximo)
            if (stockMinEl) stockMinEl.addEventListener('input', () => {
                const stockMin = parseInt(stockMinEl.value, 10);
                const stock = stockEl ? parseInt(stockEl.value, 10) : 0;
                let msg = '';
                if (isNaN(stockMin) || stockMin < 0) {
                    msg = 'Debe ser un número entero mayor o igual a 0.';
                } else if (!isNaN(stock) && stock > stockMin) {
                    msg = 'El stock disponible no puede ser mayor que el stock máximo.';
                }
                setFieldError(form, '[name="stock_minimo"]', `${prefix}-stock_minimo`, msg);
                
                // También validar el stock disponible cuando cambia el máximo
                if (stockEl && !isNaN(stock) && stock > stockMin) {
                    setFieldError(form, '[name="stock"]', `${prefix}-stock`, 'No puede ser mayor que el stock máximo.');
                }
            });
            
            if (imagenEl) imagenEl.addEventListener('change', () => {
                const file = imagenEl.files && imagenEl.files[0];
                let msg = '';
                if (file) {
                    const maxBytes = 3 * 1024 * 1024;
                    const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
                    if (!allowedTypes.includes(file.type)) {
                        msg = 'Debe ser JPG, JPEG, PNG o WEBP.';
                    } else if (file.size > maxBytes) {
                        msg = 'Máximo 3 MB.';
                    }
                }
                setFieldError(form, '[name="imagen"]', `${prefix}-imagen`, msg);
            });
        }

        const addForm = document.getElementById('addProductForm');
        if (addForm) {
            addForm.addEventListener('submit', function(e) {
                if (!validarProducto(addForm)) {
                    e.preventDefault();
                }
            });
            attachRealtimeValidation(addForm, 'add');
        }

        const editForm = document.getElementById('editProductForm');
        if (editForm) {
            editForm.addEventListener('submit', function(e) {
                if (!validarProducto(editForm)) {
                    e.preventDefault();
                }
            });
            attachRealtimeValidation(editForm, 'edit');
        }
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

  // Función para actualizar el badge de notificaciones (solo para admin)
  <?php if (session('role') === 'admin'): ?>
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
  <?php endif; ?>
});
</script>
</body>
</html>
