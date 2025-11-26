<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evaluar Local - MenuHub</title>
    <link rel="icon" type="image/png" href="<?= base_url('images/Menu.png') ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body { font-family: 'Montserrat', sans-serif; }
        .rating-slider { 
            -webkit-appearance: none; 
            appearance: none; 
            height: 8px; 
            border-radius: 5px; 
            background: #ddd; 
            outline: none; 
            transition: background 0.3s;
        }
        .rating-slider::-webkit-slider-thumb { 
            -webkit-appearance: none; 
            appearance: none; 
            width: 24px; 
            height: 24px; 
            border-radius: 50%; 
            background: #10b981; 
            cursor: pointer; 
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }
        .rating-slider::-moz-range-thumb { 
            width: 24px; 
            height: 24px; 
            border-radius: 50%; 
            background: #10b981; 
            cursor: pointer; 
            border: none;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }
        .category-card { 
            transition: all 0.3s ease; 
            cursor: pointer; 
            border: 2px solid transparent;
        }
        .category-card:hover { 
            transform: translateY(-2px); 
            box-shadow: 0 8px 25px rgba(0,0,0,0.1); 
        }
        .category-card.selected { 
            border-color: #10b981; 
            background: linear-gradient(135deg, #ecfdf5, #d1fae5);
        }
        .emoji-rating { 
            font-size: 2rem; 
            cursor: pointer; 
            transition: transform 0.2s; 
            filter: grayscale(1);
        }
        .emoji-rating:hover { 
            transform: scale(1.2); 
            filter: grayscale(0);
        }
        .emoji-rating.selected { 
            filter: grayscale(0); 
            transform: scale(1.1);
        }
        .form-section { 
            background: linear-gradient(135deg, #f8fafc, #f1f5f9); 
            border-radius: 16px; 
            padding: 2rem; 
            margin-bottom: 2rem;
            border: 1px solid #e2e8f0;
        }
        .progress-bar { 
            height: 6px; 
            background: linear-gradient(90deg, #10b981, #059669); 
            border-radius: 3px; 
            transition: width 0.5s ease;
        }
    </style>
    <link rel="stylesheet" href="<?= base_url('css/navbar.css') ?>">
</head>
<body class="bg-gradient-to-br from-green-50 to-blue-50 min-h-screen">
    <!-- Navegación -->
    <nav class="site-navbar bg-white/90 backdrop-blur-md shadow-lg fixed w-full z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="nav-wrapper flex justify-between h-16">
                <div class="flex items-center">
                    <a href="<?= base_url('resenas') ?>" class="flex items-center space-x-3 group">
                        <i class="fas fa-arrow-left text-green-600 text-xl group-hover:text-green-700 transition-colors"></i>
                        <span class="text-xl font-bold text-gray-800 group-hover:text-green-700 transition-colors">Volver a Reseñas</span>
                    </a>
                </div>
                <div class="flex items-center">
                    <span class="text-lg text-green-600 font-semibold">
                        <i class="fas fa-store mr-2"></i>Evaluar Local
                    </span>
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenido Principal -->
    <div class="pt-20 pb-12">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Información del Local -->
            <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl p-8 mb-8 border border-white/20">
                <div class="flex flex-col md:flex-row items-start md:items-center space-y-4 md:space-y-0 md:space-x-8">
                    <div class="w-24 h-24 bg-gradient-to-br from-green-500 via-green-600 to-emerald-600 rounded-2xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-store text-white text-3xl"></i>
                    </div>
                    <div class="flex-1">
                        <h1 class="text-4xl font-bold text-gray-800 mb-2"><?= esc($tienda['tienda_nombre']) ?></h1>
                        <p class="text-xl text-gray-600 mb-3"><?= esc($tienda['categoria']) ?></p>
                        <div class="flex flex-col md:flex-row md:items-center space-y-2 md:space-y-0 md:space-x-6">
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-map-marker-alt text-green-500 mr-3"></i>
                                <span><?= esc($tienda['direccion']) ?></span>
                            </div>
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-phone text-green-500 mr-3"></i>
                                <span><?= esc($tienda['telefono']) ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Barra de Progreso -->
            <div class="bg-white/80 backdrop-blur-sm rounded-xl shadow-lg p-4 mb-8">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-medium text-gray-600">Progreso de la evaluación</span>
                    <span class="text-sm font-medium text-green-600" id="progressText">0%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="progress-bar" id="progressBar" style="width: 0%"></div>
                </div>
            </div>

            <!-- Formulario de Evaluación -->
            <form action="<?= base_url('resenas/tienda/' . $tienda['id'] . '/guardar') ?>" method="post" enctype="multipart/form-data" id="reviewForm">
                
                <!-- Sección 1: Experiencia General -->
                <div class="form-section" id="section1">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-xl flex items-center justify-center mr-4">
                            <i class="fas fa-star text-white text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800">Experiencia General</h2>
                            <p class="text-gray-600">¿Cómo calificarías tu experiencia en este local?</p>
                        </div>
                    </div>
                    
                    <div class="space-y-6">
                        <!-- Rating con Emojis -->
                        <div>
                            <label class="block text-lg font-semibold text-gray-700 mb-4">Tu experiencia fue:</label>
                            <div class="flex justify-center space-x-8">
                                <div class="text-center">
                                    <span class="emoji-rating" data-rating="1" data-emoji="😞">😞</span>
                                    <p class="text-sm text-gray-600 mt-2">Muy mala</p>
                                </div>
                                <div class="text-center">
                                    <span class="emoji-rating" data-rating="2" data-emoji="😐">😐</span>
                                    <p class="text-sm text-gray-600 mt-2">Mala</p>
                                </div>
                                <div class="text-center">
                                    <span class="emoji-rating" data-rating="3" data-emoji="🙂">🙂</span>
                                    <p class="text-sm text-gray-600 mt-2">Regular</p>
                                </div>
                                <div class="text-center">
                                    <span class="emoji-rating" data-rating="4" data-emoji="😊">😊</span>
                                    <p class="text-sm text-gray-600 mt-2">Buena</p>
                                </div>
                                <div class="text-center">
                                    <span class="emoji-rating" data-rating="5" data-emoji="🤩">🤩</span>
                                    <p class="text-sm text-gray-600 mt-2">Excelente</p>
                                </div>
                            </div>
                            <input type="hidden" name="rating" id="ratingInput" value="0" required>
                        </div>

                        <!-- Título de la reseña -->
                        <div>
                            <label for="title" class="block text-lg font-semibold text-gray-700 mb-3">
                                <i class="fas fa-heading text-blue-500 mr-2"></i>Resume tu experiencia
                            </label>
                            <input type="text" 
                                   id="title" 
                                   name="title" 
                                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-200 transition-all" 
                                   placeholder="Ej: Una experiencia increíble, definitivamente volveré"
                                   maxlength="255"
                                   required>
                        </div>
                    </div>
                </div>

                <!-- Sección 2: Aspectos Específicos -->
                <div class="form-section" id="section2">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center mr-4">
                            <i class="fas fa-clipboard-list text-white text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800">Aspectos Específicos</h2>
                            <p class="text-gray-600">Evalúa diferentes aspectos del local</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Calidad de la Comida -->
                        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-utensils text-orange-500 mr-3"></i>Calidad de la Comida
                            </h3>
                            <div class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">Sabor</span>
                                    <span class="text-sm font-medium text-gray-800" id="saborValue">5</span>
                                </div>
                                <input type="range" name="sabor" min="1" max="5" value="5" class="rating-slider" id="saborSlider">
                                
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">Presentación</span>
                                    <span class="text-sm font-medium text-gray-800" id="presentacionValue">5</span>
                                </div>
                                <input type="range" name="presentacion" min="1" max="5" value="5" class="rating-slider" id="presentacionSlider">
                                
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">Temperatura</span>
                                    <span class="text-sm font-medium text-gray-800" id="temperaturaValue">5</span>
                                </div>
                                <input type="range" name="temperatura" min="1" max="5" value="5" class="rating-slider" id="temperaturaSlider">
                            </div>
                        </div>

                        <!-- Servicio -->
                        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-concierge-bell text-green-500 mr-3"></i>Servicio
                            </h3>
                            <div class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">Atención</span>
                                    <span class="text-sm font-medium text-gray-800" id="atencionValue">5</span>
                                </div>
                                <input type="range" name="atencion" min="1" max="5" value="5" class="rating-slider" id="atencionSlider">
                                
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">Velocidad</span>
                                    <span class="text-sm font-medium text-gray-800" id="velocidadValue">5</span>
                                </div>
                                <input type="range" name="velocidad" min="1" max="5" value="5" class="rating-slider" id="velocidadSlider">
                                
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">Amabilidad</span>
                                    <span class="text-sm font-medium text-gray-800" id="amabilidadValue">5</span>
                                </div>
                                <input type="range" name="amabilidad" min="1" max="5" value="5" class="rating-slider" id="amabilidadSlider">
                            </div>
                        </div>

                        <!-- Ambiente -->
                        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-home text-purple-500 mr-3"></i>Ambiente
                            </h3>
                            <div class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">Limpieza</span>
                                    <span class="text-sm font-medium text-gray-800" id="limpiezaValue">5</span>
                                </div>
                                <input type="range" name="limpieza" min="1" max="5" value="5" class="rating-slider" id="limpiezaSlider">
                                
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">Decoración</span>
                                    <span class="text-sm font-medium text-gray-800" id="decoracionValue">5</span>
                                </div>
                                <input type="range" name="decoracion" min="1" max="5" value="5" class="rating-slider" id="decoracionSlider">
                                
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">Comodidad</span>
                                    <span class="text-sm font-medium text-gray-800" id="comodidadValue">5</span>
                                </div>
                                <input type="range" name="comodidad" min="1" max="5" value="5" class="rating-slider" id="comodidadSlider">
                            </div>
                        </div>

                        <!-- Relación Calidad-Precio -->
                        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-dollar-sign text-yellow-500 mr-3"></i>Relación Calidad-Precio
                            </h3>
                            <div class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">Precios</span>
                                    <span class="text-sm font-medium text-gray-800" id="preciosValue">5</span>
                                </div>
                                <input type="range" name="precios" min="1" max="5" value="5" class="rating-slider" id="preciosSlider">
                                
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">Cantidad</span>
                                    <span class="text-sm font-medium text-gray-800" id="cantidadValue">5</span>
                                </div>
                                <input type="range" name="cantidad" min="1" max="5" value="5" class="rating-slider" id="cantidadSlider">
                                
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">Valor General</span>
                                    <span class="text-sm font-medium text-gray-800" id="valorValue">5</span>
                                </div>
                                <input type="range" name="valor" min="1" max="5" value="5" class="rating-slider" id="valorSlider">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sección 3: Comentarios Detallados -->
                <div class="form-section" id="section3">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-pink-500 to-rose-600 rounded-xl flex items-center justify-center mr-4">
                            <i class="fas fa-comment-dots text-white text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800">Comentarios Detallados</h2>
                            <p class="text-gray-600">Comparte más detalles sobre tu experiencia</p>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <!-- Comentario principal -->
                        <div>
                            <label for="comment" class="block text-lg font-semibold text-gray-700 mb-3">
                                <i class="fas fa-edit text-green-500 mr-2"></i>Cuéntanos tu experiencia
                            </label>
                            <textarea id="comment" 
                                      name="comment" 
                                      rows="6" 
                                      class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-200 transition-all resize-none" 
                                      placeholder="Describe tu experiencia en detalle. ¿Qué te gustó más? ¿Hay algo que podría mejorar? ¿Recomendarías este local a otros?"
                                      minlength="20"
                                      required></textarea>
                            <p class="text-sm text-gray-500 mt-2">Mínimo 20 caracteres - Sé específico y constructivo</p>
                        </div>

                        <!-- Aspectos destacados -->
                        <div>
                            <label class="block text-lg font-semibold text-gray-700 mb-4">
                                <i class="fas fa-thumbs-up text-blue-500 mr-2"></i>¿Qué destacarías de este local?
                            </label>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                <label class="category-card bg-white rounded-lg p-4 text-center cursor-pointer border-2 border-gray-200 hover:border-blue-300">
                                    <input type="checkbox" name="destacados[]" value="comida_deliciosa" class="hidden">
                                    <i class="fas fa-utensils text-2xl text-orange-500 mb-2"></i>
                                    <p class="text-sm font-medium text-gray-700">Comida Deliciosa</p>
                                </label>
                                <label class="category-card bg-white rounded-lg p-4 text-center cursor-pointer border-2 border-gray-200 hover:border-blue-300">
                                    <input type="checkbox" name="destacados[]" value="servicio_rapido" class="hidden">
                                    <i class="fas fa-clock text-2xl text-green-500 mb-2"></i>
                                    <p class="text-sm font-medium text-gray-700">Servicio Rápido</p>
                                </label>
                                <label class="category-card bg-white rounded-lg p-4 text-center cursor-pointer border-2 border-gray-200 hover:border-blue-300">
                                    <input type="checkbox" name="destacados[]" value="ambiente_agradable" class="hidden">
                                    <i class="fas fa-heart text-2xl text-pink-500 mb-2"></i>
                                    <p class="text-sm font-medium text-gray-700">Ambiente Agradable</p>
                                </label>
                                <label class="category-card bg-white rounded-lg p-4 text-center cursor-pointer border-2 border-gray-200 hover:border-blue-300">
                                    <input type="checkbox" name="destacados[]" value="buenos_precios" class="hidden">
                                    <i class="fas fa-dollar-sign text-2xl text-yellow-500 mb-2"></i>
                                    <p class="text-sm font-medium text-gray-700">Buenos Precios</p>
                                </label>
                                <label class="category-card bg-white rounded-lg p-4 text-center cursor-pointer border-2 border-gray-200 hover:border-blue-300">
                                    <input type="checkbox" name="destacados[]" value="personal_amable" class="hidden">
                                    <i class="fas fa-smile text-2xl text-purple-500 mb-2"></i>
                                    <p class="text-sm font-medium text-gray-700">Personal Amable</p>
                                </label>
                                <label class="category-card bg-white rounded-lg p-4 text-center cursor-pointer border-2 border-gray-200 hover:border-blue-300">
                                    <input type="checkbox" name="destacados[]" value="limpieza" class="hidden">
                                    <i class="fas fa-broom text-2xl text-blue-500 mb-2"></i>
                                    <p class="text-sm font-medium text-gray-700">Muy Limpio</p>
                                </label>
                                <label class="category-card bg-white rounded-lg p-4 text-center cursor-pointer border-2 border-gray-200 hover:border-blue-300">
                                    <input type="checkbox" name="destacados[]" value="ubicacion_conveniente" class="hidden">
                                    <i class="fas fa-map-marker-alt text-2xl text-red-500 mb-2"></i>
                                    <p class="text-sm font-medium text-gray-700">Buena Ubicación</p>
                                </label>
                                <label class="category-card bg-white rounded-lg p-4 text-center cursor-pointer border-2 border-gray-200 hover:border-blue-300">
                                    <input type="checkbox" name="destacados[]" value="variedad_menu" class="hidden">
                                    <i class="fas fa-list text-2xl text-indigo-500 mb-2"></i>
                                    <p class="text-sm font-medium text-gray-700">Variedad en Menú</p>
                                </label>
                            </div>
                        </div>

                        <!-- Fotos -->
                        <div>
                            <label for="review_image" class="block text-lg font-semibold text-gray-700 mb-3">
                                <i class="fas fa-camera text-purple-500 mr-2"></i>Comparte una foto (Opcional)
                            </label>
                            <div class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-green-400 transition-colors bg-white">
                                <input type="file" 
                                       id="review_image" 
                                       name="review_image" 
                                       accept="image/*" 
                                       class="hidden">
                                <label for="review_image" class="cursor-pointer">
                                    <i class="fas fa-cloud-upload-alt text-5xl text-gray-400 mb-4"></i>
                                    <p class="text-gray-600 mb-2 font-medium">Haz clic para subir una foto</p>
                                    <p class="text-sm text-gray-500">JPG, PNG o GIF (máx. 5MB)</p>
                                </label>
                            </div>
                            <div id="imagePreview" class="mt-4 hidden">
                                <img id="previewImg" class="w-48 h-48 object-cover rounded-xl border-2 border-gray-200 shadow-lg">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Botones de Acción -->
                <div class="flex flex-col sm:flex-row gap-4 pt-8">
                    <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-green-500 to-emerald-600 text-white py-4 px-8 rounded-xl font-bold text-lg hover:from-green-600 hover:to-emerald-700 transition-all duration-300 transform hover:scale-105 shadow-xl">
                        <i class="fas fa-paper-plane mr-3"></i>Publicar Evaluación
                    </button>
                    <a href="<?= base_url('resenas') ?>" 
                       class="flex-1 bg-gray-200 text-gray-700 py-4 px-8 rounded-xl font-bold text-lg hover:bg-gray-300 transition-all duration-300 text-center">
                        <i class="fas fa-times mr-3"></i>Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Variables globales
        let currentSection = 1;
        const totalSections = 3;
        let selectedRating = 0;

        // Inicialización
        document.addEventListener('DOMContentLoaded', function() {
            initializeSliders();
            initializeEmojiRating();
            initializeCategoryCards();
            initializeImagePreview();
            updateProgress();
        });

        // Sistema de rating con emojis
        function initializeEmojiRating() {
            const emojis = document.querySelectorAll('.emoji-rating');
            emojis.forEach(emoji => {
                emoji.addEventListener('click', function() {
                    selectedRating = parseInt(this.dataset.rating);
                    document.getElementById('ratingInput').value = selectedRating;
                    
                    emojis.forEach(e => e.classList.remove('selected'));
                    this.classList.add('selected');
                    
                    updateProgress();
                });
            });
        }

        // Inicializar sliders
        function initializeSliders() {
            const sliders = document.querySelectorAll('.rating-slider');
            sliders.forEach(slider => {
                const valueDisplay = document.getElementById(slider.name + 'Value');
                
                slider.addEventListener('input', function() {
                    valueDisplay.textContent = this.value;
                    updateProgress();
                });
            });
        }

        // Inicializar tarjetas de categorías
        function initializeCategoryCards() {
            const cards = document.querySelectorAll('.category-card');
            cards.forEach(card => {
                card.addEventListener('click', function() {
                    const checkbox = this.querySelector('input[type="checkbox"]');
                    checkbox.checked = !checkbox.checked;
                    
                    if (checkbox.checked) {
                        this.classList.add('selected');
                    } else {
                        this.classList.remove('selected');
                    }
                    
                    updateProgress();
                });
            });
        }

        // Preview de imagen
        function initializeImagePreview() {
            document.getElementById('review_image').addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        document.getElementById('previewImg').src = e.target.result;
                        document.getElementById('imagePreview').classList.remove('hidden');
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        // Actualizar progreso
        function updateProgress() {
            let completed = 0;
            const total = 4; // rating + title + comment + al menos un slider

            if (selectedRating > 0) completed++;
            if (document.getElementById('title').value.trim().length > 0) completed++;
            if (document.getElementById('comment').value.trim().length >= 20) completed++;
            
            const sliders = document.querySelectorAll('.rating-slider');
            let slidersChanged = 0;
            sliders.forEach(slider => {
                if (slider.value !== '5') slidersChanged++;
            });
            if (slidersChanged > 0) completed++;

            const progress = (completed / total) * 100;
            document.getElementById('progressBar').style.width = progress + '%';
            document.getElementById('progressText').textContent = Math.round(progress) + '%';
        }

        // Validación del formulario
        document.getElementById('reviewForm').addEventListener('submit', function(e) {
            const rating = document.getElementById('ratingInput').value;
            const title = document.getElementById('title').value.trim();
            const comment = document.getElementById('comment').value.trim();
            
            if (rating === '0') {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Calificación Requerida',
                    text: 'Por favor selecciona una calificación para tu experiencia.',
                    confirmButtonColor: '#10b981'
                });
                return;
            }
            
            if (title.length < 5) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Título Muy Corto',
                    text: 'El título debe tener al menos 5 caracteres.',
                    confirmButtonColor: '#10b981'
                });
                return;
            }
            
            if (comment.length < 20) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Comentario Muy Corto',
                    text: 'El comentario debe tener al menos 20 caracteres para ser más útil.',
                    confirmButtonColor: '#10b981'
                });
                return;
            }

            // Mostrar confirmación
            e.preventDefault();
            Swal.fire({
                title: '¿Publicar tu evaluación?',
                text: 'Tu evaluación ayudará a otros usuarios a conocer este local.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Sí, publicar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });

        // Actualizar progreso en tiempo real
        document.getElementById('title').addEventListener('input', updateProgress);
        document.getElementById('comment').addEventListener('input', updateProgress);
    </script>
</body>
</html>