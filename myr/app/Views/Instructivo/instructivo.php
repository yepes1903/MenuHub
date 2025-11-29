<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>¿Cómo Comprar en MenuHub? - Instructivo</title>
    <link rel="icon" type="image/png" href="<?= base_url('images/Menu.png') ?>">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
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
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
        }
        .hero-gradient {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
        }
        .step-card {
            transition: all 0.3s ease;
        }
        .step-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .step-number {
            background: linear-gradient(135deg, #2563eb, #3b82f6);
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
            margin: 0 auto 20px;
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.3);
        }
        .feature-icon {
            background: linear-gradient(135deg, #dbeafe, #bfdbfe);
            color: #2563eb;
            width: 80px;
            height: 80px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin: 0 auto 20px;
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.2);
        }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900">
    <!-- Navbar -->
    <nav class="bg-white dark:bg-gray-800 shadow-md fixed w-full z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="<?= base_url() ?>" class="flex items-center space-x-3">
                        <span class="text-2xl font-bold text-primary-800 dark:text-white">Menu<span class="text-accent-600">Hub</span></span>
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="<?= base_url('quemas') ?>" class="px-6 py-3 rounded-full bg-accent-600 text-white hover:bg-accent-700 transition-all duration-300 transform hover:scale-105 hover:shadow-xl">
                        <i class="fas fa-home mr-2"></i>Volver al Inicio
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-gradient pt-32 pb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center text-white" data-aos="fade-up">
                <h1 class="text-4xl md:text-5xl font-bold leading-tight mb-6">
                    ¿Cómo Comprar en MenuHub?
                </h1>
                <p class="text-xl mb-8 opacity-90 max-w-3xl mx-auto">
                    Aprende a realizar tus pedidos de manera fácil y rápida en nuestra plataforma. 
                    Sigue estos simples pasos y disfruta de la mejor experiencia de compra.
                </p>
                <div class="flex justify-center">
                    <div class="bg-white/20 backdrop-blur-sm rounded-full px-6 py-3">
                        <i class="fas fa-shopping-cart text-2xl mr-3"></i>
                        <span class="text-lg font-semibold">Guía Completa de Compra</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pasos de Compra -->
    <section class="py-20 bg-white dark:bg-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-primary-800 dark:text-white mb-4" data-aos="fade-up">
                    Pasos para Realizar tu Pedido
                </h2>
                <p class="text-lg text-primary-600 dark:text-gray-300 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                    Sigue estos pasos y en pocos minutos tendrás tu pedido listo
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Paso 1 -->
                <div class="step-card bg-white dark:bg-gray-700 rounded-xl p-8 shadow-lg" data-aos="fade-up" data-aos-delay="200">
                    <div class="step-number">1</div>
                    <h3 class="text-xl font-bold text-primary-800 dark:text-white mb-4 text-center">Regístrate o Inicia Sesión</h3>
                    <p class="text-primary-600 dark:text-gray-300 text-center mb-6">
                        Crea tu cuenta gratuita o inicia sesión si ya tienes una cuenta en MenuHub.
                    </p>
                    <div class="text-center">
                        <i class="fas fa-user-plus text-4xl text-accent-600"></i>
                    </div>
                </div>

                <!-- Paso 2 -->
                <div class="step-card bg-white dark:bg-gray-700 rounded-xl p-8 shadow-lg" data-aos="fade-up" data-aos-delay="300">
                    <div class="step-number">2</div>
                    <h3 class="text-xl font-bold text-primary-800 dark:text-white mb-4 text-center">Explora Nuestros Productos</h3>
                    <p class="text-primary-600 dark:text-gray-300 text-center mb-6">
                        Navega por nuestras categorías y descubre los mejores productos de nuestros locales asociados.
                    </p>
                    <div class="text-center">
                        <i class="fas fa-search text-4xl text-accent-600"></i>
                    </div>
                </div>

                <!-- Paso 3 -->
                <div class="step-card bg-white dark:bg-gray-700 rounded-xl p-8 shadow-lg" data-aos="fade-up" data-aos-delay="400">
                    <div class="step-number">3</div>
                    <h3 class="text-xl font-bold text-primary-800 dark:text-white mb-4 text-center">Agrega al Carrito</h3>
                    <p class="text-primary-600 dark:text-gray-300 text-center mb-6">
                        Selecciona los productos que desees y agrégalos a tu carrito de compras.
                    </p>
                    <div class="text-center">
                        <i class="fas fa-cart-plus text-4xl text-accent-600"></i>
                    </div>
                </div>

                <!-- Paso 4 -->
                <div class="step-card bg-white dark:bg-gray-700 rounded-xl p-8 shadow-lg" data-aos="fade-up" data-aos-delay="500">
                    <div class="step-number">4</div>
                    <h3 class="text-xl font-bold text-primary-800 dark:text-white mb-4 text-center">Revisa tu Pedido</h3>
                    <p class="text-primary-600 dark:text-gray-300 text-center mb-6">
                        Verifica los productos, cantidades y precios antes de proceder al pago.
                    </p>
                    <div class="text-center">
                        <i class="fas fa-list-check text-4xl text-accent-600"></i>
                    </div>
                </div>

                <!-- Paso 5 -->
                <div class="step-card bg-white dark:bg-gray-700 rounded-xl p-8 shadow-lg" data-aos="fade-up" data-aos-delay="600">
                    <div class="step-number">5</div>
                    <h3 class="text-xl font-bold text-primary-800 dark:text-white mb-4 text-center">Selecciona Método de Pago</h3>
                    <p class="text-primary-600 dark:text-gray-300 text-center mb-6">
                        Elige el metodo de pago por tarjeta de credito o debito.
                    </p>
                    <div class="text-center">
                        <i class="fas fa-credit-card text-4xl text-accent-600"></i>
                    </div>
                </div>

                <!-- Paso 6 -->
                <div class="step-card bg-white dark:bg-gray-700 rounded-xl p-8 shadow-lg" data-aos="fade-up" data-aos-delay="700">
                    <div class="step-number">6</div>
                    <h3 class="text-xl font-bold text-primary-800 dark:text-white mb-4 text-center">Confirma tu Pedido</h3>
                    <p class="text-primary-600 dark:text-gray-300 text-center mb-6">
                        Revisa todos los detalles y confirma tu pedido. Recibirás una notificación de confirmación.
                    </p>
                    <div class="text-center">
                        <i class="fas fa-check-circle text-4xl text-accent-600"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Características Especiales -->
    <section class="py-20 bg-gray-50 dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-primary-800 dark:text-white mb-4" data-aos="fade-up">
                    ¿Qué hace especial a MenuHub?
                </h2>
                <p class="text-lg text-primary-600 dark:text-gray-300 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                    Descubre las características únicas que nos diferencian de otras plataformas
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Música -->
                <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-primary-800 dark:text-white mb-4">Proyecto hecho por estudiantes</h3>
                    <p class="text-primary-600 dark:text-gray-300">
                        Este proyecto fue hecho por estudiantes del SENA como proyecto de fin de ciclo.
                    </p>
                </div>

                <!-- Juegos -->
                <div class="text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-icon">
                        <i class="fas fa-gamepad"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-primary-800 dark:text-white mb-4">Juegos Entretenidos</h3>
                    <p class="text-primary-600 dark:text-gray-300">
                        Diviértete con nuestros juegos mientras esperas o decides tu pedido. ¡Entretenimiento garantizado!
                    </p>
                </div>

                <!-- Locales Locales -->
                <div class="text-center" data-aos="fade-up" data-aos-delay="400">
                    <div class="feature-icon">
                        <i class="fas fa-store"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-primary-800 dark:text-white mb-4">Apoyo a Locales</h3>
                    <p class="text-primary-600 dark:text-gray-300">
                        Conectamos con los mejores locales de Medellín, apoyando el comercio local y la economía regional.
                    </p>
                </div>

                <!-- Fácil y Rápido -->
                <div class="text-center" data-aos="fade-up" data-aos-delay="500">
                    <div class="feature-icon">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-primary-800 dark:text-white mb-4">Proceso Rápido</h3>
                    <p class="text-primary-600 dark:text-gray-300">
                        Proceso de compra simple y rápido. En pocos minutos tendrás tu pedido listo para recoger.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Información de Contacto -->
    <section class="py-20 bg-white dark:bg-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-primary-800 dark:text-white mb-4" data-aos="fade-up">
                    ¿Necesitas Ayuda?
                </h2>
                <p class="text-lg text-primary-600 dark:text-gray-300 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                    Nuestro equipo está aquí para ayudarte con cualquier duda o problema
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="bg-accent-100 dark:bg-gray-700 rounded-full p-6 w-20 h-20 mx-auto mb-6 flex items-center justify-center">
                        <i class="fas fa-phone text-3xl text-accent-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-primary-800 dark:text-white mb-4">Teléfono</h3>
                    <p class="text-primary-600 dark:text-gray-300">+57 3006518829</p>
                </div>

                <div class="text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="bg-accent-100 dark:bg-gray-700 rounded-full p-6 w-20 h-20 mx-auto mb-6 flex items-center justify-center">
                        <i class="fab fa-whatsapp text-3xl text-accent-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-primary-800 dark:text-white mb-4">WhatsApp</h3>
                    <p class="text-primary-600 dark:text-gray-300">Chatea con nosotros</p>
                </div>

                <div class="text-center" data-aos="fade-up" data-aos-delay="400">
                    <div class="bg-accent-100 dark:bg-gray-700 rounded-full p-6 w-20 h-20 mx-auto mb-6 flex items-center justify-center">
                        <i class="fas fa-envelope text-3xl text-accent-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-primary-800 dark:text-white mb-4">Email</h3>
                    <p class="text-primary-600 dark:text-gray-300">sebasgf@gmail.com</p>
                </div>
            </div>
        </div>
    </section>



    <!-- Footer -->
    <footer class="bg-primary-900 text-white pt-20 pb-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <div class="flex items-center justify-center space-x-3 mb-6">
                    <span class="text-2xl font-bold">Menu<span class="text-accent-400">Hub</span></span>
                </div>
                <p class="text-gray-400 mb-8">
                    Tu plataforma de confianza para ordenar comida de los mejores restaurantes locales.
                </p>
                <div class="border-t border-primary-800 pt-8">
                    <p class="text-gray-400 text-sm">
                        &copy; 2025 MenuHub. Todos los derechos reservados.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Initialize AOS
        AOS.init({
            duration: 1000,
            once: true
        });
    </script>
</body>
</html>