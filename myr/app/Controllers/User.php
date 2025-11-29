<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\UserModel;
use App\Models\TiendaModel;
use App\Models\PasswordResetModel;
use App\Models\PasswordResetTokenModel;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\NotificationModel;
use App\Services\GoogleAuthService;
use App\Services\EmailService;
use Config\Services;

class User extends Controller
{
    public function registro()
    {
        // Cargar la vista de registro con mensajes de error si existen
        return view('Perfil/signup', [
            'errors' => session()->getFlashdata('errors'),
            'error' => session()->getFlashdata('error'),
            'success' => session()->getFlashdata('success')
        ]);
    }

    public function registroTienda()
    {
        // Cargar la vista de registro de tienda con mensajes de error si existen
        return view('Perfil/signup_tienda', [
            'errors' => session()->getFlashdata('errors'),
            'error' => session()->getFlashdata('error'),
            'success' => session()->getFlashdata('success')
        ]);
    }

    public function tiendaPendiente()
    {
        // Mostrar página de tienda pendiente de aprobación
        return view('Perfil/tienda_pendiente', [
            'success' => session()->getFlashdata('success'),
            'error' => session()->getFlashdata('error')
        ]);
    }

    public function registroGuardar()
    {
        // Validar los datos del formulario
        $userModel = new UserModel();
        $username = trim($this->request->getPost('username'));
        $email = trim($this->request->getPost('email'));
        $password = $this->request->getPost('password');
        $cpass = $this->request->getPost('cpass');
        $adress = trim($this->request->getPost('adress'));
        $phone = trim($this->request->getPost('phone'));

        // Validaciones del lado del servidor
        $errors = [];

        // Validar username
        if (empty($username)) {
            $errors[] = 'El nombre de usuario es requerido';
        } elseif (strlen($username) < 3) {
            $errors[] = 'El nombre de usuario debe tener al menos 3 caracteres';
        } elseif (strlen($username) > 20) {
            $errors[] = 'El nombre de usuario no puede tener más de 20 caracteres';
        } elseif (!preg_match('/^[a-zA-Z0-9\s]+$/', $username)) {
            $errors[] = 'El nombre de usuario solo puede contener letras, números y espacios';
        }

        // Validar email
        if (empty($email)) {
            $errors[] = 'El correo electrónico es requerido';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'El formato del correo electrónico no es válido';
        } elseif (strlen($email) > 100) {
            $errors[] = 'El correo electrónico es demasiado largo';
        }

        // Validar contraseña
        if (empty($password)) {
            $errors[] = 'La contraseña es requerida';
        } elseif (strlen($password) < 8) {
            $errors[] = 'La contraseña debe tener al menos 8 caracteres';
        } elseif (strlen($password) > 50) {
            $errors[] = 'La contraseña es demasiado larga';
        } elseif (!preg_match('/(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/', $password)) {
            $errors[] = 'La contraseña debe contener al menos una mayúscula, una minúscula y un número';
        }

        // Validar confirmación de contraseña
        if ($password !== $cpass) {
            $errors[] = 'Las contraseñas no coinciden';
        }

        // Validar dirección
        if (empty($adress)) {
            $errors[] = 'La dirección es requerida';
        } elseif (strlen($adress) < 10) {
            $errors[] = 'La dirección debe tener al menos 10 caracteres';
        } elseif (strlen($adress) > 200) {
            $errors[] = 'La dirección es demasiado larga';
        }

        // Validar teléfono
        if (empty($phone)) {
            $errors[] = 'El teléfono es requerido';
        } elseif (!preg_match('/^\d{7,15}$/', $phone)) {
            $errors[] = 'El teléfono debe tener entre 7 y 15 dígitos';
        }

        // Verificar si el email ya existe
        if (empty($errors)) {
            $existingUser = $userModel->where('email', $email)->first();
            if ($existingUser) {
                $errors[] = 'Ya existe una cuenta con este correo electrónico';
            }
        }

        // Verificar si el username ya existe
        if (empty($errors)) {
            $existingUsername = $userModel->where('username', $username)->first();
            if ($existingUsername) {
                $errors[] = 'Ya existe una cuenta con este nombre de usuario';
            }
        }

        // Si hay errores, redirigir de vuelta con los errores
        if (!empty($errors)) {
            return redirect()->back()
                ->with('errors', $errors)
                ->withInput();
        }

        // Si no hay errores, crear el usuario
        $data = [
            'username' => $username,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'adress' => $adress,
            'phone' => $phone,
            'role' => 'user', // Rol por defecto
            'created_at' => date('Y-m-d H:i:s')
        ];

        try {
            $userModel->save($data);
            
            // Obtener el ID del usuario recién creado
            $newUserId = $userModel->getInsertID();
            
            // Crear notificaciones de bienvenida para el nuevo usuario
            if ($newUserId) {
                $this->createWelcomeNotifications($newUserId);
            }
            
            // Enviar email de bienvenida
            $emailService = new EmailService();
            $emailSent = $emailService->sendWelcomeEmail($email, $username, 'user');
            
            if (!$emailSent) {
                log_message('warning', 'No se pudo enviar el email de bienvenida a: ' . $email);
            }
            
            return redirect()->to('/login')->with('success', 'Usuario registrado correctamente, ya puedes iniciar sesión.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al crear la cuenta. Por favor, intenta de nuevo.')
                ->withInput();
        }
    }

