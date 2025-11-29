<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo ?></title>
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
    
    <!-- Dark Mode CSS -->
    <link rel="stylesheet" href="<?= base_url('css/dark-mode.css') ?>">
    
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
            width: 100%;
            height: 2px;
            bottom: -4px;
            left: 0;
            background-color: #2563eb;
            transition: width 0.3s ease;
        }
        .nav-link:hover::after {
            width: 100%;
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .team-member-img {
            transition: all 0.3s ease;
        }
        .team-member:hover .team-member-img {
            transform: scale(1.05);
        }
        .social-icon {
            transition: all 0.3s ease;
        }
        .social-icon:hover {
            transform: translateY(-5px);
            color: #2563eb;
        }
        .music-section {
            background: linear-gradient(135deg, #1e40af, #3b82f6);
            color: white;
            padding: 60px 20px;
            border-radius: 20px;
            margin: 50px auto;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            max-width: 700px;
        }

        .music-content h2 {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .music-content p {
            font-size: 16px;
            margin-bottom: 30px;
        }

        .music-player {
            width: 100%;
            max-width: 500px;
            outline: none;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(255, 255, 255, 0.2);
        }
        .games-section {
            max-width: 800px;
            margin: 80px auto;
            padding: 40px 20px;
            border-radius: 20px;
            background: linear-gradient(135deg, #1e40af, #3b82f6);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .games-section h2 {
            font-size: 26px;
            font-weight: 600;
            color: rgb(255, 255, 255);
            margin-bottom: 30px;
        }

        .games-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
        }

        .game-card {
            display: block;
            padding: 20px;
            background: #fff;
            border-radius: 16px;
            text-decoration: none;
            color: #3b82f6;
            font-weight: bold;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .game-card:hover {
            background: #3b82f6;
            color: #fff;
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.86);
        }
        
        /* Modal de autenticación */
        .auth-modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
        }
        
        .auth-modal-content {
            background-color: white;
            margin: 15% auto;
            padding: 30px;
            border-radius: 20px;
            width: 90%;
            max-width: 500px;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            animation: modalSlideIn 0.3s ease-out;
        }
        
        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .auth-modal-icon {
            font-size: 4rem;
            color: #3b82f6;
            margin-bottom: 20px;
        }
        
        .auth-modal-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 25px;
        }
        
        .auth-modal-button {
            padding: 12px 24px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        
        .auth-modal-button.primary {
            background-color: #3b82f6;
            color: white;
        }
        
        .auth-modal-button.primary:hover {
            background-color: #2563eb;
            transform: translateY(-2px);
        }
        
        .auth-modal-button.secondary {
            background-color: transparent;
            color: #6b7280;
            border: 2px solid #e5e7eb;
        }
        
        .auth-modal-button.secondary:hover {
            background-color: #f9fafb;
            border-color: #d1d5db;
        }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900">
    <!-- Navbar -->
    <nav class="bg-white dark:bg-gray-800 shadow-md fixed w-full z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="#" class="flex items-center space-x-3">
                        <span class="text-2xl font-bold text-primary-800 dark:text-white">Menu<span class="text-accent-600">Hub</span></span>
                    </a>
                </div>
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#" class="nav-link text-primary-600 hover:text-primary-800 dark:text-white">Inicio</a>
                    <a href="<?= base_url('login') ?>" class="px-6 py-3 rounded-full bg-accent-600 text-white hover:bg-accent-700 transition-all duration-300 transform hover:scale-105 hover:shadow-xl">
                        Iniciar Sesión
                    </a>
                    <a href="<?= base_url('registro') ?>" class="px-6 py-3 rounded-full border-2 border-accent-600 text-accent-600 hover:bg-accent-50 transition-all duration-300 transform hover:scale-105 hover:shadow-xl">
                        <i class="fas fa-user mr-2"></i>Registrarse
                    </a>
                    <a href="<?= base_url('registroTienda') ?>" class="px-6 py-3 rounded-full border-2 border-accent-600 text-accent-600 hover:bg-accent-50 transition-all duration-300 transform hover:scale-105 hover:shadow-xl">
                        <i class="fas fa-store mr-2"></i>Registrar Tienda
                    </a>
                </div>
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-button" class="text-primary-600 hover:text-primary-800 focus:outline-none">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>
        <!-- Mobile menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white dark:bg-gray-800 border-t border-gray-200">
            <div class="px-4 py-2 space-y-3">
                <a href="#home" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Inicio</a>
                <a href="#about" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Nosotros</a>
                <a href="#team" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Equipo</a>
                <a href="productos.php" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Productos</a>
                <a href="<?= base_url('resenas') ?>" class="block py-2 text-primary-600 hover:text-primary-800 dark:text-white">Reseñas</a>
                <div class="space-y-2 pt-2">
                    <a href="<?= base_url('login') ?>" class="block w-full text-center px-4 py-2 bg-accent-600 text-white rounded-full hover:bg-accent-700">
                        Iniciar Sesión
                    </a>
                    <a href="<?= base_url('registro') ?>" class="block w-full text-center px-4 py-2 border-2 border-accent-600 text-accent-600 rounded-full hover:bg-accent-50">
                        Registrarse
                    </a>
                    <a href="<?= base_url('registroTienda') ?>" class="block w-full text-center px-4 py-2 border-2 border-accent-500 text-accent-500 rounded-full hover:bg-accent-50">
                        <i class="fas fa-store mr-2"></i>Registrar Tienda
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-gradient pt-32 pb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center justify-between">
                <div class="md:w-1/2 text-white" data-aos="fade-right">
                    <h1 class="text-4xl md:text-5xl font-bold leading-tight mb-6">
                        La mejor forma de ordenar productos locales aca en Medallo
                    </h1>
                    <p class="text-lg mb-8 opacity-90">
                        Conectamos los mejores locales contigo. Ordena fácilmente y disfruta de la mejor calidad.
                    </p>
                    <div class="flex space-x-4">
                        <a href="<?= base_url('login') ?>" class="px-8 py-4 rounded-full bg-white text-accent-600 hover:bg-gray-100 transition duration-300 transform hover:scale-105 shadow-lg">
                            Explorar Restaurantes y locales
                        </a>
                    </div>
                </div>
                <div class="md:w-1/2 mt-12 md:mt-0" data-aos="fade-left">
                    <img src="https://dynamic-media-cdn.tripadvisor.com/media/photo-o/24/cb/c6/c7/caption.jpg?w=500&h=500&s=1" alt="Hero Image" class="rounded-2xl shadow-2xl transform hover:scale-105 transition duration-500">
                </div>
            </div>
        </div>
    </section>

    
    <section id="about" class="py-20 bg-white dark:bg-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-primary-800 mb-4" data-aos="fade-up">¿Por que Menuhub?</h2>
                <p class="text-lg text-primary-600 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                    No quieres esperar horas para que te llegue tu comida? Menuhub es la solución directa para ti, ademas ayudas a las tiendas locales a tener mas clientes por medio de la automatizacion y la tecnologia.
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="bg-accent-100 rounded-full p-6 w-20 h-20 mx-auto mb-6 flex items-center justify-center">
                        <i class="fas fa-rocket text-3xl text-accent-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-primary-800 mb-4">Nuestra Misión</h3>
                    <p class="text-primary-600">
                        Facilitar el acceso a la compra local, conectando personas con sus restaurantes y locales favoritos de manera eficiente.
                    </p>
                </div>
                <div class="text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="bg-accent-100 rounded-full p-6 w-20 h-20 mx-auto mb-6 flex items-center justify-center">
                        <i class="fas fa-eye text-3xl text-accent-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-primary-800 mb-4">Nuestra Visión</h3>
                    <p class="text-primary-600">
                        Ser la plataforma líder en pedidos locales, reconocida por nuestra calidad, creatividad y servicio excepcional.
                    </p>
                </div>
                <div class="text-center" data-aos="fade-up" data-aos-delay="400">
                    <div class="bg-accent-100 rounded-full p-6 w-20 h-20 mx-auto mb-6 flex items-center justify-center">
                        <i class="fas fa-tools text-3xl text-accent-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-primary-800 mb-4">Funciones</h3>
                    <p class="text-primary-600">
                        Con funciones basicas como registro, gestion de pedidos, carro de compras y pago en tienda.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="music-section" id="musica">
        <div class="music-content" data-aos="fade-up" data-aos-delay="100" >
            <h2 data-aos="fade-up" data-aos-delay="100">¿Que podras hacer que sea diferente a las demas apps?</h2>
            <p data-aos="fade-up" data-aos-delay="100" >En esta belleza de aplicativo puedes jugar mientras decides que pedir, esto es lo que nos diferencia de los demas</p>
            </a>
        </div>
    </section>

<section id="locations" class="py-20 bg-gray-50 dark:bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-primary-800 dark:text-white mb-4" data-aos="fade-up">Locales que confían en MenuHub</h2>
            <p class="text-lg text-primary-600 dark:text-gray-300 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                Descubre los establecimientos que ya están transformando su experiencia tecnologica
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Local 1 -->
            <div class="location-card bg-white dark:bg-gray-700 rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition-shadow" data-aos="fade-up" data-aos-delay="200">
                <div class="relative h-48 overflow-hidden">
                    <img src="<?= base_url('images/granero.png') ?>" 
                         alt="Restaurante La Parrilla" 
                         class="w-full h-full object-cover">
                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-4">
                        <h3 class="text-xl font-bold text-white">Granero Gulash</h3>
                        <p class="text-gray-200 text-sm">Granero - Minimercado</p>
                    </div>
                </div>
                <div class="p-6">
                    <p class="text-primary-600 dark:text-gray-300 mb-4">
                        "MenuHub nos permitió reducir un 30% el tiempo de servicio y aumentar las ventas de nuestros platos estrella."
                    </p>
                    <div class="flex items-center text-sm text-gray-500 dark:text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        3086 Cl 44
                    </div>
                </div>
            </div>
            
            <!-- Local 2 -->
            <div class="location-card bg-white dark:bg-gray-700 rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition-shadow" data-aos="fade-up" data-aos-delay="300">
                <div class="relative h-48 overflow-hidden">
                    <img src="<?= base_url('images/pollo.png') ?>" 
                         alt="Café Aromas" 
                         class="w-full h-full object-cover">
                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-4">
                        <h3 class="text-xl font-bold text-white">Brosty combo</h3>
                        <p class="text-gray-200 text-sm">Venta de combos de pollo</p>
                    </div>
                </div>
                <div class="p-6">
                    <p class="text-primary-600 dark:text-gray-300 mb-4">
                        "Nuestros clientes aman poder ver fotos de nuestros productos antes de ordenar. ¡Las ventas de postres aumentaron un 40%!"
                    </p>
                    <div class="flex items-center text-sm text-gray-500 dark:text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        41103 Cra. 30
                    </div>
                </div>
            </div>
            
            <!-- Local 3 -->
            <div class="location-card bg-white dark:bg-gray-700 rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition-shadow" data-aos="fade-up" data-aos-delay="400">
                <div class="relative h-48 overflow-hidden">
                    <img src="<?= base_url('images/lupita.png') ?>" 
                         alt="Pizzería Napoli" 
                         class="w-full h-full object-cover">
                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-4">
                        <h3 class="text-xl font-bold text-white">Helados Lupita</h3>
                        <p class="text-gray-200 text-sm">Helados y todo lo referente</p>
                    </div>
                </div>
                <div class="p-6">
                    <p class="text-primary-600 dark:text-gray-300 mb-4">
                        "Actualizar nuestros menús estacionales ahora toma minutos en lugar de horas. ¡Y los errores desaparecieron!"
                    </p>
                    <div class="flex items-center text-sm text-gray-500 dark:text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Obra 2000, Cl. 58 #62-22, Playa Rica, Bello, Antioquia
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</section>
    <section class="games-section" id="juegos" data-aos="fade-up" data-aos-delay="100" >
        <h2 data-aos="fade-up" data-aos-delay="100" >¿Te gustan los juegos? ¡Aquí tienes mas de 19!</h2>
        <div class="games-grid" data-aos="fade-up" data-aos-delay="100" >
        <a data-aos="fade-up" data-aos-delay="100" href="<?= base_url('juegos/1') ?>" class="w-[200px] mx-auto text-center px-8 py-4 rounded-full border-2 border-white text-white text-xl hover:bg-white hover:text-accent-600 transition duration-300 transform hover:scale-105">
    Ir a jugar
        </a>


        </div>
    </section>

    <!-- Customer Journey Section -->
<section id="process" class="py-20 bg-white dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-primary-800 dark:text-white mb-4" data-aos="fade-up">Experiencia Perfecta de Principio a Fin</h2>
            <p class="text-lg text-primary-600 dark:text-gray-300 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                Así funciona MenuHub para tus clientes y para tu negocio
            </p>
        </div>

        <!-- Process Steps -->
        <div class="space-y-16">
            <!-- Step 1 -->
            <div class="md:flex items-center gap-12" data-aos="fade-up">
                <div class="md:w-1/2 mb-8 md:mb-0">
                    <div class="bg-accent-100 dark:bg-gray-800 p-4 rounded-lg inline-block mb-4">
                        <span class="text-accent-600 dark:text-accent-400 font-bold text-xl">1</span>
                    </div>
                    <h3 class="text-2xl font-bold text-primary-800 dark:text-white mb-4">Menú Digital Atractivo</h3>
                    <p class="text-primary-600 dark:text-gray-300 mb-4">
                        Tus clientes exploran tus productos con fotos de alta calidad, descripciones detalladas y precios actualizados en tiempo real.
                    </p>
                    <ul class="space-y-2 text-primary-600 dark:text-gray-300">
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-accent-600 dark:text-accent-400 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Organizado por categorías</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-accent-600 dark:text-accent-400 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>+3 tiendas disponibles</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-accent-600 dark:text-accent-400 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Obten retroalimentacion de tus productos</span>
                        </li>
                    </ul>
                </div>
                
            </div>

            <!-- Step 2 -->
            <div class="md:flex items-center gap-12 flex-row-reverse" data-aos="fade-up">
                <div class="md:w-1/2 mb-8 md:mb-0">
                    <div class="bg-accent-100 dark:bg-gray-800 p-4 rounded-lg inline-block mb-4">
                        <span class="text-accent-600 dark:text-accent-400 font-bold text-xl">2</span>
                    </div>
                    <h3 class="text-2xl font-bold text-primary-800 dark:text-white mb-4">Pedido Fácil y Rápido</h3>
                    <p class="text-primary-600 dark:text-gray-300 mb-4">
                        Los clientes realizan sus pedidos directamente desde su dispositivo, con opciones para la entrega del producto
                    </p>
                    <ul class="space-y-2 text-primary-600 dark:text-gray-300">
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-accent-600 dark:text-accent-400 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Notas especiales del cliente</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-accent-600 dark:text-accent-400 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Agrupación por cliente o pedido</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-accent-600 dark:text-accent-400 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Integración con métodos de pago para compras anticipadas</span>
                        </li>
                    </ul>
                </div>
                
            </div>

            <!-- Step 3 -->
            <div class="md:flex items-center gap-12" data-aos="fade-up">
                <div class="md:w-1/2 mb-8 md:mb-0">
                    <div class="bg-accent-100 dark:bg-gray-800 p-4 rounded-lg inline-block mb-4">
                        <span class="text-accent-600 dark:text-accent-400 font-bold text-xl">3</span>
                    </div>
                    <h3 class="text-2xl font-bold text-primary-800 dark:text-white mb-4">Pago y Retroalimentacion</h3>
                    <p class="text-primary-600 dark:text-gray-300 mb-4">
                        Experiencia de cierre perfecta con opciones de pago integradas, obtencion en tienda y recolección de feedback. 
                    </p>
                    <ul class="space-y-2 text-primary-600 dark:text-gray-300">
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-accent-600 dark:text-accent-400 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Visualización clara en panel de local</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-accent-600 dark:text-accent-400 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Notificaciones cuando los productos esten listos para ser recogidos</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-accent-600 dark:text-accent-400 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Atencion rapida</span>
                        </li>
                    </ul>
                </div>
                
            </div>

        </div>
    </div>
</section>

    <!-- Productos Destacados -->
    <section class="py-20 bg-gray-50 dark:bg-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-primary-800 dark:text-white mb-4" data-aos="fade-up">Algunos de los productos</h2>
                <p class="text-lg text-primary-600 dark:text-gray-300 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                    Descubre algunos de nuestros productos más populares
                </p>
            </div>
            
            <?php if (!empty($products)): ?>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php foreach ($products as $index => $product): ?>
                <div class="bg-white dark:bg-gray-700 rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition-shadow" data-aos="fade-up" data-aos-delay="<?= ($index + 1) * 100 ?>">
                    <div class="relative h-48 overflow-hidden">
                        <?php if (!empty($product['imagen'])): ?>
                            <img src="<?= base_url('uploads/' . $product['imagen']) ?>" 
                                 alt="<?= esc($product['nombre']) ?>" 
                                 class="w-full h-full object-cover">
                        <?php else: ?>
                            <div class="w-full h-full bg-gradient-to-br from-accent-100 to-accent-200 flex items-center justify-center">
                                <i class="fas fa-image text-4xl text-accent-600"></i>
                            </div>
                        <?php endif; ?>
                        <div class="absolute top-4 right-4">
                            <span class="bg-accent-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                                $<?= number_format($product['precio'], 0, ',', '.') ?>
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-primary-800 dark:text-white mb-2"><?= esc($product['nombre']) ?></h3>
                        <p class="text-primary-600 dark:text-gray-300 mb-4"><?= esc($product['descripcion']) ?></p>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500 dark:text-gray-400">
                                <i class="fas fa-tag mr-1"></i><?= esc($product['categoria']) ?>
                            </span>
                            <a href="<?= base_url('productos') ?>" class="px-4 py-2 bg-accent-600 text-white rounded-lg hover:bg-accent-700 transition duration-300 transform hover:scale-105">
                                <i class="fas fa-shopping-cart mr-1"></i>Ver más
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="text-center py-12">
                <div class="bg-white dark:bg-gray-700 rounded-xl p-8 shadow-lg">
                    <i class="fas fa-box-open text-6xl text-gray-400 mb-4"></i>
                    <h3 class="text-xl font-semibold text-primary-800 dark:text-white mb-2">Próximamente</h3>
                    <p class="text-primary-600 dark:text-gray-300 mb-6">
                        Estamos preparando los mejores productos para ti. ¡Muy pronto podrás ver nuestro catálogo completo!
                    </p>
                    <a href="<?= base_url('productos') ?>" class="px-6 py-3 bg-accent-600 text-white rounded-lg hover:bg-accent-700 transition duration-300 transform hover:scale-105">
                        <i class="fas fa-eye mr-2"></i>Explorar Productos
                    </a>
                </div>
            </div>
            <?php endif; ?>
            
            <div class="text-center mt-12">
                <a href="<?= base_url('productos') ?>" class="px-8 py-4 rounded-full bg-accent-600 text-white hover:bg-accent-700 transition duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                    <i class="fas fa-shopping-bag mr-2"></i>Ver Todos los Productos
                </a>
            </div>
        </div>
    </section>

    <!-- Enhanced Footer -->
    <footer class="bg-primary-900 text-white pt-20 pb-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
                <div class="space-y-6">
                    <div class="flex items-center space-x-3">
                        <span class="text-2xl font-bold">Menu<span class="text-accent-400">Hub</span></span>
                    </div>
                    <p class="text-gray-400">
                        Tu plataforma de confianza para ordenar comida de los mejores locales.
                    </p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-6">Informacion</h4>
                    <ul class="space-y-4">
                        <li><a href="#about" class="text-gray-400 hover:text-accent-400 transition duration-300">Sobre Nosotros</a></li>
                        <li>
                        <a href="https://wa.me/573006518829" target="_blank" class="text-gray-400 hover:text-accent-400 transition duration-300">
                                Whatsapp
                                </a>
                                </li>

                        <li><a href="<?= base_url('instructivo') ?>" class="text-gray-400 hover:text-accent-400 transition duration-300">¿Como pedir?</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-6">Servicios</h4>
                    <ul class="space-y-4">
                        <li><a href="#" class="text-gray-400 hover:text-accent-400 transition duration-300">Pedidos Online</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-accent-400 transition duration-300">Vista de productos</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-accent-400 transition duration-300">Testimonios o reseñas</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-6">Juegos</h4>
                    <ul class="space-y-4">
                 <li><a href="<?= base_url('juegos/1') ?>" class="text-gray-400 hover:text-accent-400 transition duration-300">Top 20 <br> Mejores juegos</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-primary-800 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <p class="text-gray-400 text-sm">
                        &copy; 2025 MenuHub. Todos los derechos reservados.
                    </p>
                </div>
            </div>
        </div>
    </footer>


    <!-- Modal de Autenticación -->
    <div id="authModal" class="auth-modal">
        <div class="auth-modal-content">
            <div class="auth-modal-icon">
                <i class="fas fa-lock"></i>
            </div>
            <h2 style="color: #1f2937; margin-bottom: 15px; font-size: 1.5rem; font-weight: 600;">
                Acceso Requerido
            </h2>
            <p style="color: #6b7280; margin-bottom: 25px; line-height: 1.6;">
                Para acceder a esta funcionalidad necesitas iniciar sesión o crear una cuenta.
            </p>
            <div class="auth-modal-buttons">
                <a href="<?= base_url('login') ?>" class="auth-modal-button primary">
                    <i class="fas fa-sign-in-alt" style="margin-right: 8px;"></i>
                    Iniciar Sesión
                </a>
                <a href="<?= base_url('registro') ?>" class="auth-modal-button secondary">
                    <i class="fas fa-user-plus" style="margin-right: 8px;"></i>
                    Crear Cuenta
                </a>
            </div>
            <button onclick="closeAuthModal()" style="position: absolute; top: 15px; right: 20px; background: none; border: none; font-size: 1.5rem; color: #9ca3af; cursor: pointer; padding: 5px;">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>

    <script>
        // Initialize AOS
        AOS.init({
            duration: 1000,
            once: true
        });

        // Funciones para el modal de autenticación
        function showAuthModal() {
            document.getElementById('authModal').style.display = 'block';
            document.body.style.overflow = 'hidden'; // Prevenir scroll del body
        }

        function closeAuthModal() {
            document.getElementById('authModal').style.display = 'none';
            document.body.style.overflow = 'auto'; // Restaurar scroll del body
        }

        // Cerrar modal al hacer click fuera de él
        window.onclick = function(event) {
            const modal = document.getElementById('authModal');
            if (event.target === modal) {
                closeAuthModal();
            }
        }

        // Interceptar clicks en enlaces protegidos
        document.addEventListener('DOMContentLoaded', function() {
            // Lista de enlaces que requieren autenticación
            const protectedLinks = [
                '<?= base_url("player") ?>',
                '<?= base_url("productos") ?>',
                '<?= base_url("resenas") ?>',
                '<?= base_url("juegos/1") ?>',
                '<?= base_url("instructivo") ?>',
                'productos.php',
                
            ];

            // Interceptar todos los enlaces
            document.querySelectorAll('a').forEach(function(link) {
                const href = link.getAttribute('href');
                
                // Verificar si el enlace está en la lista de protegidos
                if (href && protectedLinks.some(protectedLink => href.includes(protectedLink))) {
                    link.addEventListener('click', function(e) {
                        e.preventDefault(); // Prevenir la navegación
                        showAuthModal(); // Mostrar modal de autenticación
                    });
                }
            });

            // Interceptar enlaces específicos en la sección Hero
            const heroLinks = document.querySelectorAll('section#home a[href*="login"]');
            heroLinks.forEach(function(link) {
                if (link.textContent.includes('Explorar') || link.textContent.includes('Conoce más')) {
                    link.addEventListener('click', function(e) {
                        e.preventDefault();
                        showAuthModal();
                    });
                }
            });
        });

        // Mobile menu toggle
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Back to top button
        const backToTopButton = document.getElementById('back-to-top');

        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                backToTopButton.classList.remove('hidden');
            } else {
                backToTopButton.classList.add('hidden');
            }
        });

        backToTopButton.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Smooth scroll for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                    // Close mobile menu if open
                    mobileMenu.classList.add('hidden');
                }
            });
        });

        // Form submission handling with animation
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                const button = form.querySelector('button[type="submit"]');
                const originalText = button.innerHTML;
                button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Enviando...';
                
                // Simulate form submission
                setTimeout(() => {
                    button.innerHTML = '<i class="fas fa-check"></i> ¡Enviado!';
                    form.reset();
                    setTimeout(() => {
                        button.innerHTML = originalText;
                    }, 2000);
                }, 1500);
            });
        });
    </script>
    
    <!-- Dark Mode Script -->
    <script src="<?= base_url('js/dark-mode-simple.js') ?>"></script>
</body>
</html>
