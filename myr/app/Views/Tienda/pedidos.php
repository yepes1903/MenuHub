<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedidos - <?= esc($tienda['tienda_nombre'] ?? 'Mi Tienda') ?> | MenuHub</title>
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
                        primary: { 50: '#f8fafc', 100: '#f1f5f9', 200: '#e2e8f0', 300: '#cbd5e1', 400: '#94a3b8', 500: '#64748b', 600: '#475569', 700: '#334155', 800: '#1e293b', 900: '#0f172a' },
                        accent: { 50: '#eff6ff', 100: '#dbeafe', 200: '#bfdbfe', 300: '#93c5fd', 400: '#60a5fa', 500: '#3b82f6', 600: '#2563eb', 700: '#1d4ed8', 800: '#1e40af', 900: '#1e3a8a' }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Montserrat', sans-serif; }
        .nav-link { position: relative; font-weight: 500; }
        .nav-link::after { content: ''; position: absolute; width: 0; height: 2px; bottom: -4px; left: 0; background-color: #2563eb; transition: width 0.3s ease; }
        .nav-link:hover::after { width: 100%; }
        .nav-link[href*='pedidos']::after { width: 100% !important; background-color: #2563eb; }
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
                            <?= esc($tienda['tienda_nombre'] ?? 'Mi Tienda') ?> - <span class="text-accent-600">Pedidos</span>
                        </span>
                    </a>
                </div>
                <div class="nav-links hidden md:flex items-center space-x-10">
                    <a href="<?= base_url('tienda/dashboard') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Dashboard</a>
                    <a href="<?= base_url('tienda/perfil') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Perfil</a>
                    <a href="<?= base_url('tienda/productos') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Productos</a>
                    <a href="<?= base_url('tienda/pedidos') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">
                        Pedidos
                        <style>
                            .nav-link[href='<?= base_url('tienda/pedidos') ?>']::after {
                                width: 100% !important;
                                background-color: #2563eb;
                            }
                        </style>
                    </a>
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
        <div id="mobile-menu" class="nav-mobile-panel hidden md:hidden bg-white dark:bg-gray-800 border-t border-gray-200">
            <div class="px-4 py-2 space-y-3">
                <a href="<?= base_url('tienda/dashboard') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Dashboard</a>
                <a href="<?= base_url('tienda/perfil') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Perfil</a>
                <a href="<?= base_url('tienda/productos') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Productos</a>
                <a href="<?= base_url('tienda/pedidos') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Pedidos</a>
                <a href="<?= base_url('logout') ?>" class="block py-2 text-red-600 hover:text-red-800">Cerrar Sesión</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="h-24 md:h-44"></div>
    <section>
        <div class="max-w-7xl mx-auto mb-10 p-8 bg-white dark:bg-gray-800 rounded-xl shadow-lg">
            <!-- Header -->
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-primary-800 dark:text-white">
                        <i class="fas fa-shopping-cart text-accent-600 mr-2"></i>
                        Gestión de Pedidos
                    </h2>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">
                        Administra los pedidos que contienen tus productos
                    </p>
                </div>
                <div class="flex items-center space-x-4">
                    <select id="filterStatus" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        <option value="">Todos los estados</option>
                        <option value="pending">⏳ Pendientes</option>
                        <option value="processing">🔄 En Proceso</option>
                        <option value="completed">✅ Completados</option>
                        <option value="cancelled">❌ Cancelados</option>
                    </select>
                    <button onclick="location.reload()" class="px-4 py-2 bg-accent-600 text-white rounded-lg hover:bg-accent-700 transition">
                        <i class="fas fa-sync-alt mr-2"></i>Actualizar
                    </button>
                </div>
            </div>

            <!-- Estadísticas -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
                <!-- Total Pedidos -->
                <div class="p-4 rounded-xl bg-primary-50 dark:bg-gray-700">
                    <div class="text-sm text-gray-500 dark:text-gray-300">Total de pedidos</div>
                    <div class="text-2xl font-bold text-primary-800 dark:text-white"><?= count($pedidos ?? []) ?></div>
                </div>

                <!-- Pendientes -->
                <div class="p-4 rounded-xl bg-yellow-50 dark:bg-yellow-900/20">
                    <div class="text-sm text-yellow-600 dark:text-yellow-300">Pendientes</div>
                    <div class="text-2xl font-bold text-yellow-800 dark:text-yellow-200"><?= $stats['pendientes'] ?? 0 ?></div>
                </div>

                <!-- En Proceso (Carritos) -->
                <div class="p-4 rounded-xl bg-blue-50 dark:bg-blue-900/20">
                    <div class="text-sm text-blue-600 dark:text-blue-300">En proceso</div>
                    <div class="text-2xl font-bold text-blue-800 dark:text-blue-200"><?= $stats['processing'] ?? 0 ?></div>
                </div>

                <!-- Completados -->
                <div class="p-4 rounded-xl bg-green-50 dark:bg-green-900/20">
                    <div class="text-sm text-green-600 dark:text-green-300">Completados</div>
                    <div class="text-2xl font-bold text-green-800 dark:text-green-200"><?= $stats['completados'] ?? 0 ?></div>
                </div>

                <!-- Cancelados -->
                <div class="p-4 rounded-xl bg-red-50 dark:bg-red-900/20">
                    <div class="text-sm text-red-600 dark:text-red-300">Cancelados</div>
                    <div class="text-2xl font-bold text-red-800 dark:text-red-200"><?= $stats['cancelados'] ?? 0 ?></div>
                </div>
            </div>

            <!-- Sección especial para pedidos en proceso (carritos activos) -->
            <?php 
            $processingOrders = array_filter($pedidos ?? [], function($order) {
                return $order['status'] === 'processing';
            });
            if (!empty($processingOrders)): 
            ?>
            <div class="mb-8 p-6 bg-blue-50 dark:bg-blue-900/20 rounded-xl border border-blue-200 dark:border-blue-800">
                <div class="flex items-center mb-4">
                    <i class="fas fa-shopping-cart text-blue-600 text-xl mr-3"></i>
                    <h3 class="text-lg font-bold text-blue-800 dark:text-blue-200">Carritos Activos</h3>
                    <span class="ml-3 px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium">
                        <?= count($processingOrders) ?> carrito(s) activo(s)
                    </span>
                </div>
                <p class="text-sm text-blue-700 dark:text-blue-300 mb-4">
                    Estos pedidos se crean automáticamente cuando los usuarios agregan tus productos al carrito. 
                    Se actualizan en tiempo real según los cambios en el carrito.
                </p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <?php foreach ($processingOrders as $order): ?>
                    <div class="bg-white dark:bg-gray-800 rounded-lg p-4 border border-blue-200 dark:border-blue-700">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <h4 class="font-bold text-gray-800 dark:text-white">Pedido #<?= esc($order['id']) ?></h4>
                                <p class="text-sm text-gray-600 dark:text-gray-300"><?= esc($order['cliente_nombre']) ?></p>
                            </div>
                            <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">
                                🔄 En proceso
                            </span>
                        </div>
                        <div class="text-lg font-bold text-green-600 dark:text-green-400 mb-2">
                            $<?= number_format($order['total'] ?? 0, 2) ?>
                        </div>
                        <div class="text-xs text-gray-500 dark:text-gray-400 mb-3">
                            Creado: <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?>
                        </div>
                        <div class="text-xs text-gray-600 dark:text-gray-400 mb-3">
                            <i class="fas fa-box mr-1"></i><?= $order['productos_count'] ?> producto(s): <?= esc($order['productos_nombres']) ?>
                        </div>
                        <div class="flex space-x-2">
                            <a href="<?= base_url('tienda/ver-pedido/' . $order['id']) ?>" 
                               class="flex-1 px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm text-center">
                                <i class="fas fa-eye mr-1"></i>Ver detalles
                            </a>
                            <form action="<?= base_url('tienda/pedido/estado/' . $order['id']) ?>" method="post" class="flex-1" onsubmit="return cambiarEstadoForm(event, <?= $order['id'] ?>)">
                                <?= csrf_field() ?>
                                <select name="status" onchange="this.form.submit()" 
                                        class="w-full px-2 py-2 text-sm rounded-lg border border-gray-300 focus:ring-2 focus:ring-accent-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                    <option value="processing" selected>En proceso</option>
                                    <option value="pending">Marcar como pendiente</option>
                                    <option value="completed">Completar</option>
                                    <option value="cancelled">Cancelar</option>
                                </select>
                            </form>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Tabla de Pedidos -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-primary-100 dark:bg-primary-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Cliente</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Productos</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Estado</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Fecha</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-primary-800 dark:text-white uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700" id="pedidos-tbody">
                            <?php if (empty($pedidos)): ?>
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <i class="fas fa-inbox text-4xl text-gray-400 mb-3"></i>
                                            <p class="text-gray-500 dark:text-gray-400">No hay pedidos disponibles</p>
                                            <p class="text-sm text-gray-400 dark:text-gray-500 mt-1">Los pedidos de tus productos aparecerán aquí</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($pedidos as $pedido): ?>
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition pedido-row" data-estado="<?= esc($pedido['status'] ?? 'pendiente') ?>">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="text-sm font-medium text-gray-900 dark:text-white">#<?= esc($pedido['id']) ?></span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-10 w-10 bg-accent-100 dark:bg-accent-900 rounded-full flex items-center justify-center">
                                                    <span class="text-accent-600 font-bold"><?= strtoupper(substr($pedido['cliente_nombre'] ?? 'U', 0, 1)) ?></span>
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900 dark:text-white"><?= esc($pedido['cliente_nombre'] ?? 'Cliente') ?></div>
                                                    <div class="text-sm text-gray-500 dark:text-gray-400"><?= esc($pedido['cliente_email'] ?? '') ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm text-gray-900 dark:text-white"><?= esc($pedido['productos_count'] ?? 1) ?> producto(s)</div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400"><?= esc($pedido['productos_nombres'] ?? '') ?></div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="text-sm font-bold text-gray-900 dark:text-white">$<?= number_format($pedido['total'] ?? 0, 2) ?></span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <?php
                                            $estado = $pedido['status'] ?? 'pending';
                                            $estadoClasses = [
                                                'pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
                                                'processing' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
                                                'completed' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                                                'cancelled' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200'
                                            ];
                                            $estadoTexto = [
                                                'pending' => 'Pendiente',
                                                'processing' => 'En Proceso',
                                                'completed' => 'Completado',
                                                'cancelled' => 'Cancelado'
                                            ];
                                            ?>
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $estadoClasses[$estado] ?? $estadoClasses['pending'] ?>">
                                                <?= $estadoTexto[$estado] ?? 'Pendiente' ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            <?= date('d/m/Y H:i', strtotime($pedido['created_at'] ?? 'now')) ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex space-x-2">
                                                <a href="<?= base_url('tienda/ver-pedido/' . $pedido['id']) ?>" 
                                                   class="px-3 py-1 bg-blue-600 text-white rounded-full hover:bg-blue-700 transition text-xs"
                                                   title="Ver detalles">
                                                    <i class="fas fa-eye mr-1"></i>Ver
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Menú móvil
        document.getElementById('mobile-menu-button')?.addEventListener('click', () => {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });

        // Filtro por estado
        document.getElementById('filterStatus')?.addEventListener('change', function() {
            const selectedStatus = this.value;
            const rows = document.querySelectorAll('.pedido-row');
            
            rows.forEach(row => {
                if (selectedStatus === '' || row.dataset.estado === selectedStatus) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Ver detalle del pedido
        async function verDetallePedido(pedidoId) {
            try {
                const res = await fetch(`<?= base_url('tienda/pedido') ?>/${pedidoId}`);
                const data = await res.json();
                
                if (data.success) {
                    const pedido = data.pedido;
                    Swal.fire({
                        title: `Pedido #${pedido.id}`,
                        html: `
                            <div class="text-left">
                                <p><strong>Cliente:</strong> ${pedido.cliente_nombre}</p>
                                <p><strong>Email:</strong> ${pedido.cliente_email}</p>
                                <p><strong>Teléfono:</strong> ${pedido.cliente_telefono || 'N/A'}</p>
                                <p><strong>Dirección:</strong> ${pedido.direccion || 'N/A'}</p>
                                <hr class="my-3">
                                <p><strong>Productos:</strong></p>
                                <ul class="list-disc ml-5">
                                    ${pedido.items.map(item => `<li>${item.nombre} x${item.cantidad} - $${item.precio}</li>`).join('')}
                                </ul>
                                <hr class="my-3">
                                <p><strong>Total:</strong> $${pedido.total}</p>
                                <p><strong>Estado:</strong> ${pedido.estado}</p>
                                <p><strong>Fecha:</strong> ${pedido.fecha_pedido}</p>
                            </div>
                        `,
                        width: 600,
                        confirmButtonText: 'Cerrar'
                    });
                }
            } catch (err) {
                Swal.fire('Error', 'No se pudo cargar el detalle del pedido', 'error');
            }
        }

        // Cambiar estado del pedido (desde botón)
        async function cambiarEstado(pedidoId, estadoActual) {
            const { value: nuevoEstado } = await Swal.fire({
                title: 'Cambiar Estado del Pedido',
                input: 'select',
                inputOptions: {
                    'pending': 'Pendiente',
                    'processing': 'En Proceso',
                    'completed': 'Completado',
                    'cancelled': 'Cancelado'
                },
                inputValue: estadoActual,
                showCancelButton: true,
                confirmButtonText: 'Actualizar',
                cancelButtonText: 'Cancelar'
            });

            if (nuevoEstado && nuevoEstado !== estadoActual) {
                try {
                    const res = await fetch(`<?= base_url('tienda/pedido/estado') ?>/${pedidoId}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({
                            estado: nuevoEstado,
                            <?= csrf_token() ?>: '<?= csrf_hash() ?>'
                        })
                    });

                    const data = await res.json();
                    
                    if (data.success) {
                        Swal.fire('¡Actualizado!', 'El estado del pedido ha sido actualizado', 'success')
                            .then(() => location.reload());
                    } else {
                        Swal.fire('Error', data.error || 'No se pudo actualizar el estado', 'error');
                    }
                } catch (err) {
                    Swal.fire('Error', 'Error al actualizar el estado', 'error');
                }
            }
        }

        // Cambiar estado desde formulario (carritos activos)
        function cambiarEstadoForm(event, pedidoId) {
            event.preventDefault();
            const form = event.target;
            const nuevoEstado = form.status.value;
            
            // Enviar mediante AJAX
            fetch(`<?= base_url('tienda/pedido/estado') ?>/${pedidoId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    estado: nuevoEstado,
                    <?= csrf_token() ?>: '<?= csrf_hash() ?>'
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    Swal.fire('Error', data.error || 'No se pudo actualizar el estado', 'error');
                }
            })
            .catch(err => {
                Swal.fire('Error', 'Error al actualizar el estado', 'error');
            });
            
            return false;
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