    public function registroTiendaGuardar()
    {
        // Validar los datos del formulario de tienda
        $tiendaModel = new TiendaModel();
        $userModel = new UserModel();
        $tienda_nombre = trim($this->request->getPost('tienda_nombre'));
        $propietario_nombre = trim($this->request->getPost('propietario_nombre'));
        $email = trim($this->request->getPost('email'));
        $password = $this->request->getPost('password');
        $cpass = $this->request->getPost('cpass');
        $direccion = trim($this->request->getPost('direccion'));
        $telefono = trim($this->request->getPost('telefono'));
        $categoria = trim($this->request->getPost('categoria'));
        $horario = trim($this->request->getPost('horario'));

        // Validaciones del lado del servidor
        $errors = [];

        // Validar nombre de tienda
        if (empty($tienda_nombre)) {
            $errors[] = 'El nombre de la tienda es requerido';
        } elseif (strlen($tienda_nombre) < 3) {
            $errors[] = 'El nombre de la tienda debe tener al menos 3 caracteres';
        } elseif (strlen($tienda_nombre) > 100) {
            $errors[] = 'El nombre de la tienda no puede tener más de 100 caracteres';
        }

        // Validar nombre del propietario
        if (empty($propietario_nombre)) {
            $errors[] = 'El nombre del propietario es requerido';
        } elseif (strlen($propietario_nombre) < 3) {
            $errors[] = 'El nombre del propietario debe tener al menos 3 caracteres';
        } elseif (strlen($propietario_nombre) > 50) {
            $errors[] = 'El nombre del propietario no puede tener más de 50 caracteres';
        } elseif (!preg_match('/^[a-zA-Z\s]+$/', $propietario_nombre)) {
            $errors[] = 'El nombre del propietario solo puede contener letras y espacios';
        }

        // Validar email
        if (empty($email)) {
            $errors[] = 'El correo electrónico es requerido';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'El formato del correo electrónico no es válido';
        } elseif (strlen($email) > 100) {
            $errors[] = 'El correo electrónico no puede tener más de 100 caracteres';
        } else {
            // Verificar si el email ya existe en usuarios o tiendas
            $existingUser = $userModel->where('email', $email)->first();
            $existingTienda = $tiendaModel->where('email', $email)->first();
            if ($existingUser || $existingTienda) {
                $errors[] = 'Este correo electrónico ya está registrado';
            }
        }

        // Validar contraseña
        if (empty($password)) {
            $errors[] = 'La contraseña es requerida';
        } elseif (strlen($password) < 8) {
            $errors[] = 'La contraseña debe tener al menos 8 caracteres';
        } elseif (strlen($password) > 50) {
            $errors[] = 'La contraseña no puede tener más de 50 caracteres';
        } elseif (!preg_match('/(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/', $password)) {
            $errors[] = 'La contraseña debe contener al menos una mayúscula, una minúscula y un número';
        }

        // Validar confirmación de contraseña
        if (empty($cpass)) {
            $errors[] = 'La confirmación de contraseña es requerida';
        } elseif ($password !== $cpass) {
            $errors[] = 'Las contraseñas no coinciden';
        }

        // Validar dirección
        if (empty($direccion)) {
            $errors[] = 'La dirección es requerida';
        } elseif (strlen($direccion) < 10) {
            $errors[] = 'La dirección debe tener al menos 10 caracteres';
        } elseif (strlen($direccion) > 200) {
            $errors[] = 'La dirección no puede tener más de 200 caracteres';
        }

        // Validar teléfono
        if (empty($telefono)) {
            $errors[] = 'El teléfono es requerido';
        } elseif (!preg_match('/^\d{7,15}$/', $telefono)) {
            $errors[] = 'El teléfono debe tener entre 7 y 15 dígitos';
        }

        // Validar categoría
        if (empty($categoria)) {
            $errors[] = 'La categoría es requerida';
        } elseif (strlen($categoria) < 3) {
            $errors[] = 'La categoría debe tener al menos 3 caracteres';
        } elseif (strlen($categoria) > 50) {
            $errors[] = 'La categoría no puede tener más de 50 caracteres';
        }

        // Validar horario
        if (empty($horario)) {
            $errors[] = 'El horario es requerido';
        } elseif (strlen($horario) < 5) {
            $errors[] = 'El horario debe tener al menos 5 caracteres';
        } elseif (strlen($horario) > 50) {
            $errors[] = 'El horario no puede tener más de 50 caracteres';
        }

        // Si hay errores, redirigir de vuelta con los errores
        if (!empty($errors)) {
            return redirect()->back()
                ->with('errors', $errors)
                ->withInput();
        }

        // Si no hay errores, crear la tienda
        $data = [
            'tienda_nombre' => $tienda_nombre,
            'propietario_nombre' => $propietario_nombre,
            'email' => $email,
            'password' => $password, // El modelo se encarga del hash
            'direccion' => $direccion,
            'telefono' => $telefono,
            'categoria' => $categoria,
            'horario' => $horario
        ];

        try {
            $tiendaModel->createTienda($data);
            
            // Obtener el ID de la tienda recién creada
            $newTiendaId = $tiendaModel->getInsertID();
            
            // Crear notificación para el admin sobre la nueva tienda
            if ($newTiendaId) {
                $adminNotificationModel = new \App\Models\AdminNotificationModel();
                $adminNotificationModel->createStoreValidationNotification($newTiendaId, $tienda_nombre);
            }
            
            // NO enviar email de bienvenida aquí - se enviará cuando el admin apruebe la tienda
            
            return redirect()->to('/tienda/pendiente')->with('success', '¡Tienda registrada exitosamente! Tu cuenta está pendiente de aprobación por parte de nuestros administradores.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al crear la cuenta de tienda. Por favor, intenta de nuevo.')
                ->withInput();
        }
    }

