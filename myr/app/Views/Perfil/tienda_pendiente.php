<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cuenta Pendiente de Aprobación - MenuHub</title>
    <link rel="icon" type="image/png" href="<?= base_url('images/Menu.png') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
        }

        .hero-gradient {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
        }

        .pulse-animation {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .floating-animation {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
    </style>
</head>

<body class="bg-gray-50 min-h-screen">
    <!-- Background Animation -->
    <div class="hero-gradient fixed inset-0 z-0"></div>
    
    <!-- Main Content -->
    <div class="relative z-10 flex items-center justify-center min-h-screen p-4">
        <div class="max-w-2xl w-full">
            <!-- Success Message -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="mb-8 p-6 bg-green-100 border border-green-400 text-green-700 rounded-xl text-center">
                    <i class="fas fa-check-circle text-2xl mb-2"></i>
                    <p class="text-lg font-semibold"><?= esc(session()->getFlashdata('success')) ?></p>
                </div>
            <?php endif; ?>

            <!-- Main Card -->
            <div class="bg-white rounded-2xl shadow-2xl p-8 md:p-12 text-center">
                <!-- Icon -->
                <div class="mb-8">
                    <div class="inline-flex items-center justify-center w-24 h-24 bg-yellow-100 rounded-full floating-animation">
                        <i class="fas fa-clock text-4xl text-yellow-600"></i>
                    </div>
                </div>

                <!-- Title -->
                <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                    Cuenta Pendiente de Aprobación
                </h1>

                <!-- Subtitle -->
                <p class="text-lg text-gray-600 mb-8">
                    Tu tienda ha sido registrada exitosamente y está siendo revisada por nuestro equipo de administradores.
                </p>

                <!-- Status Card -->
                <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6 mb-8">
                    <div class="flex items-center justify-center mb-4">
                        <i class="fas fa-exclamation-triangle text-2xl text-yellow-600 mr-3"></i>
                        <h3 class="text-xl font-semibold text-yellow-800">Estado: Pendiente</h3>
                    </div>
                    <p class="text-yellow-700">
                        Nuestro equipo revisará tu información y te notificaremos por correo electrónico una vez que tu cuenta sea aprobada.
                    </p>
                </div>

                <!-- What happens next -->
                <div class="text-left mb-8">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4 text-center">¿Qué sucede ahora?</h3>
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                <span class="text-blue-600 font-semibold">1</span>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-800">Revisión de Información</h4>
                                <p class="text-gray-600 text-sm">Nuestros administradores revisan los datos de tu tienda para verificar su autenticidad.</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                <span class="text-blue-600 font-semibold">2</span>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-800">Verificación de Datos</h4>
                                <p class="text-gray-600 text-sm">Se verifica que la información proporcionada sea correcta y completa.</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                <span class="text-blue-600 font-semibold">3</span>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-800">Aprobación</h4>
                                <p class="text-gray-600 text-sm">Una vez aprobada, podrás acceder a tu panel de tienda y comenzar a gestionar tu negocio.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Timeline -->
                <div class="bg-gray-50 rounded-xl p-6 mb-8">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Tiempo de Procesamiento</h3>
                    <div class="flex items-center justify-center">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-blue-600 mb-2">24-48 horas</div>
                            <p class="text-gray-600">Tiempo promedio de aprobación</p>
                        </div>
                    </div>
                </div>


                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="<?= base_url('login') ?>" 
                       class="inline-flex items-center px-6 py-3 bg-accent-600 text-white rounded-lg hover:bg-accent-700 transition font-semibold">
                        <i class="fas fa-sign-in-alt mr-2"></i>
                        Intentar Iniciar Sesión
                    </a>
                    <a href="<?= base_url('quemas') ?>" 
                       class="inline-flex items-center px-6 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition font-semibold">
                        <i class="fas fa-home mr-2"></i>
                        Volver al Inicio
                    </a>
                </div>

                <!-- Footer Note -->
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <p class="text-sm text-gray-500">
                        <i class="fas fa-info-circle mr-1"></i>
                        Recibirás acceso a tu panel de control una vez que tu tienda sea aprobada.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Background Particles -->
    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none">
        <div class="absolute top-1/4 left-1/4 w-2 h-2 bg-white rounded-full opacity-20 pulse-animation"></div>
        <div class="absolute top-3/4 left-1/3 w-1 h-1 bg-white rounded-full opacity-30 pulse-animation" style="animation-delay: 1s;"></div>
        <div class="absolute top-1/2 right-1/4 w-3 h-3 bg-white rounded-full opacity-10 pulse-animation" style="animation-delay: 2s;"></div>
        <div class="absolute bottom-1/4 right-1/3 w-1 h-1 bg-white rounded-full opacity-25 pulse-animation" style="animation-delay: 0.5s;"></div>
    </div>
</body>
</html>
