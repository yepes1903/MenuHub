<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reseñas de <?= esc($tienda['tienda_nombre']) ?> - MenuHub</title>
    <link rel="icon" type="image/png" href="<?= base_url('images/Menu.png') ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body { font-family: 'Montserrat', sans-serif; }
        .rating-bar { height: 8px; background: linear-gradient(to right, #fbbf24, #f59e0b); border-radius: 4px; }
        .review-card { transition: all 0.3s ease; }
        .review-card:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
    </style>
    <link rel="stylesheet" href="<?= base_url('css/navbar.css') ?>">
</head>
<body class="bg-gray-50">
    <!-- Navegación -->
    <nav class="site-navbar bg-white shadow-md fixed w-full z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="nav-wrapper flex justify-between h-16">
                <div class="flex items-center">
                    <a href="<?= base_url('resenas') ?>" class="flex items-center space-x-3">
                        <i class="fas fa-arrow-left text-accent-600 text-xl"></i>
                        <span class="text-xl font-bold text-primary-800">Volver a Reseñas</span>
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="<?= base_url('resenas/tienda/' . $tienda['id'] . '/crear') ?>" 
                       class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition duration-300">
                        <i class="fas fa-plus mr-2"></i>Escribir Reseña
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenido Principal -->
    <div class="pt-20 pb-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Información del Local -->
            <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
                <div class="flex flex-col md:flex-row items-start md:items-center space-y-6 md:space-y-0 md:space-x-8">
                    <div class="w-24 h-24 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center">
                        <i class="fas fa-store text-white text-3xl"></i>
                    </div>
                    <div class="flex-1">
                        <h1 class="text-4xl font-bold text-gray-800 mb-2"><?= esc($tienda['tienda_nombre']) ?></h1>
                        <p class="text-xl text-gray-600 mb-4"><?= esc($tienda['categoria']) ?></p>
                        <div class="flex flex-col md:flex-row md:items-center space-y-2 md:space-y-0 md:space-x-6">
                            <div class="flex items-center">
                                <i class="fas fa-map-marker-alt text-gray-400 mr-2"></i>
                                <span class="text-gray-600"><?= esc($tienda['direccion']) ?></span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-phone text-gray-400 mr-2"></i>
                                <span class="text-gray-600"><?= esc($tienda['telefono']) ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Estadísticas de Reseñas -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
                <!-- Rating Promedio -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="text-center">
                        <div class="text-5xl font-bold text-green-600 mb-2">
                            <?= $stats['average_rating'] ?? 0 ?>
                        </div>
                        <div class="flex justify-center mb-3">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <?php if ($i <= round($stats['average_rating'] ?? 0)): ?>
                                    <i class="fas fa-star text-yellow-400 text-xl"></i>
                                <?php else: ?>
                                    <i class="far fa-star text-gray-300 text-xl"></i>
                                <?php endif; ?>
                            <?php endfor; ?>
                        </div>
                        <p class="text-lg font-semibold text-gray-800">Calificación Promedio</p>
                        <p class="text-sm text-gray-500">Basado en <?= $stats['total_reviews'] ?? 0 ?> reseñas</p>
                    </div>
                </div>

                <!-- Total de Reseñas -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="text-center">
                        <div class="text-5xl font-bold text-blue-600 mb-2">
                            <?= $stats['total_reviews'] ?? 0 ?>
                        </div>
                        <i class="fas fa-comments text-blue-500 text-3xl mb-3"></i>
                        <p class="text-lg font-semibold text-gray-800">Total de Reseñas</p>
                        <p class="text-sm text-gray-500">Opiniones de clientes</p>
                    </div>
                </div>

                <!-- Acción -->
                <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white">
                    <div class="text-center">
                        <i class="fas fa-star text-white text-4xl mb-4"></i>
                        <h3 class="text-xl font-bold mb-2">¿Ya visitaste este local?</h3>
                        <p class="text-green-100 mb-4">Comparte tu experiencia con otros usuarios</p>
                        <a href="<?= base_url('resenas/tienda/' . $tienda['id'] . '/crear') ?>" 
                           class="inline-block bg-white text-green-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition duration-300">
                            <i class="fas fa-edit mr-2"></i>Escribir Reseña
                        </a>
                    </div>
                </div>
            </div>

            <!-- Mensajes de éxito/error -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-8 text-center">
                    <i class="fas fa-check-circle mr-2"></i><?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>
            
            <?php if (session()->getFlashdata('error')): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-8 text-center">
                    <i class="fas fa-exclamation-circle mr-2"></i><?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <!-- Lista de Reseñas -->
            <div class="bg-white rounded-xl shadow-lg p-8">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">
                        <i class="fas fa-comments text-green-500 mr-3"></i>Reseñas de Clientes
                    </h2>
                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">
                        <?= count($reviews) ?> reseñas
                    </span>
                </div>

                <?php if (!empty($reviews) && is_array($reviews)): ?>
                    <div class="space-y-6">
                        <?php foreach ($reviews as $review): ?>
                            <div class="review-card bg-gray-50 rounded-lg p-6 border-l-4 border-green-500">
                                <div class="flex items-start space-x-4">
                                    <!-- Avatar del usuario -->
                                    <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center text-white font-bold text-lg">
                                        <?= strtoupper(substr($review['username'] ?? 'U', 0, 1)) ?>
                                    </div>
                                    
                                    <div class="flex-1">
                                        <!-- Información del usuario y rating -->
                                        <div class="flex items-center justify-between mb-3">
                                            <div>
                                                <h4 class="text-lg font-semibold text-gray-800"><?= esc($review['username'] ?? 'Usuario') ?></h4>
                                                <div class="flex items-center">
                                                    <div class="flex text-yellow-400 mr-3">
                                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                                            <?php if ($i <= ($review['rating'] ?? 0)): ?>
                                                                <i class="fas fa-star"></i>
                                                            <?php else: ?>
                                                                <i class="far fa-star"></i>
                                                            <?php endif; ?>
                                                        <?php endfor; ?>
                                                    </div>
                                                    <span class="text-sm text-gray-500"><?= $review['rating'] ?? 0 ?>/5</span>
                                                </div>
                                            </div>
                                            <span class="text-sm text-gray-500">
                                                <i class="far fa-clock mr-1"></i>
                                                <?= date('d M Y', strtotime($review['created_at'] ?? 'now')) ?>
                                            </span>
                                        </div>
                                        
                                        <!-- Título y comentario -->
                                        <h5 class="font-bold text-gray-800 mb-2 text-lg"><?= esc($review['title'] ?? 'Sin título') ?></h5>
                                        <p class="text-gray-600 mb-4 leading-relaxed"><?= esc($review['comment'] ?? '') ?></p>
                                        
                                        <!-- Mostrar aspectos evaluados si existen -->
                                        <?php if (!empty($review['aspectos_evaluacion'])): ?>
                                            <?php 
                                            $aspectos = json_decode($review['aspectos_evaluacion'], true);
                                            if ($aspectos && is_array($aspectos)): 
                                            ?>
                                                <div class="mt-4 p-4 bg-green-50 rounded-lg border border-green-200">
                                                    <h6 class="text-sm font-semibold text-green-800 mb-3">
                                                        <i class="fas fa-chart-bar mr-2"></i>Evaluación Detallada
                                                    </h6>
                                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                                        <?php 
                                                        $aspectosLabels = [
                                                            'sabor' => ['Sabor', 'fas fa-utensils', 'text-orange-500'],
                                                            'presentacion' => ['Presentación', 'fas fa-eye', 'text-blue-500'],
                                                            'temperatura' => ['Temperatura', 'fas fa-thermometer-half', 'text-red-500'],
                                                            'atencion' => ['Atención', 'fas fa-concierge-bell', 'text-green-500'],
                                                            'velocidad' => ['Velocidad', 'fas fa-clock', 'text-yellow-500'],
                                                            'amabilidad' => ['Amabilidad', 'fas fa-smile', 'text-pink-500'],
                                                            'limpieza' => ['Limpieza', 'fas fa-broom', 'text-blue-600'],
                                                            'decoracion' => ['Decoración', 'fas fa-palette', 'text-purple-500'],
                                                            'comodidad' => ['Comodidad', 'fas fa-couch', 'text-indigo-500'],
                                                            'precios' => ['Precios', 'fas fa-dollar-sign', 'text-green-600'],
                                                            'cantidad' => ['Cantidad', 'fas fa-weight', 'text-orange-600'],
                                                            'valor' => ['Valor', 'fas fa-star', 'text-yellow-600']
                                                        ];
                                                        
                                                        foreach ($aspectos as $aspecto => $valor): 
                                                            if (isset($aspectosLabels[$aspecto]) && $valor > 0):
                                                        ?>
                                                            <div class="flex items-center justify-between p-2 bg-white rounded-lg">
                                                                <div class="flex items-center">
                                                                    <i class="<?= $aspectosLabels[$aspecto][1] ?> <?= $aspectosLabels[$aspecto][2] ?> mr-2"></i>
                                                                    <span class="text-sm text-gray-700"><?= $aspectosLabels[$aspecto][0] ?></span>
                                                                </div>
                                                                <div class="flex items-center">
                                                                    <div class="w-16 h-2 bg-gray-200 rounded-full mr-2">
                                                                        <div class="h-2 bg-green-500 rounded-full" style="width: <?= ($valor / 5) * 100 ?>%"></div>
                                                                    </div>
                                                                    <span class="text-sm font-medium text-green-600"><?= $valor ?>/5</span>
                                                                </div>
                                                            </div>
                                                        <?php 
                                                            endif;
                                                        endforeach; 
                                                        ?>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                        
                                        <!-- Mostrar aspectos destacados si existen -->
                                        <?php if (!empty($review['destacados'])): ?>
                                            <?php 
                                            $destacados = json_decode($review['destacados'], true);
                                            if ($destacados && is_array($destacados) && count($destacados) > 0): 
                                            ?>
                                                <div class="mt-4">
                                                    <h6 class="text-sm font-semibold text-green-800 mb-3">
                                                        <i class="fas fa-star mr-2"></i>Aspectos Destacados
                                                    </h6>
                                                    <div class="flex flex-wrap gap-2">
                                                        <?php 
                                                        $destacadosLabels = [
                                                            'comida_deliciosa' => ['🍽️ Comida Deliciosa', 'bg-orange-100 text-orange-800'],
                                                            'servicio_rapido' => ['⏰ Servicio Rápido', 'bg-green-100 text-green-800'],
                                                            'ambiente_agradable' => ['❤️ Ambiente Agradable', 'bg-pink-100 text-pink-800'],
                                                            'buenos_precios' => ['💰 Buenos Precios', 'bg-yellow-100 text-yellow-800'],
                                                            'personal_amable' => ['😊 Personal Amable', 'bg-purple-100 text-purple-800'],
                                                            'limpieza' => ['🧹 Muy Limpio', 'bg-blue-100 text-blue-800'],
                                                            'ubicacion_conveniente' => ['📍 Buena Ubicación', 'bg-red-100 text-red-800'],
                                                            'variedad_menu' => ['📋 Variedad en Menú', 'bg-indigo-100 text-indigo-800']
                                                        ];
                                                        
                                                        foreach ($destacados as $destacado): 
                                                            if (isset($destacadosLabels[$destacado])):
                                                        ?>
                                                            <span class="text-sm px-3 py-1 rounded-full <?= $destacadosLabels[$destacado][1] ?>">
                                                                <?= $destacadosLabels[$destacado][0] ?>
                                                            </span>
                                                        <?php 
                                                            endif;
                                                        endforeach; 
                                                        ?>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                        
                                        <!-- Imagen si existe -->
                                        <?php if (!empty($review['image'])): ?>
                                            <div class="mt-4">
                                                <img src="<?= base_url('uploads/reviews/' . $review['image']) ?>" 
                                                     alt="Imagen de reseña" 
                                                     class="rounded-lg w-full max-w-md h-48 object-cover shadow-md">
                                            </div>
                                        <?php endif; ?>
                                        
                                        <!-- Botones de acción para el propietario de la reseña -->
                                        <?php if (session('id') == $review['user_id']): ?>
                                            <div class="flex space-x-2 mt-4">
                                                <a href="<?= base_url('resenas/editar/' . $review['id']) ?>" 
                                                   class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2 px-4 rounded transition duration-300">
                                                   <i class="fas fa-edit mr-1"></i>Editar
                                                </a>
                                                <a href="<?= base_url('resenas/confirmar-eliminar/' . $review['id']) ?>" 
                                                   class="bg-red-600 hover:bg-red-700 text-white text-sm font-medium py-2 px-4 rounded transition duration-300">
                                                   <i class="fas fa-trash mr-1"></i>Eliminar
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <!-- Sin reseñas -->
                    <div class="text-center py-12">
                        <div class="bg-gray-100 rounded-full w-24 h-24 flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-comment-slash text-4xl text-gray-400"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">Aún no hay reseñas</h3>
                        <p class="text-gray-600 mb-6">Sé el primero en compartir tu experiencia en este local</p>
                        <a href="<?= base_url('resenas/tienda/' . $tienda['id'] . '/crear') ?>" 
                           class="inline-block bg-green-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-green-700 transition duration-300">
                            <i class="fas fa-edit mr-2"></i>Escribir Primera Reseña
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Información Adicional -->
            <div class="mt-8 bg-blue-50 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-blue-800 mb-4">
                    <i class="fas fa-info-circle mr-2"></i>Información del Local
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="font-semibold text-blue-800 mb-2">Detalles</h4>
                        <ul class="space-y-2 text-blue-700">
                            <li><i class="fas fa-store mr-2"></i>Categoría: <?= esc($tienda['categoria']) ?></li>
                            <li><i class="fas fa-map-marker-alt mr-2"></i>Dirección: <?= esc($tienda['direccion']) ?></li>
                            <li><i class="fas fa-phone mr-2"></i>Teléfono: <?= esc($tienda['telefono']) ?></li>
                            <?php if (!empty($tienda['horario'])): ?>
                                <li><i class="fas fa-clock mr-2"></i>Horarios: <?= esc($tienda['horario']) ?></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold text-blue-800 mb-2">Estado</h4>
                        <div class="flex items-center">
                            <?php if ($tienda['estado'] === 'activo'): ?>
                                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">
                                    <i class="fas fa-check-circle mr-1"></i>Activo
                                </span>
                            <?php else: ?>
                                <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-semibold">
                                    <i class="fas fa-clock mr-1"></i><?= ucfirst($tienda['estado']) ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Animaciones suaves
        document.addEventListener('DOMContentLoaded', function() {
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
        });
    </script>
</body>
</html>