    public function login()
    {
        // Mostrar la vista de inicio de sesión con mensajes flash
        return view('Perfil/login', [
            'success' => session()->getFlashdata('success'),
            'error' => session()->getFlashdata('error')
        ]);
        
    }

    public function loginValidar()
    {
        // Validar los datos del formulario de inicio de sesión
        $userModel = new UserModel();
        $tiendaModel = new TiendaModel();
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // Intentar login como usuario normal
        $userData = $userModel->where('email', $email)->first();
        if ($userData && password_verify($password, $userData['password'])) {
            // Iniciar sesión y redirigir según el rol
            session()->set([
                'id' => $userData['id'],
                'username' => $userData['username'],
                'email' => $userData['email'],
                'adress' => $userData['adress'],
                'phone' => $userData['phone'],
                'role' => $userData['role'],
                'isLoggedIn' => true,
                'logged_in' => true
            ]);
            if (($userData['role'] ?? 'user') === 'admin') {
                return redirect()->to('/admin')->with('success', 'Inicio de sesión exitoso como administrador.');
            }
            return redirect()->to('/quemas')->with('success', 'Inicio de sesión exitoso.');
        }

        // Intentar login como tienda
        $tiendaData = $tiendaModel->validateCredentials($email, $password);
        if ($tiendaData) {
            // Verificar si la tienda está activa
            if ($tiendaData['estado'] !== 'activo') {
                $mensaje = $tiendaData['estado'] === 'pendiente' 
                    ? 'Tu cuenta de tienda está pendiente de aprobación. Nuestro equipo la revisará en las próximas 24-48 horas.'
                    : 'Tu cuenta de tienda está inactiva. Contacta con soporte para más información.';
                return redirect()->back()->with('error', $mensaje)->withInput();
            }
            
            // Iniciar sesión y redirigir a la tienda
            session()->set([
                'id' => $tiendaData['id'],
                'username' => $tiendaData['tienda_nombre'],
                'email' => $tiendaData['email'],
                'adress' => $tiendaData['direccion'],
                'phone' => $tiendaData['telefono'],
                'role' => 'tienda',
                'tienda_nombre' => $tiendaData['tienda_nombre'],
                'propietario_nombre' => $tiendaData['propietario_nombre'],
                'categoria' => $tiendaData['categoria'],
                'horario' => $tiendaData['horario'],
                'estado' => $tiendaData['estado'],
                'isLoggedIn' => true,
                'logged_in' => true
            ]);
            return redirect()->to('/tienda/dashboard')->with('success', 'Inicio de sesión exitoso como tienda.');
        }
        
        return redirect()->back()->with('error', 'Credenciales incorrectas.')->withInput();
    }

    public function logout()
    {
        // Cerrar sesión y redirigir al usuario
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Sesión cerrada correctamente.');
    }


    public function editProfile()
    {
        // Verificar sesión
        if (!session()->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Debes iniciar sesión primero.');
        }

        // Obtener datos del usuario
        $userModel = new UserModel();
        $user = $userModel->find(session()->get('id'));

        // Mostrar vista de edición
        return view('Perfil/edit_profile', ['user' => $user]);
    }

