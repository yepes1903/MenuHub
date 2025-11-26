<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Productos - <?= esc($tienda['tienda_nombre']) ?> | MenuHub</title>
    <link rel="icon" type="image/png" href="<?= base_url('images/Menu.png') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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
        .nav-link[href*='productos']::after {
            width: 100% !important;
            background-color: #2563eb;
        }
    </style>
    <link rel="stylesheet" href="<?= base_url('css/navbar.css') ?>">
</head>

<body class="bg-gray-50 dark:bg-gray-900">
    <!-- Navbar -->
    <nav class="site-navbar bg-white dark:bg-gray-800 shadow-md fixed w-full z-50">
        <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8 mr-64">
            <div class="nav-wrapper flex justify-between h-20">
                <div class="flex items-center">
                    <a href="#" class="flex items-center space-x-3">
                        <span class="ml-64 text-xl font-bold text-primary-800 dark:text-white">
                            <i class="fas fa-store text-accent-600 mr-2"></i>
                            <?= esc($tienda['tienda_nombre']) ?> - <span class="text-accent-600">Productos</span>
                        </span>
                    </a>
                </div>
                <div class="nav-links hidden md:flex items-center space-x-10">
                    <a href="<?= base_url('tienda/dashboard') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Dashboard</a>
                    <a href="<?= base_url('tienda/perfil') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Perfil</a>
                    <a href="<?= base_url('tienda/productos') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Productos</a>
                    <a href="<?= base_url('tienda/pedidos') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Pedidos</a>
                    <a href="<?= base_url('logout') ?>"
                        class="block w-full text-center px-6 py-3 bg-accent-600 text-white rounded-full 
                             hover:bg-accent-700 transform hover:scale-105 transition duration-300 ease-in-out" id="btn-logout">
                        Cerrar sesión
                    </a>
                </div>
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-button" class="nav-toggle text-primary-600 hover:text-primary-800 focus:outline-none">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>
        <!-- Mobile menu -->
        <div id="mobile-menu" class="nav-mobile-panel hidden md:hidden bg-white dark:bg-gray-800 border-t border-gray-200">
            <div class="px-4 py-2 space-y-3">
                <a href="<?= base_url('tienda/dashboard') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Dashboard</a>
                <a href="<?= base_url('tienda/perfil') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Perfil</a>
                <a href="<?= base_url('tienda/productos') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Productos</a>
                <a href="<?= base_url('admin/pedidos') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Pedidos</a>
                <a href="<?= base_url('quemas') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Sitio Web</a>
                <a href="<?= base_url('logout') ?>" class="block py-2 text-red-600 hover:text-red-800">Cerrar Sesión</a>
            </div>
        </div>
    </nav>

    <!-- Separador visual -->
    <div class="h-24 md:h-44"></div>

    <section>
        <div class="max-w-7xl mx-auto mb-10 p-8 bg-white dark:bg-gray-800 rounded-xl shadow-lg">
            <!-- Mensajes de éxito/error -->
            <?php if (session('success')): ?>
                <div class="mb-4 px-4 py-2 rounded-lg bg-green-100 text-green-800 text-sm text-center animate-fade-in">
                    <?= session('success') ?>
                </div>
            <?php endif; ?>
            <?php if (session('error')): ?>
                <div class="mb-4 px-4 py-2 rounded-lg bg-red-100 text-red-800 text-sm text-center animate-fade-in">
                    <?= session('error') ?>
                </div>
            <?php endif; ?>

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-primary-800 dark:text-white">Mis Productos</h2>
                <button onclick="openAddProductModal()" class="px-5 py-2 bg-accent-600 text-white rounded-full hover:bg-accent-700 transition flex items-center gap-2">
                    <i class="fas fa-plus"></i> Añadir producto
                </button>
            </div>

            <!-- Estadísticas -->
            <?php if (isset($productStats)): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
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
                            <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Stock Disp.</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Stock Máx.</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Categoría</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Imagen</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        <?php if (!empty($products)): ?>
                            <?php foreach ($products as $product): ?>
                                <tr>
                                    <td class="px-6 py-4 text-sm"><?= esc($product['id']) ?></td>
                                    <td class="px-6 py-4 text-sm"><?= esc($product['nombre']) ?></td>
                                    <td class="px-6 py-4 text-sm"><?= esc($product['descripcion']) ?></td>
                                    <td class="px-6 py-4 text-sm">$<?= esc($product['precio']) ?></td>
                                    <td class="px-6 py-4 text-sm font-semibold <?= (int)($product['stock'] ?? 0) === 0 ? 'text-red-600' : 'text-primary-800' ?>">
                                        <?= esc($product['stock'] ?? 0) ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-primary-600">
                                        <?= esc($product['stock_minimo'] ?? 0) ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            <?= esc($product['categoria']) ?>
                                        </span>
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
                                        <form action="<?= base_url('tienda/eliminar-producto/' . $product['id']) ?>" method="post" style="display:inline;">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded-full" onclick="return confirm('¿Eliminar este producto?')">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="px-6 py-4 text-center text-gray-500 dark:text-gray-300">No tienes productos registrados.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Modal para crear producto -->
    <div id="addProductModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40 hidden">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-8 w-full max-w-md relative animate-fade-in">
            <button onclick="closeAddProductModal()" class="absolute top-2 right-2 text-gray-400 hover:text-gray-700 text-2xl">&times;</button>
            <h2 class="text-2xl font-bold mb-6 text-primary-800 dark:text-white">Añadir Producto</h2>
            <form id="addProductForm" method="post" action="<?= base_url('tienda/crear-producto') ?>" enctype="multipart/form-data" class="space-y-4">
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
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Stock disponible</label>
                        <input type="number" name="stock" min="0" value="0" class="w-full px-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-600 text-sm" required>
                        <p class="text-xs text-red-600 mt-1 hidden" data-error="add-stock"></p>
                    </div>
                    <div>
                        <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Stock máximo</label>
                        <input type="number" name="stock_minimo" min="0" value="5" class="w-full px-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-600 text-sm" required>
                        <p class="text-xs text-red-600 mt-1 hidden" data-error="add-stock-min"></p>
                    </div>
                </div>
                <div>
                    <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Categoría</label>
                    <select name="categoria" class="w-full px-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-600 text-sm" required>
                        <option value="">Selecciona una categoría</option>
                        <option value="Bebidas">Bebidas</option>
                        <option value="Comida rápida">Comida rápida</option>
                        <option value="Postres">Postres</option>
                        <option value="Snacks">Snacks</option>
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
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Stock disponible</label>
                        <input type="number" name="stock" id="edit-stock" min="0" class="w-full px-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-600 text-sm" required>
                        <p class="text-xs text-red-600 mt-1 hidden" data-error="edit-stock"></p>
                    </div>
                    <div>
                        <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Stock máximo</label>
                        <input type="number" name="stock_minimo" id="edit-stock-minimo" min="0" class="w-full px-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-600 text-sm" required>
                        <p class="text-xs text-red-600 mt-1 hidden" data-error="edit-stock-minimo"></p>
                    </div>
                </div>
                <div>
                    <label class="block text-gray-700 dark:text-gray-200 mb-2 text-sm">Categoría</label>
                    <select name="categoria" id="edit-categoria" class="w-full px-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-600 text-sm" required>
                        <option value="">Selecciona una categoría</option>
                        <option value="Bebidas">Bebidas</option>
                        <option value="Comida rápida">Comida rápida</option>
                        <option value="Postres">Postres</option>
                        <option value="Snacks">Snacks</option>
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
        // Funciones para manejar modales
        function openAddProductModal() {
            document.getElementById('addProductModal').classList.remove('hidden');
        }
        
        function closeAddProductModal() {
            document.getElementById('addProductModal').classList.add('hidden');
        }
        
        function openEditProductModal(product) {
            document.getElementById('edit-id').value = product.id;
            document.getElementById('edit-nombre').value = product.nombre;
            document.getElementById('edit-descripcion').value = product.descripcion;
            document.getElementById('edit-precio').value = product.precio;
            document.getElementById('edit-stock').value = product.stock ?? 0;
            document.getElementById('edit-stock-minimo').value = product.stock_minimo ?? 0;
            document.getElementById('edit-categoria').value = product.categoria;
            document.getElementById('edit-proveedor').value = product.proveedor;
            
            // Cambiar la acción del formulario para enviar al endpoint correcto
            document.getElementById('editProductForm').action = '<?= base_url('tienda/editar-producto/') ?>' + product.id;
            document.getElementById('editProductModal').classList.remove('hidden');
        }
        
        function closeEditProductModal() {
            document.getElementById('editProductModal').classList.add('hidden');
        }

        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });

        // Validación de formularios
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

            if (nombre.length < 2) errores.push('El nombre debe tener al menos 2 caracteres.');
            if (descripcion.length < 10) errores.push('La descripción debe tener al menos 10 caracteres.');
            if (!isFinite(precio) || precio <= 0) errores.push('El precio debe ser un número positivo.');
            if (!categoria) errores.push('Selecciona una categoría.');
            if (!proveedor) errores.push('Selecciona un proveedor.');
            if (!Number.isInteger(stock) || stock < 0) errores.push('El stock disponible debe ser un número entero mayor o igual a 0.');
            if (!Number.isInteger(stockMinimo) || stockMinimo < 0) errores.push('El stock máximo debe ser un número entero mayor o igual a 0.');

            if (imagenInput && imagenInput.files && imagenInput.files[0]) {
                const file = imagenInput.files[0];
                const maxBytes = 3 * 1024 * 1024; // 3MB
                if (!file.type.startsWith('image/')) errores.push('La imagen debe ser un archivo de imagen válido.');
                if (file.size > maxBytes) errores.push('La imagen no debe superar 3 MB.');
            }

            if (errores.length) {
                alert(errores.join('\n'));
                return false;
            }
            return true;
        }

        // Adjuntar validación a los formularios
        const addForm = document.getElementById('addProductForm');
        if (addForm) {
            addForm.addEventListener('submit', function(e) {
                if (!validarProducto(addForm)) {
                    e.preventDefault();
                }
            });
        }

        const editForm = document.getElementById('editProductForm');
        if (editForm) {
            editForm.addEventListener('submit', function(e) {
                if (!validarProducto(editForm)) {
                    e.preventDefault();
                }
            });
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
});
</script>

</body>
</html>

