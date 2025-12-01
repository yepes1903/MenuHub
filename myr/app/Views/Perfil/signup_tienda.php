<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Tienda - MenuHub</title>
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

        @media (max-width: 600px) {
            .login-wrapper {
                padding: 20px;
            }

            .login-header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="background-animation"></div>
    <div class="login-container">
        <div class="login-wrapper">
            <div class="login-header">
                <div class="role-badge">
                    <i class="fas fa-store"></i> Registro de Tienda
                </div>
                <h1>Únete como Tienda a <span style="color: var(--accent-color);">MenuHub</span></h1>
                <p>Registra tu local</p>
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

            <form action="<?= base_url('/registroTiendaGuardar') ?>" method="post">
                <?= csrf_field() ?>

                <div class="input-container">
                    <div class="icon">
                        <i class="fas fa-store"></i>
                    </div>
                    <input class="input-field" type="text" placeholder="Nombre de la Tienda (Ej: Restaurante El Buen Sabor)" name="tienda_nombre" id="tienda_nombre" required>
                    <div class="error-message" id="tienda_nombre-error"></div>
                </div>

                <div class="input-container">
                    <div class="icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <input class="input-field" type="text" placeholder="Nombre del Propietario (Ej: Juan Pérez)" name="propietario_nombre" id="propietario_nombre" required>
                    <div class="error-message" id="propietario_nombre-error"></div>
                </div>

                <div class="input-container">
                    <div class="icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <input class="input-field" type="email" placeholder="Correo Electrónico de la Tienda" name="email" id="email" required>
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
                    <input class="input-field" type="text" placeholder="Dirección de la Tienda (Ej: Calle 44 #89-32)" name="direccion" id="direccion" required>
                    <div class="error-message" id="direccion-error"></div>
                </div>

                <div class="input-container">
                    <div class="icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <input class="input-field" type="text" placeholder="Teléfono de la Tienda (Ej: 3001234567)" name="telefono" id="telefono" required>
                    <div class="error-message" id="telefono-error"></div>
                </div>

                <div class="input-container">
                    <div class="icon">
                        <i class="fas fa-tag"></i>
                    </div>
                    <input class="input-field" type="text" placeholder="Categoría de la Tienda (Ej: Restaurante, Cafetería, Minimercado)" name="categoria" id="categoria" required>
                    <div class="error-message" id="categoria-error"></div>
                </div>

                <div class="input-container">
                    <div class="icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <input class="input-field" type="text" placeholder="Horario de Atención (Ej: 8:00 AM - 10:00 PM)" name="horario" id="horario" required>
                    <div class="error-message" id="horario-error"></div>
                </div>

                <button type="submit" class="btn">
                     Registrar Tienda
                </button>

                <div class="links">
                    ¿Ya tienes una cuenta? <a href="<?= base_url('login') ?>">Inicia Sesión</a>
                </div>
                <div class="links">
                    ¿Eres cliente? <a href="<?= base_url('registro') ?>">Regístrate como Cliente</a>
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
                    tienda_nombre: document.getElementById('tienda_nombre'),
                    propietario_nombre: document.getElementById('propietario_nombre'),
                    email: document.getElementById('email'),
                    password: document.getElementById('password'),
                    cpass: document.getElementById('cpass'),
                    direccion: document.getElementById('direccion'),
                    telefono: document.getElementById('telefono'),
                    categoria: document.getElementById('categoria'),
                    horario: document.getElementById('horario')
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
                    case 'tienda_nombre':
                        if (value.length < 3) {
                            errorMessage = 'El nombre de la tienda debe tener al menos 3 caracteres';
                            isValid = false;
                        } else if (value.length > 100) {
                            errorMessage = 'El nombre de la tienda no puede tener más de 100 caracteres';
                            isValid = false;
                        }
                        break;

                    case 'propietario_nombre':
                        if (value.length < 3) {
                            errorMessage = 'El nombre del propietario debe tener al menos 3 caracteres';
                            isValid = false;
                        } else if (value.length > 50) {
                            errorMessage = 'El nombre del propietario no puede tener más de 50 caracteres';
                            isValid = false;
                        } else if (!/^[a-zA-Z\s]+$/.test(value)) {
                            errorMessage = 'El nombre del propietario solo puede contener letras y espacios';
                            isValid = false;
                        }
                        break;

                    case 'email':
                        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                            errorMessage = 'Ingresa un correo electrónico válido';
                            isValid = false;
                        } else if (value.length > 100) {
                            errorMessage = 'El correo es demasiado largo';
                            isValid = false;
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

                    case 'direccion':
                        if (value.length < 10) {
                            errorMessage = 'La dirección debe tener al menos 10 caracteres';
                            isValid = false;
                        } else if (value.length > 200) {
                            errorMessage = 'La dirección es demasiado larga';
                            isValid = false;
                        }
                        break;

                    case 'telefono':
                        if (!/^\d{7,15}$/.test(value)) {
                            errorMessage = 'El teléfono debe tener entre 7 y 15 dígitos';
                            isValid = false;
                        }
                        break;

                    case 'categoria':
                        if (value.length < 3) {
                            errorMessage = 'La categoría debe tener al menos 3 caracteres';
                            isValid = false;
                        } else if (value.length > 50) {
                            errorMessage = 'La categoría es demasiado larga';
                            isValid = false;
                        }
                        break;

                    case 'horario':
                        if (value.length < 5) {
                            errorMessage = 'El horario debe tener al menos 5 caracteres';
                            isValid = false;
                        } else if (value.length > 50) {
                            errorMessage = 'El horario es demasiado largo';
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
    </script>
</body>
</html>