    public function updateProfile()
    {
        // Verificar sesión
        if (!session()->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Debes iniciar sesión primero.');
        }

        // Validaciones
        $rules = [
            'username' => 'required|min_length[3]|max_length[20]',
            'email' => 'required|valid_email',
            'adress' => 'permit_empty|max_length[255]',
            'phone' => 'permit_empty|max_length[20]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Verificar unicidad de username y email
        $userModel = new UserModel();
        $userId = session()->get('id');
        $username = $this->request->getPost('username');
        $email = $this->request->getPost('email');

        // Verificar si el username ya existe (para otro usuario)
        $existingUsername = $userModel->where('username', $username)
                                     ->where('id !=', $userId)
                                     ->first();
        if ($existingUsername) {
            return redirect()->back()->withInput()->with('error', 'El nombre de usuario ya está en uso.');
        }

        // Verificar si el email ya existe (para otro usuario)
        $existingEmail = $userModel->where('email', $email)
                                  ->where('id !=', $userId)
                                  ->first();
        if ($existingEmail) {
            return redirect()->back()->withInput()->with('error', 'El correo electrónico ya está en uso.');
        }

        // Obtener datos actuales del usuario para comparar cambios
        $currentUser = $userModel->find($userId);
        $notificationModel = new NotificationModel();
        $changesDetected = false;

        // Preparar datos para actualizar
        $data = [
            'username' => $username,
            'email' => $email,
            'adress' => $this->request->getPost('adress'),
            'phone' => $this->request->getPost('phone')
        ];

        // Detectar cambios específicos y crear notificaciones
        if ($currentUser['username'] !== $username) {
            $notificationModel->createNotification(
                $userId,
                'Nombre de usuario actualizado',
                "Has cambiado tu nombre de usuario de '{$currentUser['username']}' a '{$username}'.",
                'info',
                base_url('user/editProfile'),
                'Ver perfil'
            );
            $changesDetected = true;
        }

        if ($currentUser['email'] !== $email) {
            $notificationModel->createNotification(
                $userId,
                'Correo electrónico actualizado',
                "Has actualizado tu correo electrónico a '{$email}'.",
                'info',
                base_url('user/editProfile'),
                'Ver perfil'
            );
            $changesDetected = true;
        }

        if ($currentUser['adress'] !== $data['adress']) {
            $notificationModel->createNotification(
                $userId,
                'Dirección actualizada',
                'Has actualizado tu dirección de entrega.',
                'info',
                base_url('user/editProfile'),
                'Ver perfil'
            );
            $changesDetected = true;
        }

        if ($currentUser['phone'] !== $data['phone']) {
            $notificationModel->createNotification(
                $userId,
                'Teléfono actualizado',
                'Has actualizado tu número de teléfono.',
                'info',
                base_url('user/editProfile'),
                'Ver perfil'
            );
            $changesDetected = true;
        }

        // Manejar cambio de contraseña si se proporcionó
        $newPassword = $this->request->getPost('new_password');
        if (!empty($newPassword)) {
            $data['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
            
            // Crear notificación de cambio de contraseña
            $notificationModel->createPasswordChangeNotification($userId);
            $changesDetected = true;
        }

        // Actualizar en la base de datos
        $userModel->update($userId, $data);

        // Actualizar datos en la sesión
        session()->set([
            'username' => $username,
            'email' => $email,
            'adress' => $data['adress'],
            'phone' => $data['phone']
        ]);

        return redirect()->to('/user/editProfile')->with('success', 'Perfil actualizado correctamente.');
    }

    // Historial de pedidos (JSON)
    public function orders()
    {
        if (!session()->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'No autorizado']);
        }

        $userId = (int) session()->get('id');
        $orderModel = new OrderModel();
        $orders = $orderModel->getOrdersByUser($userId, 20);

        // Adjuntar items por pedido y calcular total con envío (igual que en invoice)
        foreach ($orders as &$order) {
            $order['items'] = $orderModel->getOrderProducts((int)$order['id']);
            
            // Calcular costo de envío (aleatorio pero consistente basado en el ID de la orden)
            $deliveryMethod = $order['delivery_method'] ?? 'delivery';
            $shippingCost = 0;
            if ($deliveryMethod === 'delivery') {
                mt_srand((int) $order['id']);
                $shippingCost = mt_rand(0, 10000);
                mt_srand(); // Restaurar semilla aleatoria
            }
            
            // Calcular total con envío (igual que en la factura)
            $order['total_with_shipping'] = (float) $order['total'] + $shippingCost;
            // Mantener el total original para compatibilidad, pero usar total_with_shipping en el frontend
        }

        return $this->response->setJSON(['orders' => $orders]);
    }

    // MÉTODOS DE RECUPERACIÓN DE CONTRASEÑA
    public function forgotPassword()
    {
        return view('Perfil/forgot_password', [
            'success' => session()->getFlashdata('success'),
            'error' => session()->getFlashdata('error')
        ]);
    }

