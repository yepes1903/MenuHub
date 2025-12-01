<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - MenuHub</title>
    <link rel="icon" type="image/png" href="<?= base_url('images/Menu.png') ?>">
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

        @keyframes particleAnimation {
            0% {
                transform: translateY(0) rotate(0deg);
                opacity: 0.7;
            }
            100% {
                transform: translateY(100vh) rotate(360deg);
                opacity: 0;
            }
        }

        .particle {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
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

        .login-container {
            width: 100%;
            max-width: 650px;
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

        .toggle.icon {
            border-radius: 0 10px 10px 0;
            cursor: pointer;
            border-left: none;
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

        .error-message {
            color: #dc2626;
            font-size: 12px;
            margin-top: 5px;
            margin-left: 60px;
            display: none;
        }

        .input-field.error {
            border-color: #dc2626;
            background-color: #fef2f2;
        }

        .input-field.success {
            border-color: #16a34a;
            background-color: #f0fdf4;
        }

        .strength-meter {
            height: 4px;
            background: var(--gray-200);
            border-radius: 2px;
            margin-top: 5px;
            overflow: hidden;
        }

        .strength-bar {
            height: 100%;
            transition: all 0.3s ease;
            border-radius: 2px;
        }

        .strength-weak { background: #dc2626; width: 25%; }
        .strength-fair { background: #f59e0b; width: 50%; }
        .strength-good { background: #3b82f6; width: 75%; }
        .strength-strong { background: #16a34a; width: 100%; }

        .btn-container {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }

        @media (max-width: 600px) {
            .login-wrapper {
                padding: 20px;
            }

            .login-header h1 {
                font-size: 24px;
            }
        }
        
        .role-badge {
            display: inline-block;
            background: #3b82f6;
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 20px;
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
    </style>
</head>
<body>
    <div class="background-animation"></div>
    <div class="login-container">
        <div class="login-wrapper">
            <div class="login-header">
            <div class="role-badge">
                    <i class="fas fa-user"></i> Registro de Usuario
                </div>
                <h1>Únete a <span style="color: var(--accent-color);">MenuHub</span></h1>
                <p>Crea una cuenta para continuar</p>
            </div>

    <?php if (isset($errors) && !empty($errors)): ?>
        <div class="message" style="border-left-color: #dc2626; background: #fef2f2; color: #dc2626;">
            <h4 style="margin-bottom: 10px; font-weight: 600;">Por favor corrige los siguientes errores:</h4>
            <ul style="text-align: left; margin: 0; padding-left: 20px;">
                <?php foreach ($errors as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <div class="message" style="border-left-color: #dc2626; background: #fef2f2; color: #dc2626;">
            <p><?= esc($error) ?></p>
        </div>
    <?php endif; ?>

    <?php if (isset($success)): ?>
        <div class="message" style="border-left-color: #16a34a; background: #f0fdf4; color: #16a34a;">
            <p><?= esc($success) ?></p>
        </div>
    <?php endif; ?>

            <form action="<?= base_url('/registroGuardar') ?>" method="post">
                <?= csrf_field() ?>

                <div class="input-container">
                    <div class="icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <input class="input-field" type="text" placeholder="Usuario (Nombre Identificador) Ej: Kanye Rojas" name="username" id="username" required>
                    <div class="error-message" id="username-error"></div>
                </div>

                <div class="input-container">
                    <div class="icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <input class="input-field" type="email" placeholder="Correo Electrónico" name="email" id="email" 
                           pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$" 
                           title="Ingresa un correo electrónico válido" required>
                    <div class="error-message" id="email-error"></div>
                </div>

                <div class="input-container">
                    <div class="icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <input class="input-field password" type="password" placeholder="Contraseña" name="password" id="password" required>
                    <div class="icon toggle">
                        <i class="fas fa-eye-slash"></i>
                    </div>
                    <div class="error-message" id="password-error"></div>
                    <div class="strength-meter" id="strength-meter">
                        <div class="strength-bar" id="strength-bar"></div>
                    </div>
                </div>

                <div class="input-container">
                    <div class="icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <input class="input-field" type="password" placeholder="Confirmar Contraseña" name="cpass" id="cpass" required>
                    <div class="icon toggle">
                        <i class="fas fa-eye-slash"></i>
                    </div>
                    <div class="error-message" id="cpass-error"></div>
                </div>

                <div class="input-container">
                    <div class="icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <input class="input-field" type="text" placeholder="Direccion (Ej: Calle 44 #89-32)" name="adress" id="adress" required>
                    <div class="error-message" id="adress-error"></div>
                </div>

                <div class="input-container">
                    <div class="icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <input class="input-field" type="text" placeholder="Teléfono (Ej: 3001234567)" name="phone" id="phone" required>
                    <div class="error-message" id="phone-error"></div>
                </div>



                <button type="submit" class="btn">
                    Crear Cuenta
                </button>

                <!-- Divider -->
                <div style="text-align: center; margin: 20px 0; position: relative;">
                    <div style="height: 1px; background: var(--gray-200);"></div>
                    <span style="background: rgba(255, 255, 255, 0.95); padding: 0 15px; color: var(--light-text); font-size: 14px; position: absolute; top: -8px; left: 50%; transform: translateX(-50%);">
                        O regístrate con
                    </span>
                </div>

                <!-- Google Sign Up Button -->
                <button type="button" class="btn-google" onclick="signUpWithGoogle('user')">
                    <i class="fab fa-google"></i>
                    Registrarse con Google
                </button>

                <!-- Botón oficial de Google (fallback) -->
                <div id="g_id_signin" style="display:flex; justify-content:center; margin-bottom: 10px;"></div>

                <div class="links">
                ¿Ya tienes una cuenta? <a href="<?= base_url('login') ?>">Inicia Sesión</a>
                </div>
                <div class="links">
                    ¿Quieres registrar tu tienda? <a href="<?= base_url('registroTienda') ?>">Regístrate como Tienda</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Animación de partículas
        document.addEventListener('DOMContentLoaded', () => {
            const background = document.querySelector('.background-animation');
            
            function createParticle() {
                const particle = document.createElement('div');
                particle.classList.add('particle');
                
                const size = Math.random() * 10 + 2;
                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;
                
                particle.style.left = `${Math.random() * 100}%`;
                particle.style.background = `rgba(255,255,255,${Math.random() * 0.3 + 0.1})`;
                particle.style.animation = `particleAnimation ${Math.random() * 10 + 5}s linear infinite`;
                
                background.appendChild(particle);
                
                setTimeout(() => {
                    particle.remove();
                }, 15000);
            }
            
            setInterval(createParticle, 200);
        });

        // Toggle de contraseña
    document.querySelectorAll('.toggle').forEach((toggle, idx) => {
    const input = toggle.parentElement.querySelector('input');
    toggle.addEventListener('click', () => {
        if (input.type === 'password') {
            input.type = 'text';
            toggle.querySelector('i').classList.replace('fa-eye-slash', 'fa-eye');
        } else {
            input.type = 'password';
            toggle.querySelector('i').classList.replace('fa-eye', 'fa-eye-slash');
        }
    });
});

        
        // Sistema de validación
        class FormValidator {
            constructor() {
                this.form = document.querySelector('form');
                this.fields = {
                    username: document.getElementById('username'),
                    email: document.getElementById('email'),
                    password: document.getElementById('password'),
                    cpass: document.getElementById('cpass'),
                    adress: document.getElementById('adress'),
                    phone: document.getElementById('phone')
                };
                this.init();
            }

            init() {
                // Validación en tiempo real
                Object.keys(this.fields).forEach(field => {
                    this.fields[field].addEventListener('blur', () => this.validateField(field));
                    this.fields[field].addEventListener('input', () => this.clearError(field));
                });

                // Validación de contraseña en tiempo real
                this.fields.password.addEventListener('input', () => this.checkPasswordStrength());
                this.fields.cpass.addEventListener('input', () => this.validateField('cpass'));

                // Validación del formulario
                this.form.addEventListener('submit', (e) => this.validateForm(e));
            }

            validateField(fieldName) {
                const field = this.fields[fieldName];
                const value = field.value.trim();
                let isValid = true;
                let errorMessage = '';

                switch (fieldName) {
                    case 'username':
                        if (value.length < 3) {
                            errorMessage = 'El usuario debe tener al menos 3 caracteres';
                            isValid = false;
                        } else if (value.length > 20) {
                            errorMessage = 'El usuario no puede tener más de 20 caracteres';
                            isValid = false;
                        } else if (!/^[a-zA-Z0-9\s]+$/.test(value)) {
                            errorMessage = 'El usuario solo puede contener letras, números y espacios';
                            isValid = false;
                        }
                        break;

                    case 'email':
                        if (!value) {
                            errorMessage = 'El correo electrónico es requerido';
                            isValid = false;
                        } else if (value.length > 100) {
                            errorMessage = 'El correo es demasiado largo (máximo 100 caracteres)';
                            isValid = false;
                        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                            errorMessage = 'Formato de correo electrónico inválido';
                            isValid = false;
                        } else {
                            const emailParts = value.split('@');
                            const domainParts = emailParts[1]?.split('.') || [];
                            
                            // Validar que después del punto haya al menos 2 caracteres
                            if (domainParts.length < 2 || domainParts[domainParts.length - 1].length < 2) {
                                errorMessage = 'El dominio del correo debe tener al menos 2 letras después del punto';
                                isValid = false;
                            }
                            
                            // Validar Gmail específicamente
                            if (emailParts[1] && emailParts[1].includes('gmail')) {
                                if (!/^[a-zA-Z0-9.]+@gmail\.com$/.test(value)) {
                                    errorMessage = 'El formato de Gmail no es válido';
                                    isValid = false;
                                } else if (emailParts[0].length > 30) {
                                    errorMessage = 'El nombre de usuario de Gmail es demasiado largo';
                                    isValid = false;
                                } else if (!/^[a-zA-Z0-9.]+$/.test(emailParts[0])) {
                                    errorMessage = 'El nombre de usuario de Gmail solo puede contener letras, números y puntos';
                                    isValid = false;
                                }
                            }
                            
                            // Prevenir correos temporales
                            const disposableDomains = [
                                'tempmail.com', '10minutemail.com', 'guerrillamail.com', 
                                'mailinator.com', 'yopmail.com', 'throwawaymail.com',
                                'fakeinbox.com', 'trashmail.com', 'temp-mail.org',
                                'dispostable.com', 'tmpmail.org'
                            ];
                            
                            const domain = emailParts[1]?.toLowerCase();
                            if (domain && disposableDomains.some(disposable => domain.includes(disposable))) {
                                errorMessage = 'No se permiten correos temporales o desechables';
                                isValid = false;
                            }
                            
                            // Validar estructura del dominio
                            if (domain && !/^[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(domain)) {
                                errorMessage = 'El dominio del correo no es válido';
                                isValid = false;
                            }
                        }
                        break;

                    case 'password':
                        if (value.length < 8) {
                            errorMessage = 'La contraseña debe tener al menos 8 caracteres';
                            isValid = false;
                        } else if (value.length > 50) {
                            errorMessage = 'La contraseña es demasiado larga';
                            isValid = false;
                        } else if (!/(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/.test(value)) {
                            errorMessage = 'La contraseña debe contener al menos una mayúscula, una minúscula y un número';
                            isValid = false;
                        }
                        break;

                    case 'cpass':
                        if (value !== this.fields.password.value) {
                            errorMessage = 'Las contraseñas no coinciden';
                            isValid = false;
                        }
                        break;

                    case 'adress':
                        if (value.length < 10) {
                            errorMessage = 'La dirección debe tener al menos 10 caracteres';
                            isValid = false;
                        } else if (value.length > 200) {
                            errorMessage = 'La dirección es demasiado larga';
                            isValid = false;
                        }
                        break;

                    case 'phone':
                        if (!/^\d{7,15}$/.test(value)) {
                            errorMessage = 'El teléfono debe tener entre 7 y 15 dígitos';
                            isValid = false;
                        }
                        break;
                }

                this.showFieldError(fieldName, errorMessage, isValid);
                return isValid;
            }

            checkPasswordStrength() {
                const password = this.fields.password.value;
                const strengthBar = document.getElementById('strength-bar');
                const strengthMeter = document.getElementById('strength-meter');
                
                if (password.length === 0) {
                    strengthMeter.style.display = 'none';
                    return;
                }
                
                strengthMeter.style.display = 'block';
                
                let strength = 0;
                if (password.length >= 8) strength++;
                if (/[a-z]/.test(password)) strength++;
                if (/[A-Z]/.test(password)) strength++;
                if (/\d/.test(password)) strength++;
                if (/[^a-zA-Z\d]/.test(password)) strength++;
                
                strengthBar.className = 'strength-bar';
                if (strength <= 1) {
                    strengthBar.classList.add('strength-weak');
                } else if (strength <= 2) {
                    strengthBar.classList.add('strength-fair');
                } else if (strength <= 3) {
                    strengthBar.classList.add('strength-good');
                } else {
                    strengthBar.classList.add('strength-strong');
                }
            }

            showFieldError(fieldName, message, isValid) {
                const field = this.fields[fieldName];
                const errorElement = document.getElementById(`${fieldName}-error`);
                
                if (isValid) {
                    field.classList.remove('error');
                    field.classList.add('success');
                    errorElement.style.display = 'none';
                } else {
                    field.classList.remove('success');
                    field.classList.add('error');
                    errorElement.textContent = message;
                    errorElement.style.display = 'block';
                }
            }

            clearError(fieldName) {
                const field = this.fields[fieldName];
                const errorElement = document.getElementById(`${fieldName}-error`);
                field.classList.remove('error', 'success');
                errorElement.style.display = 'none';
            }

            validateForm(e) {
                let isFormValid = true;
                
                // Validar todos los campos
                Object.keys(this.fields).forEach(field => {
                    if (!this.validateField(field)) {
                        isFormValid = false;
                    }
                });

                // Validaciones adicionales
                if (this.fields.password.value !== this.fields.cpass.value) {
                    this.showFieldError('cpass', 'Las contraseñas no coinciden', false);
                    isFormValid = false;
                }

                if (!isFormValid) {
                    e.preventDefault();
                    // Scroll al primer error
                    const firstError = document.querySelector('.input-field.error');
                    if (firstError) {
                        firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        firstError.focus();
                    }
                }

                return isFormValid;
            }
        }

        // Inicializar validador
        new FormValidator();

        // Función para registro con Google
        function signUpWithGoogle(userType) {
            console.log('Iniciando registro con Google...');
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
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Registrando...';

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

                            // Obtener perfil y registrar en backend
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
                                            title: '¡Registro Exitoso!',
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
                                            title: '¡Registro Exitoso!',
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
                                        text: data.error || 'Error al registrarse con Google',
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
                                    text: 'Error al registrarse con Google: ' + err.message,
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
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Registrando...';
            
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
                            title: '¡Registro Exitoso!',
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
                        title: '¡Registro Exitoso!',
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
                        text: data.error || 'Error al registrarse con Google',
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
                    text: 'Error al registrarse con Google: ' + error.message,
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

    <!-- Google OAuth Script -->
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>