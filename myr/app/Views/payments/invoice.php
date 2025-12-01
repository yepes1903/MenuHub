<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factura #<?= esc($order['id']) ?> - MenuHub</title>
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <!-- Dark Mode CSS -->
    <link rel="stylesheet" href="<?= base_url('css/dark-mode.css') ?>">
    
    <style>
        body { font-family: 'Montserrat', sans-serif; }
        .nav-link { position: relative; font-weight: 500; }
        .nav-link::after { content: ''; position: absolute; width: 0; height: 2px; bottom: -4px; left: 0; background-color: #2563eb; transition: width 0.3s ease; }
        .nav-link:hover::after { width: 100%; }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900 min-h-screen">

    <?php
        $deliveryMethod = $order['delivery_method'] ?? 'delivery';
        $deliveryLabel = $deliveryMethod === 'pickup' ? 'Recoger en tienda' : 'Envío a domicilio';
        $deliveryAddress = $order['delivery_address'] ?? ($deliveryMethod === 'pickup' ? 'Recoger en tienda' : 'Dirección pendiente');
        $deliveryNote = $order['delivery_note'] ?? '';
        $deliveryMessage = $deliveryMethod === 'pickup'
            ? 'Tu pedido está listo para ser recogido en la tienda asignada.'
            : 'Tu pedido está en camino, pronto llegará a la dirección indicada.';
    ?>

    <!-- Contenido Principal -->
    <div class="pt-32 pb-12 min-h-screen">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Encabezado -->
            <div class="mb-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-4xl font-extrabold text-primary-800 dark:text-white mb-2">
                        <i class="fas fa-receipt text-accent-600 mr-3"></i>Factura de Compra
                    </h1>
                    <p class="text-primary-600 dark:text-gray-300">
                        Orden #<?= esc($order['id']) ?> · <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?>
                    </p>
                </div>
                <div class="flex gap-3">
                    <a href="<?= base_url('quemas') . '?pedido=culminado' ?>" 
                       class="px-6 py-3 rounded-xl border-2 border-gray-300 dark:border-gray-600 
                              text-primary-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 
                              font-semibold transition-all duration-300">
                        <i class="fas fa-home mr-2"></i>Volver al Inicio
                    </a>
                    <a href="<?= base_url('payments/invoice/' . (int)$order['id'] . '/pdf') ?>" 
                       class="px-6 py-3 rounded-xl bg-gradient-to-r from-accent-600 to-accent-700 
                              hover:from-accent-700 hover:to-accent-800 text-white font-bold shadow-lg 
                              transform hover:scale-105 transition-all duration-300">
                        <i class="fas fa-file-pdf mr-2"></i>Descargar PDF
                    </a>
                </div>
            </div>

            <!-- Información del Cliente y Pago -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <!-- Información del Cliente -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center mb-4">
                        <i class="fas fa-user-circle text-accent-600 mr-3 text-2xl"></i>
                        <h3 class="text-xl font-bold text-primary-800 dark:text-white">Información del Cliente</h3>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                            <i class="fas fa-user text-accent-600 mr-3"></i>
                            <div>
                                <p class="text-xs text-primary-500 dark:text-gray-400 mb-1">Nombre</p>
                                <p class="font-semibold text-primary-800 dark:text-white"><?= esc($order['username'] ?? 'Usuario') ?></p>
                            </div>
                        </div>
                        <div class="flex items-center p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                            <i class="fas fa-envelope text-accent-600 mr-3"></i>
                            <div>
                                <p class="text-xs text-primary-500 dark:text-gray-400 mb-1">Email</p>
                                <p class="font-semibold text-primary-800 dark:text-white"><?= esc($order['email'] ?? 'No disponible') ?></p>
                            </div>
                        </div>
                        <div class="flex items-center p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                            <i class="fas fa-phone text-accent-600 mr-3"></i>
                            <div>
                                <p class="text-xs text-primary-500 dark:text-gray-400 mb-1">Teléfono</p>
                                <p class="font-semibold text-primary-800 dark:text-white"><?= esc($order['user_phone'] ?? 'No disponible') ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Información del Pago -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center mb-4">
                        <i class="fas fa-credit-card text-accent-600 mr-3 text-2xl"></i>
                        <h3 class="text-xl font-bold text-primary-800 dark:text-white">Información del Pago</h3>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                <div>
                                <p class="text-xs text-primary-500 dark:text-gray-400 mb-1">Estado</p>
                                <p class="font-semibold text-green-600 dark:text-green-400">Completado</p>
                            </div>
                        </div>
                    <?php if (!empty($payment)): ?>
                        <div class="flex items-center p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                            <i class="fas fa-credit-card text-accent-600 mr-3"></i>
                            <div>
                                <p class="text-xs text-primary-500 dark:text-gray-400 mb-1">Método de Pago</p>
                                <p class="font-semibold text-primary-800 dark:text-white">
                                    <?= esc($payment['card_brand']) ?> •••• <?= esc($payment['card_last4']) ?>
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                            <i class="fas fa-shield-alt text-accent-600 mr-3"></i>
                            <div>
                                <p class="text-xs text-primary-500 dark:text-gray-400 mb-1">Código de Autorización</p>
                                <p class="font-semibold text-primary-800 dark:text-white font-mono">
                                    <?= esc($payment['authorization_code']) ?>
                                </p>
                            </div>
                        </div>
                    <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center mb-4">
                        <i class="fas fa-route text-accent-600 mr-3 text-2xl"></i>
                        <h3 class="text-xl font-bold text-primary-800 dark:text-white">Entrega</h3>
                    </div>
                    <p class="text-sm text-primary-500 dark:text-gray-300 mb-2">Método seleccionado</p>
                    <p class="text-lg font-semibold text-primary-800 dark:text-white"><?= esc($deliveryLabel) ?></p>
                    <p class="text-sm text-primary-500 dark:text-gray-300 mt-2">
                        <?= esc($deliveryAddress) ?>
                    </p>
                    <?php if (!empty($deliveryNote)): ?>
                    <p class="text-xs text-primary-500 dark:text-gray-300 mt-2">
                        Nota del cliente: <?= esc($deliveryNote) ?>
                    </p>
                    <?php endif; ?>
                    <div class="mt-4 text-sm text-primary-600 dark:text-primary-300">
                        <?= esc($deliveryMessage) ?>
                    </div>
                </div>
            </div>

            <!-- Productos -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-100 dark:border-gray-700 mb-6">
                <div class="flex items-center mb-6">
                    <i class="fas fa-shopping-bag text-accent-600 mr-3 text-2xl"></i>
                    <h3 class="text-xl font-bold text-primary-800 dark:text-white">Productos Comprados</h3>
        </div>
                <div class="space-y-4">
                <?php foreach ($items as $it): $sub = ($it['subtotal'] ?? ($it['price']*$it['quantity'])); ?>
                    <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                        <div class="flex items-center gap-4 flex-1">
                        <?php if (!empty($it['imagen'])): ?>
                            <img src="<?= base_url('uploads/' . $it['imagen']) ?>" 
                                 class="w-16 h-16 object-cover rounded-lg border-2 border-gray-200 dark:border-gray-600"/>
                            <?php else: ?>
                            <div class="w-16 h-16 bg-gray-200 dark:bg-gray-600 rounded-lg flex items-center justify-center">
                                <i class="fas fa-image text-gray-400 text-xl"></i>
                            </div>
                        <?php endif; ?>
                            <div class="flex-1">
                                <div class="font-semibold text-primary-800 dark:text-white text-lg mb-1">
                                    <?= esc($it['nombre'] ?? ('Producto #' . $it['product_id'])) ?>
                                </div>
                                <div class="text-primary-500 dark:text-gray-400 text-sm">
                                    <i class="fas fa-box mr-1"></i>Cantidad: <?= (int)$it['quantity'] ?> · 
                                    <i class="fas fa-dollar-sign mr-1"></i>Precio unitario: $<?= number_format((float)$it['price'], 2) ?>
                                </div>
                            </div>
                        </div>
                        <div class="ml-4">
                            <div class="text-2xl font-bold text-accent-600 dark:text-accent-400">
                                $<?= number_format($sub, 2) ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="border-t-2 border-gray-200 dark:border-gray-700 mt-6 pt-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-lg font-semibold text-primary-700 dark:text-gray-300">Subtotal</span>
                        <span class="text-2xl font-bold text-primary-800 dark:text-white">
                            $<?= number_format($subtotal, 2) ?>
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-lg font-semibold text-primary-700 dark:text-gray-300">Envío</span>
                        <span class="text-2xl font-bold text-primary-800 dark:text-white">
                            $<?= number_format($shippingCost, 2) ?>
                        </span>
                    </div>
                    <div class="flex items-center justify-between pt-4 border-t-2 border-gray-200 dark:border-gray-700">
                        <span class="text-xl font-semibold text-primary-700 dark:text-gray-300">Total a Pagar</span>
                        <span class="text-4xl font-extrabold text-accent-600 dark:text-accent-400">
                            $<?= number_format($total, 2) ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Mensaje de agradecimiento -->
            <div class="bg-gradient-to-r from-accent-50 to-blue-50 dark:from-accent-900/20 dark:to-blue-900/20 rounded-2xl shadow-lg p-8 border border-accent-200 dark:border-accent-800 text-center mb-28">
                <i class="fas fa-heart text-blue-500 text-4xl mb-4"></i>
                <h3 class="text-2xl font-bold text-primary-800 dark:text-white mb-2">¡Gracias por tu compra!</h3>
                <p class="text-primary-600 dark:text-gray-300">
                    <?= esc($deliveryMessage) ?>
                </p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Dark Mode Script -->
    <script src="<?= base_url('js/dark-mode-simple.js') ?>"></script>
</body>
</html>