    public function processForgotPassword()
    {
        $validation = Services::validation();
        $validation->setRule('email', 'Email', 'required|valid_email');

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $userModel = new UserModel();
        $email = $this->request->getPost('email');
        $user = $userModel->checkEmail($email);

        if ($user) {
            // Generar token único
            $token = bin2hex(random_bytes(32));
            
            // Guardar token en la tabla separada
            $passwordResetModel = new PasswordResetModel();
            $passwordResetModel->saveResetToken($user['id'], $token);
            
            // Enviar email
            $this->sendResetEmail($email, $token);
            
            session()->setFlashdata('success', 'Se ha enviado un enlace de recuperación a tu email.');
            return redirect()->to('/user/forgotPassword');
        } else {
            session()->setFlashdata('error', 'El email no existe en nuestro sistema.');
            return redirect()->to('/user/forgotPassword');
        }
    }

    private function sendResetEmail($email, $token)
    {
        $emailService = Services::email();
        
        $resetLink = base_url("user/resetPassword/{$token}");
        
        $emailService->setFrom('no-reply@tudominio.com', 'Sistema de Recuperación');
        $emailService->setTo($email);
        $emailService->setSubject('Recuperación de Contraseña');
        
        $message = view('Emails/reset_password', [
            'reset_link' => $resetLink
        ]);
        
        $emailService->setMessage($message);
        
        return $emailService->send();
    }


    // ===== SISTEMA DE NOTIFICACIONES =====

    // Obtener notificaciones del usuario
    public function notifications()
    {
        if (!session()->get('logged_in')) {
            return $this->response->setJSON(['error' => 'No autorizado'])->setStatusCode(401);
        }

        $userId = session()->get('id');
        $offset = (int) $this->request->getGet('offset') ?? 0;
        $limit = (int) $this->request->getGet('limit') ?? 10;
        $showAll = $this->request->getGet('show_all') === 'true'; // Parámetro opcional para mostrar todas

        $notificationModel = new NotificationModel();
        
        // Por defecto, solo mostrar notificaciones no leídas
        if ($showAll) {
            $notifications = $notificationModel->getUserNotifications($userId, $limit, $offset);
        } else {
            // Solo notificaciones no leídas
            $notifications = $notificationModel->where('user_id', $userId)
                                              ->where('is_read', 0)
                                              ->orderBy('created_at', 'DESC')
                                              ->limit($limit, $offset)
                                              ->findAll();
        }
        
        $unreadCount = $notificationModel->countUnread($userId);
        
        // Verificar si hay más notificaciones
        $hasMore = count($notifications) === $limit;

        return $this->response->setJSON([
            'notifications' => $notifications,
            'unread_count' => $unreadCount,
            'has_more' => $hasMore
        ]);
    }

    // Marcar notificación como leída
    public function markNotificationAsRead($notificationId)
    {
        if (!session()->get('logged_in')) {
            return $this->response->setJSON(['error' => 'No autorizado'])->setStatusCode(401);
        }

        $userId = session()->get('id');
        $notificationModel = new NotificationModel();
        
        $success = $notificationModel->markAsRead($notificationId, $userId);
        
        if ($success) {
            // Obtener el nuevo contador de no leídas
            $unreadCount = $notificationModel->getUnreadCount($userId);
            
            return $this->response->setJSON([
                'success' => true,
                'unread_count' => $unreadCount
            ]);
        } else {
            return $this->response->setJSON(['error' => 'No se pudo marcar como leída'])->setStatusCode(400);
        }
    }

    // Marcar todas las notificaciones como leídas
    public function markAllNotificationsAsRead()
    {
        if (!session()->get('logged_in')) {
            return $this->response->setJSON(['error' => 'No autorizado'])->setStatusCode(401);
        }

        $userId = session()->get('id');
        $notificationModel = new NotificationModel();
        
        $success = $notificationModel->markAllAsRead($userId);
        
        if ($success) {
            return $this->response->setJSON(['success' => true]);
        } else {
            return $this->response->setJSON(['error' => 'No se pudieron marcar como leídas'])->setStatusCode(400);
        }
    }

