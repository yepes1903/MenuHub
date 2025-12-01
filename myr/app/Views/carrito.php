<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito - MenuHub</title>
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <!-- Dark Mode CSS -->
    <link rel="stylesheet" href="<?= base_url('css/dark-mode.css') ?>">

    <style>
        body { font-family: 'Montserrat', sans-serif; }
        .cart-item { transition: all 0.3s ease; }
        .cart-item:hover { transform: translateY(-2px); box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); }
        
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
        .quantity-btn { width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; }
        .nav-link { position: relative; font-weight: 500; }
        .nav-link::after { content: ''; position: absolute; width: 0; height: 2px; bottom: -4px; left: 0; background-color: #2563eb; transition: width 0.3s ease; }
        .nav-link:hover::after { width: 100%; }
        .delivery-option {
            border: 2px solid #e2e8f0;
            border-radius: 999px;
            padding: 0.75rem 1rem;
            font-weight: 600;
            text-align: center;
            transition: all 0.2s ease;
            color: #1e293b;
            background-color: #fff;
        }
        .delivery-option-active {
            border-color: #2563eb;
            background-color: #2563eb;
            color: #fff;
            box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.25);
        }
        
        /* Estilos para el menú hamburguesa */
        .mobile-menu {
            transition: all 0.3s ease;
            max-height: 0;
            overflow: hidden;
        }
        .mobile-menu.open {
            max-height: 500px;
        }
        .hamburger-line {
            transition: all 0.3s ease;
        }
        .hamburger.active .hamburger-line:nth-child(1) {
            transform: rotate(45deg) translate(5px, 5px);
        }
        .hamburger.active .hamburger-line:nth-child(2) {
            opacity: 0;
        }
        .hamburger.active .hamburger-line:nth-child(3) {
            transform: rotate(-45deg) translate(7px, -6px);
        }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900">
    <nav class="bg-white dark:bg-gray-800 shadow-md fixed w-full z-50">
        <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="#" class="flex items-center space-x-3">
                        <span class="text-xl font-bold text-primary-800 dark:text-white">
                            Carrito - <span class="text-accent-600"><?= esc(session('username')) ?></span>
                        </span>
                    </a>
                </div>
                
                <!-- Menú para escritorio -->
                <div class="hidden md:flex items-center space-x-8 mr-62">
                    <a href="<?= base_url('quemas') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Inicio</a>
                    <a href="<?= base_url('productos') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Productos</a>
                    <a href="<?= base_url('locales') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Locales</a>
                    <a href="<?= base_url('resenas') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Reseñas</a>
                    <a href="<?= base_url('quemas') ?>" class="px-6 py-3 rounded-full bg-accent-600 text-white hover:bg-accent-700">Volver</a>
                    <a href="<?= base_url('profile/edit') ?>" class="px-6 py-3 rounded-full border-2 border-accent-600 text-accent-600 hover:bg-accent-50 relative">
                        Perfil
                        <span id="profile-notification-badge" class="absolute -top-1 -right-1 bg-blue-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center hidden">0</span>
                    </a>
                </div>
                
                <!-- Icono del juego -->
                <a href="<?= base_url('juegos/1') ?>" class="ml-16 flex items-center justify-center text-accent-600 hover:text-accent-800 relative">
                    <i class="fas fa-dice text-2xl"></i>
                </a>
                
                <!-- Botón hamburguesa para móvil -->
                <div class="md:hidden flex items-center">
                    <button id="hamburger-btn" class="hamburger flex flex-col justify-center items-center w-10 h-10">
                        <span class="hamburger-line bg-gray-800 dark:bg-white block w-6 h-0.5 mb-1.5"></span>
                        <span class="hamburger-line bg-gray-800 dark:bg-white block w-6 h-0.5 mb-1.5"></span>
                        <span class="hamburger-line bg-gray-800 dark:bg-white block w-6 h-0.5"></span>
                    </button>
                </div>
            </div>
            
            <!-- Menú móvil -->
            <div id="mobile-menu" class="mobile-menu md:hidden bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
                <div class="py-4 space-y-4 px-4">
                    <a href="<?= base_url('quemas') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white font-medium">Inicio</a>
                    <a href="<?= base_url('productos') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white font-medium">Productos</a>
                    <a href="<?= base_url('locales') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white font-medium">Locales</a>
                    <a href="<?= base_url('resenas') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white font-medium">Reseñas</a>
                </div>
            </div>
        </div>
    </nav>

    <section class="py-16 bg-gray-50 dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-32">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-3xl font-bold text-primary-800 dark:text-white">Tu Carrito de Compras</h2>
                <?php if (isset($currentOrder) && $currentOrder): ?>
                <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                    <div class="flex items-center">
                        <i class="fas fa-shopping-cart text-blue-600 mr-2"></i>
                        <div>
                            <p class="text-sm font-medium text-blue-800 dark:text-blue-200">Pedido en Proceso</p>
                            <p class="text-xs text-blue-600 dark:text-blue-300">ID: #<?= esc($currentOrder['id']) ?></p>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-4">
                    <?php if (empty($items)): ?>
                    <div class="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-md">
                        <p class="text-gray-600 dark:text-gray-300">Tu carrito está vacío</p>
                        <a href="<?= base_url('productos') ?>" class="mt-4 inline-block px-6 py-2 bg-accent-600 text-white rounded-full hover:bg-accent-700">
                            Ver productos
                        </a>
                    </div>
                    <?php else: ?>
                        <?php foreach ($items as $item): ?>
                        <div class="cart-item bg-white dark:bg-gray-800 rounded-lg p-4 shadow-md flex items-center" data-item-id="<?= $item['id'] ?>">
                            <img src="<?= base_url('uploads/' . $item['imagen']) ?>" 
                                alt="<?= esc($item['nombre']) ?>" 
                                class="w-20 h-20 object-cover rounded-lg"
                                onerror="this.src='https://via.placeholder.com/80x80/3B82F6/FFFFFF?text=Producto'">
                            
                            <div class="ml-4 flex-grow">
                                <h3 class="text-lg font-semibold text-gray-800 dark:text-white"><?= esc($item['nombre']) ?></h3>
                                <p class="text-accent-600 font-bold item-price" data-item-id="<?= $item['id'] ?>">$<?= number_format($item['precio'] * $item['cantidad'], 2) ?></p>
                                <p class="text-gray-500 text-sm">Precio unitario: $<?= number_format($item['precio'], 2) ?></p>
                                
                                <div class="flex items-center mt-2">
                                    <button class="quantity-btn bg-gray-200 dark:bg-gray-700 rounded-l-full" 
                                            onclick="updateQuantity(<?= $item['id'] ?>, -1)">
                                        -
                                    </button>
                                    <span class="px-4 bg-gray-100 dark:bg-gray-600 quantity-value" data-item-id="<?= $item['id'] ?>"><?= $item['cantidad'] ?></span>
                                    <button class="quantity-btn bg-gray-200 dark:bg-gray-700 rounded-r-full" 
                                            onclick="updateQuantity(<?= $item['id'] ?>, 1)">
                                        +
                                    </button>
                                    
                                    <button onclick="removeItem(<?= $item['id'] ?>)" 
                                            class="ml-4 text-red-500 hover:text-red-700">
                                        <i class="fas fa-trash"></i> Eliminar
                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-md h-fit sticky top-4">
                    <h3 class="text-xl font-bold text-primary-800 dark:text-white mb-4">Resumen del Pedido</h3>
                    
                    <?php if (isset($currentOrder) && $currentOrder): ?>
                    <div class="mb-4 p-3 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                            <span class="text-sm font-medium text-blue-800 dark:text-blue-200">Estado del Pedido</span>
                        </div>
                        <p class="text-xs text-blue-600 dark:text-blue-300">
                            Tu pedido se crea automáticamente cuando agregas productos. 
                            Los cambios se sincronizan en tiempo real.
                        </p>
                    </div>
                    <?php endif; ?>
                    
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-300">Subtotal</span>
                            <span class="font-medium dark:text-white" id="subtotal">$<?= number_format($subtotal, 2) ?></span>
                        </div>
                        
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-300 ">Envío</span>
                            <span class="font-medium dark:text-white" id="shipping-cost">$<?= number_format(($deliveryMethod === 'pickup') ? 0 : $shippingCost, 2) ?></span>
                        </div>

                        <div class="mt-5">
                            <p class="text-sm font-semibold text-primary-700 dark:text-gray-200 mb-2">¿Cómo deseas recibir tu pedido?</p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3" id="cartDeliveryOptions">
                                <button type="button" class="delivery-option" data-cart-delivery="delivery">
                                    <i class="fas fa-truck"></i> Envío a domicilio
                                </button>
                                <button type="button" class="delivery-option" data-cart-delivery="pickup">
                                    <i class="fas fa-store"></i> Recoger en tienda
                                </button>
                            </div>
                            <div id="cartDeliveryAddressWrapper" class="mt-4">
                                <label class="text-xs text-gray-500 dark:text-gray-300 mb-1 block">Dirección / referencias para el envío</label>
                                <textarea id="cartDeliveryAddress" class="w-full rounded-2xl border border-gray-300 dark:border-gray-600 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-accent-500 dark:bg-gray-700 dark:text-white" rows="2"><?= esc($deliveryAddress ?? '') ?></textarea>
                            </div>
                            <div id="cartPickupInfo" class="mt-3 text-sm text-primary-600 dark:text-primary-300 hidden">
                                Recogerás tu pedido en el showroom asignado. Te avisaremos cuando esté listo.
                            </div>
                            <div class="mt-3">
                                <label class="text-xs text-gray-500 dark:text-gray-300 mb-1 block">Notas para la tienda</label>
                                <textarea id="cartDeliveryNote" class="w-full rounded-2xl border border-gray-300 dark:border-gray-600 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-accent-500 dark:bg-gray-700 dark:text-white" rows="2"><?= esc($deliveryNote ?? '') ?></textarea>
                            </div>
                        </div>
                        
                        <div class="border-t border-gray-200 dark:border-gray-700 my-3"></div>
                        
                        <div class="flex justify-between text-lg font-bold">
                            <span class="dark:text-white">Total</span>
                            <span class="text-accent-600" id="total">$<?= number_format($total, 2) ?></span>
                        </div>
                        
                        <button onclick="procederPago()" class="w-full mt-6 px-6 py-3 bg-accent-600 text-white rounded-full hover:bg-accent-700 font-medium">
                            Proceder al Pago
                        </button>
                        
                        <?php if (isset($currentOrder) && $currentOrder): ?>
                        <div class="mt-4 p-3 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-check-circle text-green-600 mr-2"></i>
                                <span class="text-sm text-green-800 dark:text-green-200">
                                    Pedido sincronizado con el admin y la tienda
                                </span>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
    // Funcionalidad del menú hamburguesa
    document.addEventListener('DOMContentLoaded', function() {
        const hamburgerBtn = document.getElementById('hamburger-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        
        if (hamburgerBtn && mobileMenu) {
            hamburgerBtn.addEventListener('click', function() {
                this.classList.toggle('active');
                mobileMenu.classList.toggle('open');
            });
            
            // Cerrar menú al hacer clic en un enlace
            const mobileLinks = mobileMenu.querySelectorAll('a');
            mobileLinks.forEach(link => {
                link.addEventListener('click', function() {
                    hamburgerBtn.classList.remove('active');
                    mobileMenu.classList.remove('open');
                });
            });
            
            // Cerrar menú al redimensionar la ventana
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 768) {
                    hamburgerBtn.classList.remove('active');
                    mobileMenu.classList.remove('open');
                }
            });
        }
    });

    // DEBUG: Función para probar manualmente
    function debugEliminar() {
        console.log('=== DEBUG ELIMINAR ===');
        console.log('Session ID desde PHP: <?= session('id') ?? 'NO_SESSION' ?>');
        console.log('Items en carrito:', <?= json_encode($items ?? []) ?>);
        
        // Probar eliminación manual
        const itemId = <?= $items[0]['id'] ?? 0 ?>;
        if (itemId) {
            console.log('Item ID para prueba:', itemId);
            removeItem(itemId);
        }
    }

    // Función para actualizar cantidad
    function updateQuantity(itemId, change) {
        console.log('Actualizando cantidad. Item:', itemId, 'Change:', change);
        
        fetch('<?= base_url('carrito/actualizar') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: `item_id=${itemId}&change=${change}`
        })
        .then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Datos recibidos:', data);
            if (data.success) {
                const quantityElement = document.querySelector(`.quantity-value[data-item-id="${itemId}"]`);
                const priceElement = document.querySelector(`.item-price[data-item-id="${itemId}"]`);
                
                if (quantityElement) quantityElement.textContent = data.newQuantity;
                if (priceElement) priceElement.textContent = `$${data.newPrice}`;
                
                const subtotalElement = document.getElementById('subtotal');
                const shippingElement = document.getElementById('shipping-cost');
                const totalElement = document.getElementById('total');
                
                if (subtotalElement) subtotalElement.textContent = `$${data.newSubtotal}`;
                
                // Recalcular total incluyendo el envío
                if (totalElement && shippingElement) {
                    const currentSubtotal = parseFloat(data.newSubtotal.replace(/[^0-9.]/g, '')) || 0;
                    const currentShipping = cartDeliveryState.method === 'pickup' ? 0 : shippingCost;
                    const newTotal = currentSubtotal + currentShipping;
                    totalElement.textContent = formatCurrency(newTotal);
                }
                
                Swal.fire({ 
                    icon: 'success', 
                    title: 'Cantidad actualizada', 
                    timer: 1000, 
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
                console.error('Error del servidor:', data.error);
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
            console.error('Error de red:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al actualizar',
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

    // Función para eliminar item (CON DEBUG COMPLETO)
    function removeItem(itemId) {
        console.log('=== INICIANDO ELIMINACIÓN ===');
        console.log('Item ID:', itemId);
        console.log('URL destino:', '<?= base_url('carrito/eliminar') ?>');
        console.log('Session ID desde JS:', '<?= session('id') ?? 'NO_SESSION' ?>');

        Swal.fire({
            title: '¿Estás seguro?',
            text: "¡No podrás revertir esto!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar',
            background: '#FFFFFF',
            color: '#1e3a8a',
            iconColor: '#f59e0b',
            confirmButtonColor: '#dc2626',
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
                console.log('Confirmado. Enviando solicitud...');
                
                fetch('<?= base_url('carrito/eliminar') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: `item_id=${itemId}`
                })
                .then(response => {
                    console.log('=== RESPUESTA HTTP ===');
                    console.log('Status:', response.status);
                    console.log('OK:', response.ok);
                    console.log('Headers:', response.headers);
                    
                    // Primero intentar como texto para ver qué viene
                    return response.text().then(text => {
                        console.log('Respuesta como texto:', text);
                        
                        // Intentar parsear como JSON
                        try {
                            const jsonData = JSON.parse(text);
                            console.log('JSON parseado exitosamente:', jsonData);
                            return { json: jsonData, text: text };
                        } catch (e) {
                            console.log('No es JSON válido, es HTML o texto plano');
                            return { json: null, text: text };
                        }
                    });
                })
                .then(({json, text}) => {
                    console.log('=== PROCESANDO RESPUESTA ===');
                    
                    if (json) {
                        // Es JSON
                        if (json.success) {
                            console.log('Éxito - Recargando página...');
                            Swal.fire({
                                icon: 'success',
                                title: '¡Eliminado!',
                                text: 'Producto eliminado del carrito',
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
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            console.error('Error del servidor (JSON):', json.error);
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: json.error || 'Error desconocido',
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
                    } else {
                        // No es JSON, probablemente error HTML
                        console.error('Respuesta no JSON:', text.substring(0, 200));
                        Swal.fire({
                            icon: 'error',
                            title: 'Error del servidor',
                            html: 'El servidor devolvió una respuesta inesperada. <br><br>Revisa la consola (F12) para más detalles.',
                            showConfirmButton: true,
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
                    console.error('=== ERROR DE RED ===');
                    console.error('Error completo:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error de conexión',
                        html: 'No se pudo conectar con el servidor. <br><br>Error: ' + error.message,
                        showConfirmButton: true,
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
        });
    }

    // Función para proceder al pago
    function procederPago() {
        if (document.querySelectorAll('.cart-item').length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Carrito vacío',
                text: 'Agrega productos antes de pagar',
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
            return;
        }
        
        Swal.fire({
            title: '¿Proceder al pago?',
            text: 'Se redirigirá al proceso de pago',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Proceder',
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
            if (!result.isConfirmed) return;

            // Ir al checkout en la misma pestaña
            window.location.href = '<?= base_url('payments') ?>';
        });
    }

    // Cargar contador al iniciar
    document.addEventListener('DOMContentLoaded', function() {
        console.log('=== CARGANDO CARRITO ===');
        console.log('Session ID:', '<?= session('id') ?? 'NO_SESSION' ?>');
        
        fetch('<?= base_url('carrito/contarItems') ?>')
        .then(response => response.json())
        .then(data => {
            console.log('Contador carrito:', data);
            const counter = document.getElementById('cart-counter');
            if (counter) {
                counter.textContent = data.count;
                counter.classList.toggle('hidden', data.count === 0);
            }
        })
        .catch(error => {
            console.error('Error cargando contador:', error);
        });
        
        // Ejecutar debug automáticamente si hay items
        <?php if (!empty($items)): ?>
        console.log('Items disponibles para debug:', <?= json_encode(array_column($items, 'id')) ?>);
        <?php endif; ?>
    });

    // Exponer función de debug globalmente
    window.debugEliminar = debugEliminar;
    </script>

    <script>
    const cartDeliveryState = {
        method: <?= json_encode($deliveryMethod ?? 'delivery') ?>,
        address: <?= json_encode($deliveryAddress ?? '') ?>,
        note: <?= json_encode($deliveryNote ?? '') ?>
    };
    
    // Dirección del usuario guardada en el sistema
    const userAddress = <?= json_encode($userAddress ?? '') ?>;
    
    // Costo de envío aleatorio (generado en el servidor)
    const shippingCost = <?= $shippingCost ?? 0 ?>;
    
    // Subtotal inicial
    const initialSubtotal = <?= $subtotal ?? 0 ?>;

    const cartDeliveryButtons = document.querySelectorAll('[data-cart-delivery]');
    const cartDeliveryAddress = document.getElementById('cartDeliveryAddress');
    const cartDeliveryNote = document.getElementById('cartDeliveryNote');
    const cartDeliveryAddressWrapper = document.getElementById('cartDeliveryAddressWrapper');
    const cartPickupInfo = document.getElementById('cartPickupInfo');

    function applyCartDeliveryUI() {
        cartDeliveryButtons.forEach((btn) => {
            const isActive = btn.dataset.cartDelivery === cartDeliveryState.method;
            btn.classList.toggle('delivery-option-active', isActive);
        });
        if (cartDeliveryAddressWrapper) {
            cartDeliveryAddressWrapper.classList.toggle('hidden', cartDeliveryState.method === 'pickup');
        }
        if (cartPickupInfo) {
            cartPickupInfo.classList.toggle('hidden', cartDeliveryState.method !== 'pickup');
        }
    }

    function formatCurrency(amount) {
        return '$' + amount.toLocaleString('es-CO', { 
            minimumFractionDigits: 2, 
            maximumFractionDigits: 2 
        });
    }

    function updateShippingAndTotal() {
        const shippingElement = document.getElementById('shipping-cost');
        const totalElement = document.getElementById('total');
        const subtotalElement = document.getElementById('subtotal');
        
        if (shippingElement && totalElement && subtotalElement) {
            // Si es pickup, el envío es 0, si es delivery, usar el costo de envío aleatorio
            const currentShipping = cartDeliveryState.method === 'pickup' ? 0 : shippingCost;
            const currentSubtotal = parseFloat(subtotalElement.textContent.replace(/[^0-9.]/g, '')) || initialSubtotal;
            const currentTotal = currentSubtotal + currentShipping;
            
            shippingElement.textContent = formatCurrency(currentShipping);
            totalElement.textContent = formatCurrency(currentTotal);
        }
    }

    function setCartDeliveryMethod(method) {
        cartDeliveryState.method = method;
        applyCartDeliveryUI();
        
        // Si cambia a delivery y el campo está vacío, usar la dirección del usuario
        if (method === 'delivery' && cartDeliveryAddress && !cartDeliveryAddress.value.trim() && userAddress) {
            cartDeliveryAddress.value = userAddress;
            cartDeliveryState.address = userAddress;
        }
        
        // Actualizar costo de envío y total
        updateShippingAndTotal();
        
        queueCartDeliverySave();
    }

    cartDeliveryButtons.forEach((btn) => {
        btn.addEventListener('click', () => setCartDeliveryMethod(btn.dataset.cartDelivery));
    });

    if (cartDeliveryAddress) {
        // Si no hay dirección guardada pero hay dirección del usuario, usarla
        if (!cartDeliveryState.address && userAddress && cartDeliveryState.method === 'delivery') {
            cartDeliveryAddress.value = userAddress;
            cartDeliveryState.address = userAddress;
        } else {
        cartDeliveryAddress.value = cartDeliveryState.address || '';
        }
        
        cartDeliveryAddress.addEventListener('input', function () {
            cartDeliveryState.address = this.value;
            queueCartDeliverySave();
        });
    }

    if (cartDeliveryNote) {
        cartDeliveryNote.value = cartDeliveryState.note || '';
        cartDeliveryNote.addEventListener('input', function () {
            cartDeliveryState.note = this.value;
            queueCartDeliverySave();
        });
    }

    let cartDeliveryTimer = null;
    function queueCartDeliverySave() {
        if (cartDeliveryTimer) {
            clearTimeout(cartDeliveryTimer);
        }
        cartDeliveryTimer = setTimeout(saveCartDeliveryPreference, 500);
    }

    function saveCartDeliveryPreference() {
        const payload = {
            method: cartDeliveryState.method,
            address: cartDeliveryState.method === 'pickup' ? '' : (cartDeliveryAddress ? cartDeliveryAddress.value : ''),
            note: cartDeliveryNote ? cartDeliveryNote.value : ''
        };

        fetch('<?= base_url('carrito/metodo-entrega') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(payload)
        }).catch((err) => console.error('Preferencia de entrega', err));
    }

    applyCartDeliveryUI();
    
    // Inicializar costo de envío y total al cargar la página
    updateShippingAndTotal();
    </script>

    <?php if (session('logged_in')): ?>
    <?= view('partials/notification_badge_script') ?>
    <?php endif; ?>
    
    <!-- Dark Mode Script -->
    <script src="<?= base_url('js/dark-mode-simple.js') ?>"></script>
</body>
</html>