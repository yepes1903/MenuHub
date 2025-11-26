<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago - MenuHub</title>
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
        .nav-link { position: relative; font-weight: 500; }
        .nav-link::after { content: ''; position: absolute; width: 0; height: 2px; bottom: -4px; left: 0; background-color: #2563eb; transition: width 0.3s ease; }
        .nav-link:hover::after { width: 100%; }
        .card-preview { transition: all 0.3s ease; }
        .card-preview:hover { transform: translateY(-4px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); }
        
        /* Estilos personalizados para SweetAlert */
        .swal2-confirm {
            background-color: #2563eb !important;
            border: none !important;
            border-radius: 10px !important;
            font-weight: 600 !important;
            padding: 12px 24px !important;
            transition: all 0.3s ease !important;
        }
        .swal2-confirm:hover {
            background-color: #1d4ed8 !important;
            transform: translateY(-1px) !important;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3) !important;
        }
        .delivery-option {
            border: 2px solid #e2e8f0;
            border-radius: 999px;
            padding: 0.85rem 1.25rem;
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
            box-shadow: 0 15px 25px -10px rgba(37, 99, 235, 0.4);
        }
    </style>
    <link rel="stylesheet" href="<?= base_url('css/navbar.css') ?>">
</head>
<body class="bg-gray-50 dark:bg-gray-900 min-h-screen">
    <!-- Navbar -->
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
                <div class="nav-links hidden md:flex items-center space-x-10">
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
                    <a href="<?= base_url('logout') ?>"
                        class="block w-full text-center px-6 py-3 bg-accent-600 text-white rounded-full 
                             hover:bg-accent-700 transform hover:scale-105 transition duration-300 ease-in-out" id="btn-logout">
                        Cerrar sesión
                    </a>
                    <a href="<?= base_url('profile/edit') ?>" class="px-6 py-3 rounded-full border-2 border-accent-600 text-accent-600 hover:bg-accent-50 transition-all duration-300 transform hover:scale-105 hover:shadow-xl relative">
                        Perfil
                        <span id="profile-notification-badge" class="absolute -top-1 -right-1 bg-blue-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center hidden">0</span>
                    </a>
                    <?php if (session('role') === 'tienda'): ?>
                    <a href="<?= base_url('tienda/dashboard') ?>" class="px-6 py-3 rounded-full bg-accent-600 text-white hover:bg-accent-700 transition-all duration-300 transform hover:scale-105 hover:shadow-xl">
                        Volver
                    </a>
                    <?php endif; ?>
                </div>
                <div class="ml-16 mt-6 relative">
                    <a href="<?= base_url('carrito') ?>" class="flex items-center justify-center text-accent-600 hover:text-accent-800" title="Carrito de compras">
                        <i class="fas fa-shopping-cart text-2xl"></i>
                    </a>
                    <span id="cart-badge" class="absolute -top-2.5 -right-2 bg-blue-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center hidden">0</span>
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
                <a href="<?= base_url('quemas') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Inicio</a>
                <a href="#about" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Nosotros</a>
                <a href="#team" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Equipo</a>
                <a href="#products" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Productos</a>
                <a href="<?= base_url('resenas') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Reseñas</a>
            </div>
        </div>
    </nav>
    <?php if (session('logged_in') || session('isLoggedIn')): ?>
    <?= view('partials/cart_counter_script') ?>
    <?php endif; ?>

    <!-- Contenido Principal -->
    <div class="pt-32 pb-12 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Encabezado -->
            <div class="mb-8 text-center">
                <h1 class="text-4xl font-extrabold text-primary-800 dark:text-white mb-2">
                    <i class="fas fa-credit-card text-accent-600 mr-3"></i>Finalizar Compra
                </h1>
                <p class="text-primary-600 dark:text-gray-300 text-lg">Revisa los datos y confirma tu pago de forma segura</p>
        </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Columna Izquierda: Tarjeta -->
                <div class="space-y-6">
                    <!-- Vista Previa de Tarjeta -->
                    <div class="card-preview relative w-full aspect-[16/9] rounded-3xl shadow-2xl overflow-hidden bg-gradient-to-br from-indigo-600 via-blue-600 to-cyan-500 text-white p-8">
                        <div class="absolute inset-0 bg-gradient-to-br from-white/10 to-transparent"></div>
                        <div class="relative z-10 h-full flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                                <span class="text-sm opacity-90 font-medium">
                                    <i class="fas fa-credit-card mr-2"></i>MenuHub Pay
                                </span>
                                <span id="brandPill" class="text-xs bg-white/30 backdrop-blur-sm px-4 py-2 rounded-full font-semibold">Visa</span>
                    </div>
                            <div class="mt-auto">
                                <div class="mt-8 tracking-widest text-3xl font-bold mb-6" id="cardNumber">•••• •••• •••• ••••</div>
                                <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                                        <div class="opacity-70 text-xs mb-1">TITULAR</div>
                                        <div class="font-semibold text-lg uppercase" id="cardHolder">—</div>
                        </div>
                        <div class="text-right">
                                        <div class="opacity-70 text-xs mb-1">VENCE</div>
                                        <div class="font-semibold text-lg" id="cardExp">—</div>
                                    </div>
                                </div>
                            </div>
                            <div class="absolute bottom-6 right-6 opacity-90 text-6xl" id="brandIcon">💳</div>
                        </div>
                </div>

                    <!-- Formulario de Tarjeta -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 space-y-5 border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center mb-4">
                            <i class="fas fa-lock text-accent-600 mr-3"></i>
                            <h3 class="text-xl font-bold text-primary-800 dark:text-white">Datos de la tarjeta</h3>
                        </div>
                        <div class="space-y-5">
                            <div>
                                <label class="text-sm font-medium text-primary-700 dark:text-gray-300 mb-2 block">
                                    <i class="fas fa-credit-card mr-2 text-accent-600"></i>Número de tarjeta
                                </label>
                                <input id="inputNumber" maxlength="19" 
                                    class="w-full px-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl 
                                           focus:outline-none focus:ring-2 focus:ring-accent-500 focus:border-accent-500
                                           dark:bg-gray-700 dark:text-white transition-all" 
                                    placeholder="0000 0000 0000 0000" />
                            </div>
                            <div>
                                <label class="text-sm font-medium text-primary-700 dark:text-gray-300 mb-2 block">
                                    <i class="fas fa-user mr-2 text-accent-600"></i>Titular de la tarjeta
                                </label>
                                <input id="inputHolder" maxlength="26" 
                                    class="w-full px-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl 
                                           focus:outline-none focus:ring-2 focus:ring-accent-500 focus:border-accent-500
                                           dark:bg-gray-700 dark:text-white transition-all" 
                                    placeholder="Nombre del titular" />
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="text-sm font-medium text-primary-700 dark:text-gray-300 mb-2 block">
                                        <i class="fas fa-calendar mr-2 text-accent-600"></i>Expiración
                                    </label>
                                    <input id="inputExp" maxlength="5" 
                                        class="w-full px-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl 
                                               focus:outline-none focus:ring-2 focus:ring-accent-500 focus:border-accent-500
                                               dark:bg-gray-700 dark:text-white transition-all" 
                                        placeholder="MM/YY" />
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-primary-700 dark:text-gray-300 mb-2 block">
                                        <i class="fas fa-shield-alt mr-2 text-accent-600"></i>CVV
                                    </label>
                                    <input id="inputCvv" maxlength="3" 
                                        class="w-full px-4 py-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl 
                                               focus:outline-none focus:ring-2 focus:ring-accent-500 focus:border-accent-500
                                               dark:bg-gray-700 dark:text-white transition-all" 
                                        placeholder="123" />
                                </div>
                            </div>
                        </div>
                        <div class="pt-4 border-t border-gray-200 dark:border-gray-700">
                            <div class="flex items-center text-sm text-primary-600 dark:text-gray-400">
                                <i class="fas fa-shield-check text-green-500 mr-2"></i>
                                <span>Tu información está protegida con encriptación SSL</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Columna Derecha: Detalles y Confirmación -->
                <div class="space-y-6">
                    <!-- Información de la Tarjeta -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center mb-4">
                            <i class="fas fa-info-circle text-accent-600 mr-3"></i>
                            <h2 class="text-xl font-bold text-primary-800 dark:text-white">Detalles del pago</h2>
                        </div>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                                <span class="text-primary-600 dark:text-gray-300 flex items-center">
                                    <i class="fas fa-credit-card mr-2 text-accent-600"></i>Marca
                                </span>
                                <span class="font-semibold text-primary-800 dark:text-white" id="cardBrand">—</span>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                                <span class="text-primary-600 dark:text-gray-300 flex items-center">
                                    <i class="fas fa-hashtag mr-2 text-accent-600"></i>Últimos 4 dígitos
                                </span>
                                <span class="font-semibold text-primary-800 dark:text-white" id="cardLast4">—</span>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                                <span class="text-primary-600 dark:text-gray-300 flex items-center">
                                    <i class="fas fa-user mr-2 text-accent-600"></i>Titular
                                </span>
                                <span class="font-semibold text-primary-800 dark:text-white" id="cardHolderRow">—</span>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                                <span class="text-primary-600 dark:text-gray-300 flex items-center">
                                    <i class="fas fa-calendar-alt mr-2 text-accent-600"></i>Expiración
                                </span>
                                <span class="font-semibold text-primary-800 dark:text-white" id="cardExpRow">—</span>
                            </div>
                        </div>
                    </div>

                    <!-- Método de entrega -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center mb-4">
                            <i class="fas fa-truck text-accent-600 mr-3"></i>
                            <h3 class="text-xl font-bold text-primary-800 dark:text-white">Método de entrega</h3>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3" id="checkoutDeliveryOptions">
                            <button type="button" class="delivery-option" data-delivery-option="delivery">
                                <i class="fas fa-shipping-fast"></i> Envío a domicilio
                            </button>
                            <button type="button" class="delivery-option" data-delivery-option="pickup">
                                <i class="fas fa-store"></i> Recoger en tienda
                            </button>
                        </div>
                        <div id="deliveryAddressGroup" class="mt-4">
                            <label class="text-xs text-gray-500 dark:text-gray-300 mb-1 block">Dirección / referencias para el envío</label>
                            <textarea id="inputDeliveryAddress" class="w-full rounded-2xl border border-gray-300 dark:border-gray-600 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-accent-500 dark:bg-gray-700 dark:text-white" rows="2"></textarea>
                        </div>
                        <div id="pickupInfo" class="mt-3 text-sm text-primary-600 dark:text-primary-300 hidden">
                            Recogerás tu pedido directamente en nuestro showroom cuando recibas la confirmación.
                        </div>
                        <div class="mt-3">
                            <label class="text-xs text-gray-500 dark:text-gray-300 mb-1 block">Notas para la tienda</label>
                            <textarea id="inputDeliveryNote" class="w-full rounded-2xl border border-gray-300 dark:border-gray-600 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-accent-500 dark:bg-gray-700 dark:text-white" rows="2"></textarea>
                        </div>
                    </div>

                    <!-- Resumen de Compra -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center mb-4">
                            <i class="fas fa-shopping-bag text-accent-600 mr-3"></i>
                            <h3 class="text-xl font-bold text-primary-800 dark:text-white">Resumen de compra</h3>
                        </div>
                        <div id="summaryList" class="space-y-3 max-h-64 overflow-auto pr-2 mb-4">
                            <div class="text-center py-8 text-primary-500 dark:text-gray-400">
                                <i class="fas fa-spinner fa-spin text-2xl mb-2"></i>
                                <p>Cargando productos...</p>
                            </div>
                        </div>
                        <div class="border-t-2 border-gray-200 dark:border-gray-700 pt-4">
                    <div class="flex items-center justify-between">
                                <span class="text-lg font-semibold text-primary-700 dark:text-gray-300">Total a pagar</span>
                                <span class="text-3xl font-extrabold text-accent-600 dark:text-accent-400" id="orderTotal">$0.00</span>
                    </div>
                            <div class="mt-4 p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-primary-500 dark:text-gray-300">Entrega seleccionada</span>
                                    <span class="font-semibold text-primary-800 dark:text-white" id="summaryDeliveryMethod">—</span>
                                </div>
                                <p class="text-xs text-primary-500 dark:text-gray-400 mt-1" id="summaryDeliveryDetail"></p>
                            </div>
                    </div>
                    </div>

                    <!-- Botones de Acción -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-100 dark:border-gray-700">
                        <div class="flex flex-col sm:flex-row gap-3">
                            <a href="<?= base_url('carrito') ?>" 
                               class="flex-1 px-6 py-3 rounded-xl border-2 border-gray-300 dark:border-gray-600 
                                      text-primary-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 
                                      font-semibold transition-all duration-300 text-center">
                                <i class="fas fa-arrow-left mr-2"></i>Volver al Carrito
                            </a>
                            <button id="btnPay" 
                                    class="flex-1 px-6 py-3 rounded-xl bg-gradient-to-r from-accent-600 to-accent-700 
                                           hover:from-accent-700 hover:to-accent-800 text-white font-bold shadow-lg 
                                           transform hover:scale-105 transition-all duration-300">
                                <i class="fas fa-lock mr-2"></i>Confirmar y Pagar
                            </button>
                </div>
                        <p class="text-xs text-center text-primary-500 dark:text-gray-400 mt-4">
                            <i class="fas fa-shield-check mr-1"></i>
                            Pago seguro procesado por MenuHub
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    const deliveryState = {
        method: <?= json_encode(session('delivery_method') ?? 'delivery') ?>,
        address: <?= json_encode(session('delivery_address') ?? '') ?>,
        note: <?= json_encode(session('delivery_note') ?? '') ?>
    };
    
    // Dirección del usuario guardada en el sistema
    const userAddress = <?= json_encode($userAddress ?? '') ?>;

    const deliveryButtons = document.querySelectorAll('[data-delivery-option]');
    const deliveryAddressInput = document.getElementById('inputDeliveryAddress');
    const deliveryNoteInput = document.getElementById('inputDeliveryNote');
    const deliveryAddressGroup = document.getElementById('deliveryAddressGroup');
    const pickupInfo = document.getElementById('pickupInfo');
    const summaryDeliveryMethod = document.getElementById('summaryDeliveryMethod');
    const summaryDeliveryDetail = document.getElementById('summaryDeliveryDetail');

    function formatCard(num){
        return num.replace(/(.{4})/g,'$1 ').trim();
    }

    function brandEmoji(b){
        if(b==='Visa') return '💳';
        if(b==='Mastercard') return '🟠';
        if(b==='Amex') return '🟦';
        return '💳';
    }

    function detectBrand(pan){
        if(/^4/.test(pan)) return 'Visa';
        if(/^5[1-5]/.test(pan)) return 'Mastercard';
        if(/^(34|37)/.test(pan)) return 'Amex';
        return 'Visa';
    }

    let current = { brand: 'Visa', pan: '', holder: '', exp: '' };
    function render(){
        const last4 = current.pan.slice(-4);
        document.getElementById('brandPill').textContent = current.brand;
        document.getElementById('cardNumber').textContent = current.pan ? formatCard(current.pan) : '•••• •••• •••• ••••';
        document.getElementById('cardHolder').textContent = current.holder || '—';
        document.getElementById('cardExp').textContent = current.exp || '—';
        document.getElementById('brandIcon').textContent = brandEmoji(current.brand);

        document.getElementById('cardBrand').textContent = current.brand;
        document.getElementById('cardLast4').textContent = last4;
        document.getElementById('cardHolderRow').textContent = current.holder;
        document.getElementById('cardExpRow').textContent = current.exp;
    }

    function applyDeliveryUI() {
        deliveryButtons.forEach(btn => {
            const isActive = btn.dataset.deliveryOption === deliveryState.method;
            btn.classList.toggle('delivery-option-active', isActive);
        });

        if (deliveryAddressGroup) {
            deliveryAddressGroup.classList.toggle('hidden', deliveryState.method === 'pickup');
        }

        if (pickupInfo) {
            pickupInfo.classList.toggle('hidden', deliveryState.method !== 'pickup');
        }

        if (deliveryAddressInput && deliveryState.address) {
            deliveryAddressInput.value = deliveryState.method === 'pickup' ? '' : deliveryState.address;
        }
        if (deliveryNoteInput) {
            deliveryNoteInput.value = deliveryState.note || '';
        }
    }

    function setDeliveryMethod(method) {
        deliveryState.method = method;
        applyDeliveryUI();
        
        // Si cambia a delivery y el campo está vacío, usar la dirección del usuario
        if (method === 'delivery' && deliveryAddressInput && !deliveryAddressInput.value.trim() && userAddress) {
            deliveryAddressInput.value = userAddress;
            deliveryState.address = userAddress;
        }
        
        queueDeliveryPreferenceSave();
        updateSummaryDeliveryInfo(deliveryState.method, deliveryAddressInput ? deliveryAddressInput.value : '', deliveryNoteInput ? deliveryNoteInput.value : '');
    }

    deliveryButtons.forEach(btn => {
        btn.addEventListener('click', () => setDeliveryMethod(btn.dataset.deliveryOption));
    });

    if (deliveryAddressInput) {
        // Si no hay dirección guardada pero hay dirección del usuario, usarla
        if (!deliveryState.address && userAddress && deliveryState.method === 'delivery') {
            deliveryAddressInput.value = userAddress;
            deliveryState.address = userAddress;
        } else {
            deliveryAddressInput.value = deliveryState.method === 'pickup' ? '' : (deliveryState.address || '');
        }
        
        deliveryAddressInput.addEventListener('input', () => {
            deliveryState.address = deliveryAddressInput.value;
            queueDeliveryPreferenceSave();
        });
    }

    if (deliveryNoteInput) {
        deliveryNoteInput.value = deliveryState.note || '';
        deliveryNoteInput.addEventListener('input', () => {
            deliveryState.note = deliveryNoteInput.value;
            queueDeliveryPreferenceSave();
        });
    }

    let deliverySaveTimer = null;
    function queueDeliveryPreferenceSave() {
        if (deliverySaveTimer) {
            clearTimeout(deliverySaveTimer);
        }
        deliverySaveTimer = setTimeout(persistDeliveryPreference, 400);
    }

    function persistDeliveryPreference() {
        fetch('<?= base_url('carrito/metodo-entrega') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                method: deliveryState.method,
                address: deliveryState.method === 'pickup' ? '' : (deliveryAddressInput ? deliveryAddressInput.value : ''),
                note: deliveryNoteInput ? deliveryNoteInput.value : ''
            })
        }).catch(err => console.error('delivery preference', err));
    }

    function formatDeliveryLabel(method) {
        return method === 'pickup' ? 'Recoger en tienda' : 'Envío a domicilio';
    }

    function buildDeliveryDetail(method, address, note) {
        if (method === 'pickup') {
            return 'Tu pedido estará disponible para recoger en la tienda. ' + (note || '');
        }
        const base = address ? `Se enviará a: ${address}.` : 'Te lo enviaremos a la dirección registrada.';
        return base + (note ? ` Nota: ${note}` : '');
    }

    function getDeliveryToast(method) {
        return method === 'pickup'
            ? 'Tu pedido estará listo para recoger en la tienda. Te avisaremos cuando esté preparado.'
            : 'Tu pedido está en camino a la dirección indicada. Recibirás novedades por correo.';
    }

    function updateSummaryDeliveryInfo(method, address, note) {
        if (summaryDeliveryMethod) {
            summaryDeliveryMethod.textContent = formatDeliveryLabel(method);
        }
        if (summaryDeliveryDetail) {
            summaryDeliveryDetail.textContent = buildDeliveryDetail(method, address, note);
        }
    }

    applyDeliveryUI();
    updateSummaryDeliveryInfo(deliveryState.method, deliveryAddressInput ? deliveryAddressInput.value : '', deliveryNoteInput ? deliveryNoteInput.value : '');

    // Enlazar inputs a la tarjeta en vivo
    document.getElementById('inputNumber').addEventListener('input', (e)=>{
        const raw = e.target.value.replace(/\s+/g,'').replace(/[^0-9]/g,'');
        e.target.value = formatCard(raw);
        current.pan = raw;
        current.brand = detectBrand(raw);
        render();
    });
    document.getElementById('inputHolder').addEventListener('input', (e)=>{
        current.holder = e.target.value;
        render();
    });
    document.getElementById('inputExp').addEventListener('input', (e)=>{
        const v = e.target.value.toUpperCase().replace(/[^0-9/]/g,'');
        // limitar a MM/YY automáticamente
        let vv = v.replace(/\//g,'');
        if(vv.length>2) vv = vv.slice(0,2) + '/' + vv.slice(2,4);
        e.target.value = vv.slice(0,5);
        current.exp = v;
        render();
    });
    document.getElementById('inputCvv').addEventListener('input', (e)=>{
        e.target.value = e.target.value.replace(/[^0-9]/g,'').slice(0,3);
    });
    document.getElementById('btnPay').addEventListener('click',()=>{
        Swal.fire({
            title: 'Procesando pago...',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });
        const payload = {
            delivery_method: deliveryState.method,
            delivery_address: deliveryState.method === 'pickup' ? '' : (deliveryAddressInput ? deliveryAddressInput.value.trim() : ''),
            delivery_note: deliveryNoteInput ? deliveryNoteInput.value.trim() : ''
        };
        if (payload.delivery_method === 'pickup' && !payload.delivery_address) {
            payload.delivery_address = 'Recoger en tienda';
        }
        fetch('<?= base_url('payments/checkout') ?>', { 
            method: 'POST', 
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With':'XMLHttpRequest'
            },
            body: JSON.stringify(payload)
        })
        .then(r=>r.json())
        .then(data=>{
            if(data.success){
                const total = data?.receipt?.amount ?? 0;
                document.getElementById('orderTotal').textContent = `$${Number(total).toFixed(2)}`;
                const effectiveMethod = data.delivery_method || deliveryState.method;
                updateSummaryDeliveryInfo(
                    effectiveMethod,
                    payload.delivery_address || (deliveryAddressInput ? deliveryAddressInput.value : ''),
                    payload.delivery_note || (deliveryNoteInput ? deliveryNoteInput.value : '')
                );
                Swal.fire({
                    icon: 'success',
                    title: '¡Pago Aprobado!',
                    html: `
                        <div class="text-left space-y-2">
                            <p><strong>Monto:</strong> <span class="text-accent-600">$${(data.receipt.amount||0).toFixed ? data.receipt.amount.toFixed(2) : data.receipt.amount}</span></p>
                            <p><strong>Tarjeta:</strong> ${data.receipt.card||''}</p>
                            <p><strong>Código de Autorización:</strong> <code class="bg-gray-100 px-2 py-1 rounded">${data.receipt.authorization_code||''}</code></p>
                            <p class="mt-3 text-primary-600">${getDeliveryToast(data.delivery_method || deliveryState.method)}</p>
                        </div>
                    `,
                    confirmButtonText: 'Ver Factura',
                    background: '#FFFFFF',
                    color: '#1e293b',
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
                }).then(()=>{ window.location.href = data.invoice_url || '<?= base_url('carrito') ?>'; });
            } else {
                Swal.fire({ 
                    icon: 'error', 
                    title: 'Pago Rechazado', 
                    text: data.error || 'Error al procesar el pago',
                    background: '#FFFFFF',
                    color: '#1e293b',
                    iconColor: '#dc2626',
                    confirmButtonColor: '#dc2626',
                    customClass: {
                        popup: 'rounded-xl shadow-lg border border-red-200',
                        confirmButton: 'swal2-confirm'
                    }
                });
            }
        })
        .catch(err=>{
            Swal.fire({ 
                icon: 'error', 
                title: 'Error de Red', 
                text: err.message || 'No se pudo conectar con el servidor',
                background: '#FFFFFF',
                color: '#1e293b',
                iconColor: '#dc2626',
                confirmButtonColor: '#dc2626',
                customClass: {
                    popup: 'rounded-xl shadow-lg border border-red-200',
                    confirmButton: 'swal2-confirm'
                }
            });
        });
    });

    // Cargar resumen de orden
    fetch('<?= base_url('payments/summary') ?>')
    .then(r=>r.json())
    .then(data=>{
        if(data.success){
            const list = document.getElementById('summaryList');
            list.innerHTML = '';
            if((data.items||[]).length === 0){
                list.innerHTML = '<div class="text-center py-4 text-primary-500 dark:text-gray-400"><i class="fas fa-shopping-cart text-2xl mb-2"></i><p>No hay productos en el carrito</p></div>';
            } else {
            (data.items||[]).forEach(it=>{
                const row = document.createElement('div');
                    row.className = 'flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors';
                const name = it.nombre || 'Producto';
                const qty = it.quantity || 0;
                    const price = Number(it.price || 0).toFixed(2);
                const sub = Number(it.subtotal ?? (Number(it.price||0)*Number(it.quantity||0)) ).toFixed(2);
                    row.innerHTML = `
                        <div class="flex-1">
                            <div class="font-medium text-primary-800 dark:text-white">${name}</div>
                            <div class="text-sm text-primary-500 dark:text-gray-400">${qty} x $${price}</div>
                        </div>
                        <div class="font-bold text-accent-600 dark:text-accent-400">$${sub}</div>
                    `;
                list.appendChild(row);
            });
            }
            document.getElementById('orderTotal').textContent = `$${Number(data.total||0).toFixed(2)}`;
            const methodFromServer = data.delivery_method || deliveryState.method;
            deliveryState.method = methodFromServer;
            if (typeof data.delivery_address !== 'undefined' && deliveryAddressInput) {
                deliveryState.address = methodFromServer === 'pickup' ? '' : (data.delivery_address || '');
                deliveryAddressInput.value = deliveryState.address;
            }
            if (typeof data.delivery_note !== 'undefined' && deliveryNoteInput) {
                deliveryState.note = data.delivery_note || '';
                deliveryNoteInput.value = deliveryState.note;
            }
            applyDeliveryUI();
            updateSummaryDeliveryInfo(methodFromServer, deliveryAddressInput ? deliveryAddressInput.value : '', deliveryNoteInput ? deliveryNoteInput.value : '');
        } else {
            document.getElementById('summaryList').innerHTML = '<div class="text-center py-4 text-red-500"><i class="fas fa-exclamation-triangle text-2xl mb-2"></i><p>Error al cargar el resumen</p></div>';
        }
    })
    .catch(err=>{
        console.error('Error:', err);
        document.getElementById('summaryList').innerHTML = '<div class="text-center py-4 text-red-500"><i class="fas fa-exclamation-triangle text-2xl mb-2"></i><p>Error de conexión</p></div>';
    });

    // Menú móvil
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    if(mobileMenuButton && mobileMenu){
        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }

    render();
    </script>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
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

        // Cargar contadores al cargar la página
        if (<?= session('logged_in') ? 'true' : 'false' ?>) {
            loadNotificationCount();
            loadCartCount();
            cargarContadorFavoritos();
            // Actualizar cada 30 segundos
            setInterval(loadNotificationCount, 30000);
            setInterval(loadCartCount, 10000); // Actualizar carrito cada 10 segundos
            setInterval(cargarContadorFavoritos, 15000); // Actualizar favoritos cada 15 segundos
        }

        // Script para el botón de logout
        document.addEventListener("DOMContentLoaded", function () {
            const logoutBtn = document.getElementById("btn-logout");

            if (logoutBtn) {
                logoutBtn.addEventListener("click", function (e) {
                    e.preventDefault(); // Evita salir de una vez

                    Swal.fire({
                        title: 'Cerrando sesión...',
                        text: 'Estamos finalizando tu sesión.',
                        icon: 'success',
                        background: '#FFFFFF',
                        color: '#1e3a8a',
                        iconColor: '#2563eb',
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
    
    <!-- Dark Mode Script -->
    <script src="<?= base_url('js/dark-mode-simple.js') ?>"></script>
</body>
</html>