    // Crear notificación de prueba (para testing)
    public function createTestNotification()
    {
        if (!session()->get('logged_in')) {
            return $this->response->setJSON(['error' => 'No autorizado'])->setStatusCode(401);
        }

        $userId = session()->get('id');
        $notificationModel = new NotificationModel();
        
        $types = ['info', 'success', 'warning', 'error'];
        $type = $types[array_rand($types)];
        
        $notifications = [
            'info' => [
                'title' => 'Bienvenido a MenuHub',
                'message' => 'Has iniciado sesión exitosamente. ¡Explora nuestros productos!',
                'action_url' => base_url('productos'),
                'action_text' => 'Ver productos'
            ],
            'success' => [
                'title' => 'Producto agregado al carrito',
                'message' => 'Has agregado "Pizza Margherita" a tu carrito de compras.',
                'action_url' => base_url('carrito'),
                'action_text' => 'Ver carrito'
            ],
            'warning' => [
                'title' => 'Contraseña actualizada',
                'message' => 'Has cambiado tu contraseña exitosamente. Si no fuiste tú, contacta soporte.',
                'action_url' => base_url('user/editProfile'),
                'action_text' => 'Ver perfil'
            ],
            'error' => [
                'title' => 'Error en el pedido',
                'message' => 'Hubo un problema procesando tu pedido. Por favor, inténtalo de nuevo.',
                'action_url' => base_url('carrito'),
                'action_text' => 'Reintentar'
            ]
        ];

        $notification = $notifications[$type];
        
        $notificationId = $notificationModel->createNotification(
            $userId,
            $notification['title'],
            $notification['message'],
            $type,
            $notification['action_url'],
            $notification['action_text']
        );

        if ($notificationId) {
            return $this->response->setJSON(['success' => true, 'notification_id' => $notificationId]);
        } else {
            return $this->response->setJSON(['error' => 'No se pudo crear la notificación'])->setStatusCode(500);
        }
    }

    // Crear notificaciones de bienvenida para un nuevo usuario
    private function createWelcomeNotifications($userId)
    {
        $notificationModel = new NotificationModel();
        
        $welcomeNotifications = [
            [
                'user_id' => $userId,
                'title' => '¡Bienvenido a MenuHub!',
                'message' => 'Has creado tu cuenta exitosamente. ¡Explora nuestros productos y encuentra tu comida favorita!',
                'type' => 'success',
                'action_url' => base_url('productos'),
                'action_text' => 'Ver productos',
                'is_read' => 0,
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'user_id' => $userId,
                'title' => 'Completa tu perfil',
                'message' => 'Asegúrate de completar toda la información de tu perfil para una mejor experiencia.',
                'type' => 'info',
                'action_url' => base_url('user/editProfile'),
                'action_text' => 'Completar perfil',
                'is_read' => 0,
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'user_id' => $userId,
                'title' => 'Descubre nuestras tiendas',
                'message' => 'Explora las diferentes tiendas disponibles y encuentra la comida que más te guste.',
                'type' => 'info',
                'action_url' => base_url('productos'),
                'action_text' => 'Explorar tiendas',
                'is_read' => 0,
                'created_at' => date('Y-m-d H:i:s')
            ]
        ];
        
        foreach ($welcomeNotifications as $notification) {
            $notificationModel->insert($notification);
        }
    }

