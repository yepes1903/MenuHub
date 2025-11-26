<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MenuHub</title>
    <link rel="icon" type="image/png" href="<?= base_url('images/Menu.png') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">
    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --primary-color: #1e40af;
            --accent-color: #3b82f6;
            --text-color: #1e293b;
            --light-text: #64748b;
            --white: #ffffff;
            --gray-50: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-400: #94a3b8;
            --gray-800: #1e293b;
            --gray-900: #0f172a;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Montserrat', sans-serif;
        }

        .background-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--accent-color) 100%);
            overflow: hidden;
            z-index: -1;
        }

        .background-animation::before,
        .background-animation::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0.5;
        }

        .background-animation::before {
            background: radial-gradient(circle at 20% 70%, rgba(255,255,255,0.3) 0%, transparent 50%);
            animation: moveGradient 15s ease infinite;
        }

        .background-animation::after {
            background: radial-gradient(circle at 80% 30%, rgba(255,255,255,0.2) 0%, transparent 60%);
            animation: moveGradient 20s ease-in-out infinite alternate;
        }

        @keyframes moveGradient {
            0% { transform: scale(1) rotate(0deg); }
            50% { transform: scale(1.2) rotate(180deg); }
            100% { transform: scale(1) rotate(360deg); }
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            background: var(--gray-50);
        }
        
        .success-message {
            text-align: center;
            background-color: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #28a745;
            
        }

        .login-container {
            width: 100%;
            max-width: 500px;
            z-index: 10;
        }

        .login-wrapper {
            background: var(--white);
            border-radius: 20px;
            box-shadow: 0 25px 45px rgba(0,0,0,0.1);
            padding: 40px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            transform: translateY(0);
            transition: all 0.3s ease;
        }

        .login-wrapper:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 50px rgba(0,0,0,0.15);
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header h1 {
            color: var(--text-color);
            font-size: 28px;
            margin-bottom: 10px;
        }

        .login-header p {
            color: var(--light-text);
            font-size: 16px;
        }

        .input-container {
            display: flex;
            width: 100%;
            margin-bottom: 20px;
            position: relative;
        }

        .icon {
            padding: 15px;
            background: var(--gray-100);
            color: var(--accent-color);
            min-width: 50px;
            text-align: center;
            border-radius: 10px 0 0 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .input-field {
            width: 100%;
            padding: 15px;
            border: 2px solid var(--gray-200);
            border-left: none;
            border-radius: 0 10px 10px 0;
            font-size: 16px;
            color: var(--text-color);
            transition: all 0.3s ease;
        }

        .input-field:focus {
            outline: none;
            border-color: var(--accent-color);
        }

        .remember {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 14px;
            margin-bottom: 20px;
            color: var(--light-text);
        }

        .remember .check {
            margin-right: 10px;
            accent-color: var(--accent-color);
        }

        .remember a {
            color: var(--accent-color);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .remember a:hover {
            color: var(--primary-color);
        }

        .btn {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 10px;
            background: var(--accent-color);
            color: var(--white);
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn:hover {
            background: var(--primary-color);
            transform: translateY(-2px);
        }

        .links {
            text-align: center;
            margin-top: 20px;
            color: var(--light-text);
            font-size: 14px;
        }

        .links a {
            color: var(--accent-color);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .links a:hover {
            color: var(--primary-color);
        }


        .message {
            text-align: center;
            background: var(--gray-100);
            color: var(--text-color);
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid var(--accent-color);
        }

        .btn-google {
            width: 100%;
            padding: 15px;
            background: #ffffff;
            color: #333;
            border: 2px solid var(--gray-200);
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-google:hover {
            background: #f8fafc;
            border-color: var(--accent-color);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .btn-google i {
            font-size: 18px;
            color: #4285f4;
        }

        .modal {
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

        .modal-content {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            margin: 10% auto;
            padding: 30px;
            border-radius: 20px;
            width: 90%;
            max-width: 400px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .modal-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .modal-header h3 {
            color: var(--text-color);
            margin-bottom: 10px;
        }

        .close {
            color: var(--gray-400);
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            position: absolute;
            right: 20px;
            top: 15px;
        }

        .close:hover {
            color: var(--text-color);
        }

        @media (max-width: 600px) {
            .login-wrapper {
                padding: 20px;
            }

            .login-header h1 {
                font-size: 24px;
            }
        }
          .notyf__toast {
    border-radius: 12px !important; /* Cambia el valor según el nivel de redondez que quieras */
  }
    </style>
</head>
<body>
    <div class="background-animation"></div>
    <div class="login-container">
        <div class="login-wrapper">
            <div class="login-header">
                <h1>¡Bienvenido a <span style="color: var(--accent-color);">MenuHub</span>!</h1>
                <p>Inicia sesión para continuar</p>
            </div>
          
            <!-- Mensajes de éxito/error -->
            <?php if (!empty($success)): ?>
                <div class="success-message">
                    <?= esc($success) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="message" style="background-color: #f8d7da; color: #721c24; border-left-color: #721c24;">
                    <?= esc($error) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors) && is_array($errors)): ?>
                <?php foreach ($errors as $err): ?>
                    <div class="message" style="background-color: #f8d7da; color: #721c24; border-left-color: #721c24;">
                        <?= esc($err) ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <form method="post" action="<?= base_url('/loginValidar') ?>" id="login-form">
                <?= csrf_field() ?>
                <div class="input-container">
                    <div class="icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <input 
                        class="input-field" 
                        type="text" 
                        placeholder="Correo Electronico (Ej: Kanye@gmail.com)" 
                        name="email" 
                        value="<?= old('email') ?>"
                        required
                    >
                </div>
                
                <div class="input-container">
                    <div class="icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <input 
                        class="input-field password" 
                        type="password" 
                        placeholder="Contraseña" 
                        name="password" 
                        required
                    >
                    <div class="icon" style="border-radius: 0 10px 10px 0; cursor: pointer;">
                        <i class="fas fa-eye-slash toggle"></i>
                    </div>
                </div>

                <div class="remember">
                    <div>
                        <input type="checkbox" class="check" name="remember_me">
                        <label>Recuérdame</label>
                    </div>
                    <a href="#" onclick="showForgotPasswordModal()" style="color: var(--accent-color); text-decoration: none; font-size: 14px;">
                        ¿Olvidaste tu contraseña?
                    </a>
                </div>

                <button type="submit" class="btn" id="btn-login" >
                    Iniciar Sesión
                </button>

                <!-- Divider -->
                <div style="text-align: center; margin: 20px 0; position: relative;">
                    <div style="height: 1px; background: var(--gray-200);"></div>
                    <span style="background: rgba(255, 255, 255, 0.95); padding: 0 15px; color: var(--light-text); font-size: 14px; position: absolute; top: -8px; left: 50%; transform: translateX(-50%);">
                        O continúa con
                    </span>
                </div>

                <!-- Google Sign In Button -->
                <button type="button" class="btn-google" onclick="signInWithGoogle('user')">
                    <i class="fab fa-google"></i>
                    Continuar con Google
                </button>

                <!-- Botón oficial de Google (fallback funcional) -->
                <div id="g_id_signin" style="display:flex; justify-content:center; margin-bottom: 10px;"></div>


                <div class="links">
                    ¿No tienes una cuenta? <a href="<?= base_url('registro') ?>">Regístrate</a>
                </div>
                <div class="links">
                    ¿Tienes una tienda? <a href="<?= base_url('registroTienda') ?>" style="color:rgb(71, 128, 250); font-weight: 600;">Registrate como Tienda</a>
                </div>
                <div class="links">
                    O si quieres seguir viendo la pagina puedes <a href="<?= base_url() ?>">Volver</a>
                </div>
            </form>
        </div>
    </div>
    



    <script>
  const notyf = new Notyf({
    duration: 3000,
    ripple: true,
    position: { x: 'right', y: 'top' }
  });

  document.getElementById("login-form").addEventListener("submit", function(e) {
    e.preventDefault(); // Detenemos el envío inmediato

    // Mostramos la notificación
    notyf.success('Iniciando sesión...');


    setTimeout(() => {
      this.submit();
    }, 2000);
  });
</script>

   
  <!-- Modal de Recuperación de Contraseña -->
<div id="forgotPasswordModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeForgotPasswordModal()">&times;</span>
        <div class="modal-header">
            <h3>Recuperar Contraseña</h3>
            <p>Ingresa tu email para recibir un enlace de recuperación</p>
        </div>

        <form id="forgotPasswordForm">
            <div class="input-container">
                <div class="icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <input class="input-field" type="email" placeholder="Correo Electrónico" name="email" id="forgotEmail" required>
            </div>

            <!-- Radios organizados -->
            <div class="radio-group">
                <label class="radio-option">
                    <input type="radio" name="user_type" value="user" checked>
                    <span class="custom-radio"></span>
                    Usuario
                </label>

                <label class="radio-option">
                    <input type="radio" name="user_type" value="tienda">
                    <span class="custom-radio"></span>
                    Tienda
                </label>
            </div>

            <button type="submit" class="btn" id="forgotPasswordBtn">
                Enviar Enlace de Recuperación
            </button>
        </form>
    </div>
</div>

<style>
    /* ===== Radios organizados ===== */
    .radio-group {
        display: flex;
        justify-content: center;
        gap: 25px;
        margin-bottom: 20px;
    }

    .radio-option {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        font-size: 14px;
        color: #333;
        position: relative;
        user-select: none;
    }

    .radio-option input[type="radio"] {
        display: none;
    }

    .custom-radio {
        width: 18px;
        height: 18px;
        border: 2px solid #888;
        border-radius: 50%;
        position: relative;
        transition: all 0.3s ease;
    }

    .radio-option:hover .custom-radio {
        border-color: #007bff;
    }

    .radio-option input[type="radio"]:checked + .custom-radio {
        border-color: #007bff;
        box-shadow: 0 0 0 3px rgba(0,123,255,0.15);
    }

    .radio-option input[type="radio"]:checked + .custom-radio::after {
        content: "";
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 8px;
        height: 8px;
        background-color: #007bff;
        border-radius: 50%;
    }
</style>


    <!-- Google OAuth Script -->
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const toggle = document.querySelector(".toggle");
        const input = document.querySelector(".password");
        
        toggle.addEventListener("click", () => {
            if (input.type === "password") {
                input.type = "text";
                toggle.classList.replace("fa-eye-slash", "fa-eye");
            } else {
                input.type = "password";
                toggle.classList.replace("fa-eye", "fa-eye-slash");
            }
        });

        // Función para mostrar modal de recuperación de contraseña
        function showForgotPasswordModal() {
            document.getElementById('forgotPasswordModal').style.display = 'block';
        }

        // Función para cerrar modal de recuperación de contraseña
        function closeForgotPasswordModal() {
            document.getElementById('forgotPasswordModal').style.display = 'none';
        }

        // Cerrar modal al hacer click fuera de él
        window.onclick = function(event) {
            const modal = document.getElementById('forgotPasswordModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }

        // Manejar envío del formulario de recuperación de contraseña
        document.getElementById('forgotPasswordForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const email = document.getElementById('forgotEmail').value;
            const userType = document.querySelector('input[name="user_type"]:checked').value;
            const submitBtn = document.getElementById('forgotPasswordBtn');
            
            if (!email) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Por favor ingresa tu email',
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
                return;
            }
            
            // Deshabilitar botón
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Enviando...';
            
            // Enviar solicitud
            fetch('<?= base_url('request-password-reset') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `email=${encodeURIComponent(email)}&user_type=${userType}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Email Enviado!',
                        text: data.message,
                        background: '#FFFFFF',
                        color: '#1e3a8a',
                        iconColor: '#2563eb',
                        confirmButtonColor: '#2563eb',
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
                    }).then(() => {
                        closeForgotPasswordModal();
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
                    text: 'Ocurrió un error inesperado',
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
            })
            .finally(() => {
                // Rehabilitar botón
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'Enviar Enlace de Recuperación';
            });
        });

        // Función para autenticación con Google
        function signInWithGoogle(userType) {
            console.log('Iniciando autenticación con Google...');
            console.log('Tipo de usuario:', userType);
            
            // Verificar que Google esté disponible
            if (typeof google === 'undefined') {
                console.error('Google OAuth no está cargado');
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Google OAuth no está disponible. Recarga la página.',
                    background: '#FFFFFF',
                    color: '#1e3a8a',
                    iconColor: '#dc2626',
                    confirmButtonColor: '#dc2626'
                });
                return;
            }
            
            try {
                const submitBtn = document.querySelector('.btn-google');
                const originalText = submitBtn.innerHTML;
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Autenticando...';

                // Usar solo Token Client para evitar problemas con Cross-Origin-Opener-Policy
                if (!window.__gisTokenClient) {
                    window.__gisTokenClient = google.accounts.oauth2.initTokenClient({
                        client_id: '119987451417-32kkct7vammmojc3uakajasnm084bffj.apps.googleusercontent.com',
                        scope: 'openid email profile',
                        prompt: '',
                        callback: (tokenResponse) => {
                            if (!tokenResponse || !tokenResponse.access_token) {
                                console.error('No se obtuvo access_token');
                                submitBtn.disabled = false;
                                submitBtn.innerHTML = originalText;
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'No se pudo obtener el token de acceso de Google',
                                    background: '#FFFFFF',
                                    color: '#1e3a8a',
                                    iconColor: '#dc2626',
                                    confirmButtonColor: '#dc2626'
                                });
                                return;
                            }

                            // Obtener perfil y autenticar en backend
                            fetch('https://www.googleapis.com/oauth2/v3/userinfo', {
                                headers: { Authorization: 'Bearer ' + tokenResponse.access_token }
                            })
                            .then(r => {
                                if (!r.ok) throw new Error('Error al obtener perfil: ' + r.status);
                                return r.json();
                            })
                            .then(profile => {
                                if (!profile || !profile.sub) throw new Error('Perfil inválido');
                                return fetch('<?= base_url('google-auth-oauth') ?>', {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                                    body: `access_token=${encodeURIComponent(tokenResponse.access_token)}&user_type=${userType}`
                                });
                            })
                            .then(r => {
                                if (!r.ok) throw new Error('Error del servidor: ' + r.status);
                                return r.json();
                            })
                            .then(data => {
                                if (data.success) {
                                    // Si necesita mostrar el aviso de perfil, mostrarlo primero
                                    if (data.showProfileWarning) {
                                        Swal.fire({
                                            icon: 'info',
                                            title: '¡Bienvenido!',
                                            html: '<p style="margin-bottom: 15px;">' + (data.message || 'Autenticación exitosa') + '</p><p style="font-size: 14px; color: #6b7280;"><strong>Importante:</strong> Recuerda que debes poner tu dirección y teléfono en la sección perfil, para poder completar tus pedidos más efectivamente.</p>',
                                            background: '#FFFFFF',
                                            color: '#1e3a8a',
                                            iconColor: '#2563eb',
                                            confirmButtonColor: '#2563eb',
                                            confirmButtonText: 'Entendido',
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
                                        }).then(() => {
                                            window.location.href = data.redirect;
                                        });
                                    } else {
                                        window.location.href = data.redirect;
                                    }
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: data.error || 'Error al autenticar con Google',
                                        background: '#FFFFFF',
                                        color: '#1e3a8a',
                                        iconColor: '#dc2626',
                                        confirmButtonColor: '#dc2626'
                                    });
                                    submitBtn.disabled = false;
                                    submitBtn.innerHTML = originalText;
                                }
                            })
                            .catch(err => {
                                console.error('Error:', err);
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Error al autenticar con Google: ' + err.message,
                                    background: '#FFFFFF',
                                    color: '#1e3a8a',
                                    iconColor: '#dc2626',
                                    confirmButtonColor: '#dc2626'
                                });
                                submitBtn.disabled = false;
                                submitBtn.innerHTML = originalText;
                            });
                        }
                    });
                }

                // Solicitar token interactivo
                window.__gisTokenClient.requestAccessToken({ prompt: 'consent' });

            } catch (error) {
                console.error('Error al inicializar Google OAuth:', error);
                const submitBtn = document.querySelector('.btn-google');
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = submitBtn.innerHTML.replace('<i class="fas fa-spinner fa-spin mr-2"></i>', '');
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error al inicializar Google OAuth: ' + error.message,
                    background: '#FFFFFF',
                    color: '#1e3a8a',
                    iconColor: '#dc2626',
                    confirmButtonColor: '#dc2626'
                });
            }
        }

        // Manejar respuesta de Google (método alternativo con ID token)
        function handleGoogleResponse(response, userType) {
            const submitBtn = document.querySelector('.btn-google');
            const originalText = submitBtn.innerHTML;
            
            // Mostrar loading
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Autenticando...';
            
            // Enviar token al servidor
            fetch('<?= base_url('google-auth') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `token=${encodeURIComponent(response.credential)}&user_type=${userType}`
            })
            .then(response => {
                if (!response.ok) throw new Error('Error del servidor: ' + response.status);
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    // Si necesita mostrar el aviso de perfil, mostrarlo primero
                    if (data.showProfileWarning) {
                        Swal.fire({
                            icon: 'info',
                            title: '¡Bienvenido!',
                            html: '<p style="margin-bottom: 15px;">' + data.message + '</p><p style="font-size: 14px; color: #6b7280;"><strong>Importante:</strong> Recuerda que debes poner tu dirección y teléfono en la sección perfil, para poder completar tus pedidos más efectivamente.</p>',
                            background: '#FFFFFF',
                            color: '#1e3a8a',
                            iconColor: '#2563eb',
                            confirmButtonColor: '#2563eb',
                            confirmButtonText: 'Entendido',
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
                        }).then(() => {
                            window.location.href = data.redirect;
                        });
                    } else {
                        Swal.fire({
                            icon: 'success',
                            title: '¡Bienvenido!',
                            text: data.message,
                            background: '#FFFFFF',
                            color: '#1e3a8a',
                            iconColor: '#2563eb',
                            confirmButtonColor: '#2563eb',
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
                        }).then(() => {
                            window.location.href = data.redirect;
                        });
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.error || 'Error al autenticar con Google',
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
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error al autenticar con Google: ' + error.message,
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
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            });
        }
    </script>
</body>

</html>