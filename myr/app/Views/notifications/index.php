<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notificaciones | MenuHub</title>
    <link rel="icon" type="image/png" href="<?= base_url('images/Menu.png') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
    <style>
        body { font-family: 'Montserrat', sans-serif; }
    </style>
    <link rel="stylesheet" href="<?= base_url('css/navbar.css') ?>">
</head>
<body class="bg-gray-50 dark:bg-gray-900">
    <!-- Navbar -->
    <nav class="site-navbar bg-white dark:bg-gray-800 shadow-md fixed w-full z-50">
        <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="nav-wrapper flex justify-between h-20">
                <div class="flex items-center">
                    <a href="<?= base_url('admin') ?>" class="flex items-center space-x-3">
                        <span class="text-xl font-bold text-primary-800 dark:text-white">
                            <i class="fas fa-bell text-accent-600 mr-2"></i>
                            Notificaciones
                        </span>
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="<?= base_url('admin') ?>" class="px-4 py-2 bg-accent-600 text-white rounded-lg hover:bg-accent-700 transition duration-300">
                        <i class="fas fa-arrow-left mr-2"></i>Volver al Panel
                    </a>
                    <button onclick="markAllAsRead()" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition duration-300">
                        <i class="fas fa-check-double mr-2"></i>Marcar Todas como Leídas
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <div class="pt-24 pb-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-4">
                    <i class="fas fa-bell text-accent-600 mr-3"></i>Centro de Notificaciones
                </h1>
                <p class="text-gray-600 dark:text-gray-300">Mantente al día con todas las actividades del sistema</p>
            </div>

            <!-- Estadísticas -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-blue-100 dark:bg-blue-900">
                            <i class="fas fa-bell text-blue-600 dark:text-blue-400 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total</p>
                            <p class="text-2xl font-semibold text-gray-900 dark:text-white"><?= $stats['total'] ?? 0 ?></p>
                        </div>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-red-100 dark:bg-red-900">
                            <i class="fas fa-exclamation-circle text-red-600 dark:text-red-400 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">No Leídas</p>
                            <p class="text-2xl font-semibold text-gray-900 dark:text-white"><?= $stats['unread'] ?? 0 ?></p>
                        </div>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-100 dark:bg-green-900">
                            <i class="fas fa-check-circle text-green-600 dark:text-green-400 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Leídas</p>
                            <p class="text-2xl font-semibold text-gray-900 dark:text-white"><?= ($stats['total'] ?? 0) - ($stats['unread'] ?? 0) ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lista de Notificaciones -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white">
                        <i class="fas fa-list mr-2"></i>Historial de Notificaciones
                    </h2>
                </div>
                
                <div class="divide-y divide-gray-200 dark:divide-gray-700">
                    <?php if (!empty($notifications)): ?>
                        <?php foreach ($notifications as $notification): ?>
                            <div class="p-6 hover:bg-gray-50 dark:hover:bg-gray-700 transition duration-200 <?= !$notification['is_read'] ? 'bg-blue-50 dark:bg-blue-900/20 border-l-4 border-blue-500' : '' ?>">
                                <div class="flex items-start justify-between">
                                    <div class="flex items-start space-x-4 flex-1">
                                        <div class="flex-shrink-0">
                                            <?php
                                            $iconClass = 'fas fa-bell';
                                            $iconColor = 'text-gray-500';
                                            
                                            switch ($notification['type']) {
                                                case 'new_store_request':
                                                    $iconClass = 'fas fa-store';
                                                    $iconColor = 'text-orange-500';
                                                    break;
                                                case 'new_review':
                                                    $iconClass = 'fas fa-star';
                                                    $iconColor = 'text-yellow-500';
                                                    break;
                                                case 'new_user':
                                                    $iconClass = 'fas fa-user-plus';
                                                    $iconColor = 'text-green-500';
                                                    break;
                                                case 'order_update':
                                                    $iconClass = 'fas fa-shopping-cart';
                                                    $iconColor = 'text-blue-500';
                                                    break;
                                                case 'product_update':
                                                    $iconClass = 'fas fa-box';
                                                    $iconColor = 'text-purple-500';
                                                    break;
                                                case 'system_alert':
                                                    $iconClass = 'fas fa-exclamation-triangle';
                                                    $iconColor = 'text-red-500';
                                                    break;
                                            }
                                            ?>
                                            <div class="p-2 rounded-full bg-gray-100 dark:bg-gray-600">
                                                <i class="<?= $iconClass ?> <?= $iconColor ?> text-lg"></i>
                                            </div>
                                        </div>
                                        
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center space-x-2 mb-1">
                                                <h3 class="text-lg font-medium text-gray-900 dark:text-white">
                                                    <?= esc($notification['title']) ?>
                                                </h3>
                                                <?php if (!$notification['is_read']): ?>
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                                        Nuevo
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                            
                                            <p class="text-gray-600 dark:text-gray-300 mb-2">
                                                <?= esc($notification['message']) ?>
                                            </p>
                                            
                                            <div class="flex items-center space-x-4 text-sm text-gray-500 dark:text-gray-400">
                                                <span>
                                                    <i class="fas fa-clock mr-1"></i>
                                                    <?= date('d/m/Y H:i', strtotime($notification['created_at'])) ?>
                                                </span>
                                                <span>
                                                    <i class="fas fa-tag mr-1"></i>
                                                    <?= ucfirst(str_replace('_', ' ', $notification['type'])) ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-center space-x-2">
                                        <?php if (!$notification['is_read']): ?>
                                            <button onclick="markAsRead(<?= $notification['id'] ?>)" 
                                                    class="p-2 text-blue-600 hover:text-blue-800 hover:bg-blue-100 dark:hover:bg-blue-900 rounded-full transition duration-200"
                                                    title="Marcar como leída">
                                                <i class="fas fa-check text-sm"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="p-12 text-center">
                            <div class="mx-auto w-24 h-24 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mb-4">
                                <i class="fas fa-bell-slash text-gray-400 text-3xl"></i>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">No hay notificaciones</h3>
                            <p class="text-gray-500 dark:text-gray-400">Cuando tengas notificaciones, aparecerán aquí.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Marcar notificación como leída
        function markAsRead(notificationId) {
            fetch(`<?= base_url('notifications/mark-as-read') ?>/${notificationId}`, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Recargar la página para actualizar el estado
                    location.reload();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message || 'Error al marcar como leída'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error de conexión'
                });
            });
        }

        // Marcar todas como leídas
        function markAllAsRead() {
            Swal.fire({
                title: '¿Marcar todas como leídas?',
                text: 'Esta acción no se puede deshacer',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#ef4444',
                confirmButtonText: 'Sí, marcar todas',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('<?= base_url('notifications/mark-all-read') ?>', {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Éxito',
                                text: 'Todas las notificaciones han sido marcadas como leídas'
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: data.message || 'Error al marcar como leídas'
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error de conexión'
                        });
                    });
                }
            });
        }
    </script>
</body>
</html>