    /**
     * Autenticación con Google
     */
    public function googleAuth()
    {
        // Agregar headers para permitir comunicación con Google OAuth
        $this->response->setHeader('Cross-Origin-Opener-Policy', 'same-origin-allow-popups');
        $this->response->setHeader('Cross-Origin-Embedder-Policy', 'unsafe-none');
        $this->response->setHeader('Access-Control-Allow-Origin', '*');
        $this->response->setHeader('Access-Control-Allow-Methods', 'POST, OPTIONS');
        $this->response->setHeader('Access-Control-Allow-Headers', 'Content-Type');

        try {
        $token = $this->request->getPost('token');
        $userType = $this->request->getPost('user_type') ?? 'user';

        if (!$token) {
                return $this->response->setJSON(['success' => false, 'error' => 'Token de Google requerido']);
        }

        $googleAuthService = new GoogleAuthService();
        $googleData = $googleAuthService->getGoogleUserData($token);

        if (!$googleData) {
                log_message('error', 'Token de Google inválido o no se pudo decodificar');
                return $this->response->setJSON(['success' => false, 'error' => 'Token de Google inválido']);
        }

            // Verificar si es un usuario nuevo antes de autenticar
            $userModel = new UserModel();
            $existingByGoogle = $userModel->getUserByGoogleId($googleData['id']);
            $existingByEmail = $userModel->checkEmail($googleData['email']);
            $isNewUser = !$existingByGoogle && !$existingByEmail;

        $user = $googleAuthService->authenticateWithGoogle($googleData, $userType);

        if (!$user) {
                log_message('error', 'Error al autenticar usuario con Google. Datos: ' . json_encode($googleData));
                return $this->response->setJSON(['success' => false, 'error' => 'Error al autenticar con Google']);
            }

            // Verificar si el usuario necesita completar su perfil (dirección o teléfono vacíos)
            $needsProfileCompletion = false;
            if ($userType === 'user') {
                $needsProfileCompletion = empty($user['adress']) || empty($user['phone']);
        }

        // Configurar sesión según el tipo de usuario
        if ($userType === 'user') {
            session()->set([
                'id' => $user['id'],
                'username' => $user['username'],
                'email' => $user['email'],
                'adress' => $user['adress'],
                'phone' => $user['phone'],
                'role' => $user['role'],
                'avatar' => $user['avatar'],
                'isLoggedIn' => true,
                'logged_in' => true
            ]);
            $redirectUrl = ($user['role'] ?? 'user') === 'admin' ? '/admin' : '/quemas';
        } else {
            // Verificar si la tienda está activa
            if ($user['estado'] !== 'activo') {
                $mensaje = $user['estado'] === 'pendiente' 
                    ? 'Tu cuenta de tienda está pendiente de aprobación.'
                    : 'Tu cuenta de tienda está inactiva.';
                return $this->response->setJSON(['error' => $mensaje]);
            }

            session()->set([
                'id' => $user['id'],
                'username' => $user['tienda_nombre'],
                'email' => $user['email'],
                'adress' => $user['direccion'],
                'phone' => $user['telefono'],
                'role' => 'tienda',
                'tienda_nombre' => $user['tienda_nombre'],
                'propietario_nombre' => $user['propietario_nombre'],
                'categoria' => $user['categoria'],
                'horario' => $user['horario'],
                'estado' => $user['estado'],
                'avatar' => $user['avatar'],
                'isLoggedIn' => true,
                'logged_in' => true
            ]);
            $redirectUrl = '/tienda/dashboard';
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Autenticación exitosa',
                    'redirect' => $redirectUrl,
                    'showProfileWarning' => $needsProfileCompletion || $isNewUser
        ]);
            } catch (\Exception $e) {
                log_message('error', 'Excepción en googleAuth: ' . $e->getMessage());
                return $this->response->setJSON(['success' => false, 'error' => 'Error del servidor: ' . $e->getMessage()]);
            }
    }

    /**
     * Autenticación con Google usando access_token (GIS Token Client)
     */
    public function googleAuthOAuth()
    {
        // Agregar headers para permitir comunicación con Google OAuth
        $this->response->setHeader('Cross-Origin-Opener-Policy', 'same-origin-allow-popups');
        $this->response->setHeader('Cross-Origin-Embedder-Policy', 'unsafe-none');
        $this->response->setHeader('Access-Control-Allow-Origin', '*');
        $this->response->setHeader('Access-Control-Allow-Methods', 'POST, OPTIONS');
        $this->response->setHeader('Access-Control-Allow-Headers', 'Content-Type');

        try {
        $accessToken = $this->request->getPost('access_token');
        $userType = $this->request->getPost('user_type') ?? 'user';

        if (!$accessToken) {
                return $this->response->setJSON(['success' => false, 'error' => 'Access token requerido']);
        }

            $client = \Config\Services::curlrequest();
            $response = $client->get('https://www.googleapis.com/oauth2/v3/userinfo', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                ],
                'http_errors' => false,
                'timeout' => 5,
            ]);

            $status = $response->getStatusCode();
            if ($status !== 200) {
                return $this->response->setJSON(['error' => 'No se pudo obtener el perfil de Google (' . $status . ')']);
            }

            $data = json_decode($response->getBody(), true);
            if (!$data || empty($data['sub'])) {
                return $this->response->setJSON(['error' => 'Perfil de Google inválido']);
            }

            $googleData = [
                'id' => $data['sub'],
                'name' => $data['name'] ?? ($data['email'] ?? 'Usuario Google'),
                'email' => $data['email'] ?? null,
                'picture' => $data['picture'] ?? null,
                'email_verified' => $data['email_verified'] ?? false,
            ];

            // Verificar si es un usuario nuevo antes de autenticar
            $userModel = new \App\Models\UserModel();
            $existingByGoogle = $userModel->getUserByGoogleId($googleData['id']);
            $existingByEmail = $userModel->checkEmail($googleData['email']);
            $isNewUser = !$existingByGoogle && !$existingByEmail;

            $googleAuthService = new GoogleAuthService();
            $user = $googleAuthService->authenticateWithGoogle($googleData, $userType);

            if (!$user) {
                log_message('error', 'Error al autenticar usuario con Google OAuth. Datos: ' . json_encode($googleData));
                return $this->response->setJSON(['success' => false, 'error' => 'Error al autenticar con Google']);
            }

            // Verificar si el usuario necesita completar su perfil (dirección o teléfono vacíos)
            $needsProfileCompletion = false;
            if ($userType === 'user') {
                $needsProfileCompletion = empty($user['adress']) || empty($user['phone']);
            }

            if ($userType === 'user') {
                session()->set([
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'email' => $user['email'],
                    'adress' => $user['adress'],
                    'phone' => $user['phone'],
                    'role' => $user['role'],
                    'avatar' => $user['avatar'],
                    'isLoggedIn' => true,
                    'logged_in' => true
                ]);
                $redirectUrl = ($user['role'] ?? 'user') === 'admin' ? '/admin' : '/quemas';
            } else {
                if ($user['estado'] !== 'activo') {
                    $mensaje = $user['estado'] === 'pendiente' 
                        ? 'Tu cuenta de tienda está pendiente de aprobación.'
                        : 'Tu cuenta de tienda está inactiva.';
                    return $this->response->setJSON(['success' => false, 'error' => $mensaje]);
                }

                session()->set([
                    'id' => $user['id'],
                    'username' => $user['tienda_nombre'],
                    'email' => $user['email'],
                    'adress' => $user['direccion'],
                    'phone' => $user['telefono'],
                    'role' => 'tienda',
                    'tienda_nombre' => $user['tienda_nombre'],
                    'propietario_nombre' => $user['propietario_nombre'],
                    'categoria' => $user['categoria'],
                    'horario' => $user['horario'],
                    'estado' => $user['estado'],
                    'avatar' => $user['avatar'],
                    'isLoggedIn' => true,
                    'logged_in' => true
                ]);
                $redirectUrl = '/tienda/dashboard';
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Autenticación exitosa',
                'redirect' => $redirectUrl,
                'showProfileWarning' => ($userType === 'user') ? ($needsProfileCompletion || $isNewUser) : false
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Excepción en googleAuthOAuth: ' . $e->getMessage() . ' - ' . $e->getTraceAsString());
            return $this->response->setJSON(['success' => false, 'error' => 'Error del servidor: ' . $e->getMessage()]);
        }
    }

    /**
     * Solicitar recuperación de contraseña
     */
    public function requestPasswordReset()
    {
        $email = $this->request->getPost('email');
        $userType = $this->request->getPost('user_type') ?? 'user';

        if (!$email) {
            return $this->response->setJSON(['error' => 'Email requerido']);
        }

        // Verificar si el email existe
        if ($userType === 'user') {
            $userModel = new UserModel();
            $user = $userModel->checkEmail($email);
        } else {
            $tiendaModel = new TiendaModel();
            $user = $tiendaModel->where('email', $email)->first();
        }

        if (!$user) {
            return $this->response->setJSON(['error' => 'No se encontró una cuenta con este email']);
        }

        // Crear token de recuperación
        $tokenModel = new PasswordResetTokenModel();
        $token = $tokenModel->createResetToken($email, $userType);

        if (!$token) {
            return $this->response->setJSON(['error' => 'Error al generar token de recuperación']);
        }

        // Enviar email
        $emailService = new EmailService();
        $emailSent = $emailService->sendPasswordResetEmail($email, $token, $userType);

        if ($emailSent) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Se ha enviado un email con las instrucciones para recuperar tu contraseña'
            ]);
        } else {
            return $this->response->setJSON(['error' => 'Error al enviar el email']);
        }
    }

    /**
     * Mostrar formulario de recuperación de contraseña
     */
    public function resetPassword()
    {
        $token = $this->request->getGet('token');
        $email = $this->request->getGet('email');
        $userType = $this->request->getGet('type') ?? 'user';

        if (!$token || !$email) {
            return redirect()->to('/login')->with('error', 'Enlace de recuperación inválido');
        }

        // Validar token
        $tokenModel = new PasswordResetTokenModel();
        $tokenData = $tokenModel->validateToken($token, $email);

        if (!$tokenData) {
            return redirect()->to('/login')->with('error', 'Enlace de recuperación expirado o inválido');
        }

        return view('Perfil/reset_password', [
            'token' => $token,
            'email' => $email,
            'user_type' => $userType
        ]);
    }

    /**
     * Procesar nueva contraseña
     */
    public function processPasswordReset()
    {
        $token = $this->request->getPost('token');
        $email = $this->request->getPost('email');
        $userType = $this->request->getPost('user_type');
        $password = $this->request->getPost('password');
        $confirmPassword = $this->request->getPost('confirm_password');

        if (!$token || !$email || !$password) {
            return $this->response->setJSON(['error' => 'Datos requeridos faltantes']);
        }

        if ($password !== $confirmPassword) {
            return $this->response->setJSON(['error' => 'Las contraseñas no coinciden']);
        }

        if (strlen($password) < 6) {
            return $this->response->setJSON(['error' => 'La contraseña debe tener al menos 6 caracteres']);
        }

        // Validar token
        $tokenModel = new PasswordResetTokenModel();
        $tokenData = $tokenModel->validateToken($token, $email);

        if (!$tokenData) {
            return $this->response->setJSON(['error' => 'Token inválido o expirado']);
        }

        // Actualizar contraseña
        if ($userType === 'user') {
            $userModel = new UserModel();
            $user = $userModel->checkEmail($email);
            if ($user) {
                $userModel->updatePassword($user['id'], $password);
            }
        } else {
            $tiendaModel = new TiendaModel();
            $tienda = $tiendaModel->where('email', $email)->first();
            if ($tienda) {
                $tiendaModel->update($tienda['id'], [
                    'password' => password_hash($password, PASSWORD_DEFAULT)
                ]);
            }
        }

        // Marcar token como usado
        $tokenModel->markTokenAsUsed($token);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Contraseña actualizada exitosamente',
            'redirect' => '/login'
        ]);
    }
}