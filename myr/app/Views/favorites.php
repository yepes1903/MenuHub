<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Favoritos - MenuHub</title>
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
        body { 
            font-family: 'Montserrat', sans-serif; 
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        .content-wrapper {
            flex: 1 0 auto;
        }
        
        .footer {
            flex-shrink: 0;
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
        
        .nav-link:hover::after { width: 100%; }
        
        .product-card { transition: all 0.3s ease; }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1); }
        .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        
        /* Estilos para el menú móvil */
        #mobile-menu {
            transition: all 0.3s ease-in-out;
            max-height: 0;
            overflow: hidden;
            opacity: 0;
        }
        
        #mobile-menu.open {
            max-height: 500px;
            opacity: 1;
        }
        
        /* Asegurar que el contenido no quede oculto detrás del navbar fijo */
        .content-start {
            padding-top: 5rem;
        }
        
        @keyframes fadeOut {
            from { opacity: 1; transform: scale(1); }
            to { opacity: 0; transform: scale(0.8); }
        }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900 flex flex-col min-h-screen">
    <!-- Navbar -->
    <nav class="bg-white dark:bg-gray-800 shadow-md fixed w-full z-50">
        <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="#" class="flex items-center space-x-3">
                        <span class="text-xl font-bold text-primary-800 dark:text-white">
                            <?= esc(session('username')) ?>, tus favoritos en Menu<span class="text-accent-600">Hub</span>
                        </span>
                    </a>
                </div>
                
                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-6 lg:space-x-8">
                    <a href="<?= base_url('quemas') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Inicio</a>
                    <a href="<?= base_url('productos') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Productos</a>
                    <a href="<?= base_url('locales') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Locales</a>
                    <a href="<?= base_url('resenas') ?>" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Reseñas</a>
                    
                    <div class="flex items-center space-x-4">
                        <a href="<?= base_url('productos') ?>" class="px-4 py-2 lg:px-6 lg:py-3 rounded-full bg-accent-600 text-white hover:bg-accent-700 transition-all duration-300 transform hover:scale-105 hover:shadow-xl text-sm lg:text-base">Volver</a>
                        <a href="<?= base_url('profile/edit') ?>" class="px-4 py-2 lg:px-6 lg:py-3 rounded-full border-2 border-accent-600 text-accent-600 hover:bg-accent-50 transition-all duration-300 transform hover:scale-105 hover:shadow-xl relative text-sm lg:text-base">
                            Perfil
                            <span id="profile-notification-badge" class="absolute -top-1 -right-1 bg-blue-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center hidden">0</span>
                        </a>
                    </div>
                </div>
                
                <!-- Cart and Mobile Menu Button -->
                <div class="flex items-center">
                    <a href="<?= base_url('carrito') ?>" class="flex items-center justify-center text-accent-600 hover:text-accent-800 relative mr-4" title="Carrito de compras">
                        <i class="fas fa-shopping-cart text-2xl"></i>
                        <span id="cart-badge" class="absolute -top-2.5 -right-2 bg-blue-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center hidden">0</span>
                    </a>
                    
                    <div class="md:hidden flex items-center">
                        <button id="mobile-menu-button" class="text-primary-600 hover:text-primary-800 focus:outline-none">
                            <i class="fas fa-bars text-2xl"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="md:hidden bg-white dark:bg-gray-800 border-t border-gray-200 shadow-lg">
            <div class="px-4 py-4 space-y-4">
                <a href="<?= base_url('quemas') ?>" class="block py-3 text-primary-600 hover:text-primary-800 dark:text-white border-b border-gray-100">Inicio</a>
                <a href="<?= base_url('productos') ?>" class="block py-3 text-primary-600 hover:text-primary-800 dark:text-white border-b border-gray-100">Productos</a>
                <a href="<?= base_url('locales') ?>" class="block py-3 text-primary-600 hover:text-primary-800 dark:text-white border-b border-gray-100">Locales</a>
                <a href="<?= base_url('resenas') ?>" class="block py-3 text-primary-600 hover:text-primary-800 dark:text-white border-b border-gray-100">Reseñas</a>
                

            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="content-wrapper flex-grow">
        <section class="py-16 bg-white dark:bg-gray-800 content-start">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16">
                <!-- Header de Favoritos -->
                <div class="text-center mb-8">
                    <h1 class="text-4xl font-bold text-primary-800 dark:text-white mb-4">
                        <i class="fas fa-heart text-blue-500 mr-3"></i>Mis Favoritos
                    </h1>
                    <p class="text-gray-600 dark:text-gray-300 text-lg">
                        Productos que has marcado como favoritos
                    </p>
                </div>

                <!-- Contenido de Favoritos -->
                <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-8">
                    <?php if (empty($favorites)): ?>
                        <div class="text-center py-12">
                            <i class="fas fa-heart-broken text-6xl text-gray-400 mb-4"></i>
                            <h3 class="text-2xl font-bold text-gray-600 dark:text-gray-300 mb-4">No tienes favoritos aún</h3>
                            <p class="text-gray-500 dark:text-gray-400 mb-6">
                                Explora nuestros productos y marca como favoritos los que más te gusten
                            </p>
                            <a href="<?= base_url('productos') ?>" 
                               class="inline-flex items-center px-6 py-3 bg-accent-600 text-white rounded-lg hover:bg-accent-700 transition-all duration-300">
                                <i class="fas fa-shopping-bag mr-2"></i>
                                Explorar Productos
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                            <?php foreach ($favorites as $favorite): ?>
                            <div class="bg-white dark:bg-gray-800 rounded-lg overflow-hidden shadow-md relative product-card">
                                <!-- Botón de Remover Favorito -->
                                <button class="absolute top-2 right-2 bg-white dark:bg-gray-700 rounded-full p-2 shadow-md hover:shadow-lg transition-all duration-300 z-10 remove-favorite-btn" 
                                        data-product-id="<?= $favorite['product_id'] ?>"
                                        onclick="removeFromFavorites(<?= $favorite['product_id'] ?>)"
                                        title="Remover de favoritos">
                                    <i class="fas fa-heart text-blue-500"></i>
                                </button>
                                
                                <img src="<?= base_url('uploads/' . esc($favorite['imagen'])) ?>" 
                                    alt="<?= esc($favorite['nombre']) ?>" 
                                    class="w-full h-48 object-cover"
                                    onerror="this.src='https://via.placeholder.com/300x200/3B82F6/FFFFFF?text=<?= urlencode($favorite['nombre']) ?>'">
                                
                                <div class="p-6">
                                    <div class="flex justify-between items-start mb-2">
                                        <h3 class="text-xl font-bold text-gray-800 dark:text-white"><?= esc($favorite['nombre']) ?></h3>
                                        <span class="text-lg font-bold text-accent-600">$<?= number_format($favorite['precio'], 2) ?></span>
                                    </div>
                                    
                                    <p class="text-gray-600 dark:text-gray-300 mb-4 line-clamp-2"><?= esc($favorite['descripcion']) ?></p>
                                    
                                    <?php if (!empty($favorite['tienda_nombre'])): ?>
                                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                                        <i class="fas fa-store mr-1"></i><?= esc($favorite['tienda_nombre']) ?>
                                    </p>
                                    <?php endif; ?>
                                    
                                    <div class="flex gap-2">
                                        <button class="flex-1 bg-accent-600 text-white py-2 px-4 rounded-lg hover:bg-accent-700 transition-colors font-semibold flex items-center justify-center" 
                                                onclick="addToCart(<?= $favorite['product_id'] ?>, '<?= esc($favorite['nombre']) ?>', <?= $favorite['precio'] ?>)">
                                            <i class="fas fa-shopping-cart mr-2"></i>Agregar
                                        </button>
                                        <a href="<?= base_url('productos') ?>" 
                                           class="px-4 py-2 border border-accent-600 text-accent-600 rounded-lg hover:bg-accent-50 transition-colors flex items-center justify-center">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </div>

    <!-- Footer -->
    <footer class="bg-primary-900 text-white pt-12 pb-8 footer">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
                <div class="space-y-4">
                    <div class="flex items-center space-x-3">
                        <span class="text-2xl font-bold">Menu<span class="text-accent-400">Hub</span></span>
                    </div>
                    <p class="text-gray-400 text-sm">
                        Tu plataforma de confianza para ordenar productos de los mejores locales.
                    </p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Información</h4>
                    <ul class="space-y-3">
                        <li><a href="#about" class="text-gray-400 hover:text-accent-400 transition duration-300 text-sm">Sobre Nosotros</a></li>
                        <li>
                            <a href="https://wa.me/573006518829" target="_blank" class="text-gray-400 hover:text-accent-400 transition duration-300 text-sm">
                                Whatsapp
                            </a>
                        </li>
                        <li><a href="<?= base_url('instructivo') ?>" class="text-gray-400 hover:text-accent-400 transition duration-300 text-sm">¿Como pedir?</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Servicios</h4>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-400 hover:text-accent-400 transition duration-300 text-sm">Pedidos Online</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-accent-400 transition duration-300 text-sm">Vista de productos</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-accent-400 transition duration-300 text-sm">Testimonios o reseñas</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Juegos</h4>
                    <ul class="space-y-3">
                        <li><a href="<?= base_url('juegos/1') ?>" class="text-gray-400 hover:text-accent-400 transition duration-300 text-sm">Top 20 Mejores juegos</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-primary-800 pt-6">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <p class="text-gray-400 text-sm text-center md:text-left">
                        &copy; 2025 MenuHub. Todos los derechos reservados.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            
            if (mobileMenuButton && mobileMenu) {
                mobileMenuButton.addEventListener('click', () => {
                    // Remover la clase 'hidden' completamente y usar solo 'open'
                    if (mobileMenu.classList.contains('open')) {
                        mobileMenu.classList.remove('open');
                        // Agregar un pequeño delay antes de ocultar completamente
                        setTimeout(() => {
                            mobileMenu.style.display = 'none';
                        }, 300);
                    } else {
                        mobileMenu.style.display = 'block';
                        // Pequeño delay para permitir que el display:block se aplique antes de la animación
                        setTimeout(() => {
                            mobileMenu.classList.add('open');
                        }, 10);
                    }
                    
                    // Cambiar ícono del botón
                    const icon = mobileMenuButton.querySelector('i');
                    if (mobileMenu.classList.contains('open')) {
                        icon.classList.remove('fa-bars');
                        icon.classList.add('fa-times');
                    } else {
                        icon.classList.remove('fa-times');
                        icon.classList.add('fa-bars');
                    }
                });
                
                // Cerrar menú al hacer clic en un enlace
                const mobileLinks = mobileMenu.querySelectorAll('a');
                mobileLinks.forEach(link => {
                    link.addEventListener('click', () => {
                        mobileMenu.classList.remove('open');
                        setTimeout(() => {
                            mobileMenu.style.display = 'none';
                        }, 300);
                        const icon = mobileMenuButton.querySelector('i');
                        icon.classList.remove('fa-times');
                        icon.classList.add('fa-bars');
                    });
                });
            }
        });

        // Función para remover de favoritos
        function removeFromFavorites(productId) {
            Swal.fire({
                title: '¿Remover de favoritos?',
                text: 'Este producto será removido de tu lista de favoritos',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, remover',
                cancelButtonText: 'Cancelar',
                background: '#FFFFFF',
                color: '#1e3a8a',
                iconColor: '#2563eb',
                confirmButtonColor: '#dc2626',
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
                    fetch('<?= base_url('favorites/remove') ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: `product_id=${productId}`
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Remover el elemento del DOM
                            const productCard = document.querySelector(`[data-product-id="${productId}"]`).closest('.product-card');
                            productCard.style.animation = 'fadeOut 0.3s ease-out';
                            setTimeout(() => {
                                productCard.remove();
                                
                                // Verificar si no quedan favoritos
                                const remainingCards = document.querySelectorAll('.product-card');
                                if (remainingCards.length === 0) {
                                    location.reload(); // Recargar para mostrar mensaje de "no favoritos"
                                }
                            }, 300);
                            
                            Swal.fire({
                                icon: 'success',
                                title: 'Removido',
                                text: 'Producto removido de favoritos',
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
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'No se pudo remover el favorito',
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

        // Función para agregar al carrito
        function addToCart(productId, productName, productPrice) {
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
                body: `producto_id=${productId}&cantidad=1`
            })
            .then(response => response.json())
            .then(data => {
                Swal.close();
                if (data.success) {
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

        // Cargar contador del carrito
        function loadCartCount() {
            fetch('<?= base_url('carrito/count') ?>')
            .then(response => response.json())
            .then(data => {
                const cartBadge = document.getElementById('cart-badge');
                if (cartBadge && data.count > 0) {
                    cartBadge.textContent = data.count > 99 ? '99+' : data.count;
                    cartBadge.classList.remove('hidden');
                } else if (cartBadge) {
                    cartBadge.classList.add('hidden');
                }
            })
            .catch(error => console.error('Error:', error));
        }

        // Inicializar
        document.addEventListener('DOMContentLoaded', function() {
            loadCartCount();
        });
    </script>

    <?php if (session('logged_in')): ?>
    <?= view('partials/notification_badge_script') ?>
    <?php endif; ?>
    
    <!-- Dark Mode Script -->
    <script src="<?= base_url('js/dark-mode-simple.js') ?>"></script>
</body>
</html>