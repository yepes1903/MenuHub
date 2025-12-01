<?php
namespace App\Controllers;

use CodeIgniter\Controller;

class Admin extends Controller{

    protected $userModel;

    public function __construct()
    {
        $this->userModel = new \App\Models\UserModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        if (session('role') !== 'admin') {
            return redirect()->to('/quemas')->with('error', 'Acceso denegado: solo para administradores.');
        }
        
        // Obtener notificaciones del admin
        $adminNotificationModel = new \App\Models\AdminNotificationModel();
        $notifications = $adminNotificationModel->getUnreadNotifications(5);
        $notificationCount = $adminNotificationModel->countUnread();
        
        $users = $this->userModel->findAll();

        // Estadísticas simples para el panel
        $totalUsers = $this->userModel->countAllResults(false);
        $adminsCount = $this->userModel->where('role', 'admin')->countAllResults(false);
        $regularUsersCount = $this->userModel->where('role', 'user')->countAllResults(false);

        $productModel = new \App\Models\ProductModel();
        $totalProducts = $productModel->countAllResults(false);

        $reviewModel = new \App\Models\ReviewModel();
        $totalReviews = $reviewModel->countAllResults(false);

        return view('admin_panel', [
            'users' => $users,
            'stats' => [
                'total_users' => $totalUsers,
                'admins' => $adminsCount,
                'regular_users' => $regularUsersCount,
                'total_products' => $totalProducts,
                'total_reviews' => $totalReviews,
            ],
            'notifications' => $notifications,
            'notificationCount' => $notificationCount
        ]);
    }

    public function dashboard()
    {
        if (session('role') !== 'admin') {
            return redirect()->to('/quemas')->with('error', 'Acceso denegado: solo para administradores.');
        }

        // Obtener notificaciones del admin
        $adminNotificationModel = new \App\Models\AdminNotificationModel();
        $notifications = $adminNotificationModel->getUnreadNotifications(5);
        $notificationCount = $adminNotificationModel->countUnread();

        $userModel = $this->userModel;
        $productModel = new \App\Models\ProductModel();
        $reviewModel = new \App\Models\ReviewModel();
        $orderModel = new \App\Models\OrderModel();
        $tiendaModel = new \App\Models\TiendaModel();

        // Estadísticas generales
        $totalUsers = $userModel->countAllResults(false);
        $adminsCount = $userModel->where('role', 'admin')->countAllResults(false);
        $regularUsersCount = $userModel->where('role', 'user')->countAllResults(false);
        $totalProducts = $productModel->countAllResults(false);
        $totalReviews = $reviewModel->countAllResults(false);
        $totalOrders = method_exists($orderModel, 'countAllResults') ? $orderModel->countAllResults(false) : 0;
        $totalTiendas = method_exists($tiendaModel, 'countAllResults') ? $tiendaModel->countAllResults(false) : 0;

        $stats = [
            'total_users' => $totalUsers,
            'admins' => $adminsCount,
            'regular_users' => $regularUsersCount,
            'total_products' => $totalProducts,
            'total_reviews' => $totalReviews,
            'total_orders' => $totalOrders,
            'total_tiendas' => $totalTiendas,
        ];

        return view('Admin/dashboard', [
            'stats' => $stats,
            'notifications' => $notifications,
            'notificationCount' => $notificationCount,
        ]);
    }

    // Método para actualizar usuario (nuevo)
    public function actualizar_user()
    {
        if (session('role') !== 'admin') {
            return redirect()->to('/quemas')->with('error', 'Acceso denegado.');
        }

        $id = $this->request->getPost('id');
        $user = $this->userModel->find($id);

        if (!$user) {
            return redirect()->back()->with('error', 'Usuario no encontrado');
        }

        // Reglas de validación
        $rules = [
            'username' => 'required|min_length[3]|max_length[20]',
            'email' => 'required|valid_email',
            'adress' => 'permit_empty|max_length[255]',
            'phone' => 'permit_empty|max_length[20]',
            'current_password' => 'permit_empty|min_length[8]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Preparar datos para actualizar
        $data = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'adress' => $this->request->getPost('adress'),
            'phone' => $this->request->getPost('phone')
        ];

        // Actualizar contraseña si se proporcionó
        if ($password = $this->request->getPost('password')) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        if ($this->userModel->update($id, $data)) {
            return redirect()->to('/admin')->with('success', 'Usuario actualizado correctamente');
        } else {
            return redirect()->back()->with('error', 'Error al actualizar el usuario');
        }
    }

    public function eliminarUsuario($id)
    {
        if (session('role') !== 'admin') {
            return redirect()->to('/quemas');
        }
        
        if ($this->userModel->delete($id)) {
            return redirect()->to('/admin')->with('success', 'Usuario eliminado correctamente.');
        } else {
            return redirect()->back()->with('error', 'Error al eliminar el usuario');
        }
    }

    public function cambiarRol($id)
    {
        if (session('role') !== 'admin') {
            return redirect()->to('/quemas');
        }
        
        $nuevoRol = $this->request->getPost('role');
        if (in_array($nuevoRol, ['user', 'admin'])) {
            $this->userModel->update($id, ['role' => $nuevoRol]);
            return redirect()->to('/admin')->with('success', 'Rol actualizado correctamente.');
        }
        
        return redirect()->back()->with('error', 'Rol no válido');
    }

    public function crearUsuario()
    {
        if (session('role') !== 'admin') {
            return redirect()->to('/quemas')->with('error', 'Acceso denegado.');
        }

        // Reglas de validación
        $rules = [
            'username' => 'required|min_length[3]|max_length[20]|is_unique[users.username]|alpha_numeric_punct',
            'email' => 'required|valid_email|is_unique[users.email]|max_length[100]',
            'password' => 'required|min_length[8]|max_length[72]',
            'confirm_password' => 'required|matches[password]',
            'adress' => 'permit_empty|max_length[255]',
            'phone' => 'permit_empty|min_length[10]|max_length[15]|numeric',
            'role' => 'required|in_list[user,admin]'
        ];

        // Mensajes personalizados de validación
        $messages = [
            'username' => [
                'required' => 'El nombre de usuario es obligatorio.',
                'min_length' => 'El nombre de usuario debe tener al menos 3 caracteres.',
                'max_length' => 'El nombre de usuario no puede exceder 20 caracteres.',
                'is_unique' => 'Este nombre de usuario ya está en uso.',
                'alpha_numeric_punct' => 'El nombre de usuario solo puede contener letras, números y algunos caracteres especiales.'
            ],
            'email' => [
                'required' => 'El correo electrónico es obligatorio.',
                'valid_email' => 'Debe ser un correo electrónico válido.',
                'is_unique' => 'Este correo electrónico ya está registrado.',
                'max_length' => 'El correo electrónico no puede exceder 100 caracteres.'
            ],
            'password' => [
                'required' => 'La contraseña es obligatoria.',
                'min_length' => 'La contraseña debe tener al menos 8 caracteres.',
                'max_length' => 'La contraseña no puede exceder 72 caracteres.'
            ],
            'confirm_password' => [
                'required' => 'Debes confirmar la contraseña.',
                'matches' => 'Las contraseñas no coinciden.'
            ],
            'adress' => [
                'max_length' => 'La dirección no puede exceder 255 caracteres.'
            ],
            'phone' => [
                'min_length' => 'El teléfono debe tener al menos 10 dígitos.',
                'max_length' => 'El teléfono no puede exceder 15 dígitos.',
                'numeric' => 'El teléfono debe contener solo números.'
            ],
            'role' => [
                'required' => 'Debes seleccionar un rol.',
                'in_list' => 'El rol seleccionado no es válido.'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Validaciones adicionales
        $username = trim($this->request->getPost('username'));
        $email = trim($this->request->getPost('email'));
        $password = $this->request->getPost('password');
        $confirmPassword = $this->request->getPost('confirm_password');
        
        // Validar que el username no tenga espacios al inicio o al final
        $hasLeadingSpace = strlen($username) > 0 && $username[0] === ' ';
        $hasTrailingSpace = strlen($username) > 0 && $username[strlen($username) - 1] === ' ';
        if ($hasLeadingSpace || $hasTrailingSpace) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'El nombre de usuario no puede tener espacios al inicio o al final.');
        }
        
        // Validar formato de email adicional
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'El formato del correo electrónico no es válido.');
        }
        
        // Validar contraseña: debe tener al menos una mayúscula, una minúscula y un número
        if (strlen($password) < 8) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'La contraseña debe tener al menos 8 caracteres.');
        }
        
        if (strlen($password) > 72) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'La contraseña no puede exceder 72 caracteres.');
        }
        
        // Validar que tenga al menos una mayúscula
        if (!preg_match('/[A-Z]/', $password)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'La contraseña debe contener al menos una letra mayúscula.');
        }
        
        // Validar que tenga al menos una minúscula
        if (!preg_match('/[a-z]/', $password)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'La contraseña debe contener al menos una letra minúscula.');
        }
        
        // Validar que tenga al menos un número
        if (!preg_match('/[0-9]/', $password)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'La contraseña debe contener al menos un número.');
        }
        
        // Validar que las contraseñas coincidan
        if ($password !== $confirmPassword) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Las contraseñas no coinciden.');
        }
        
        // Validar teléfono si se proporciona
        $phone = $this->request->getPost('phone');
        if (!empty($phone)) {
            // Eliminar espacios y caracteres no numéricos para validar
            $phoneDigits = preg_replace('/[^0-9]/', '', $phone);
            
            // Validar que solo contenga números
            if (!preg_match('/^[0-9]+$/', $phone)) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'El teléfono solo puede contener números.');
            }
            
            // Validar longitud (10-15 dígitos)
            $phoneLength = strlen($phoneDigits);
            if ($phoneLength < 10) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'El teléfono debe tener al menos 10 dígitos.');
            }
            
            if ($phoneLength > 15) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'El teléfono no puede exceder 15 dígitos.');
            }
            
            // Guardar solo los dígitos
            $phone = $phoneDigits;
        }

        // Preparar datos para insertar
        $data = [
            'username' => $username,
            'email' => strtolower($email),
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'adress' => !empty($this->request->getPost('adress')) ? trim($this->request->getPost('adress')) : null,
            'phone' => !empty($phone) ? trim($phone) : null,
            'role' => $this->request->getPost('role')
        ];

        // Insertar el nuevo usuario
        if ($this->userModel->insert($data)) {
            // Obtener el ID del usuario recién creado
            $newUserId = $this->userModel->getInsertID();
            
            // Crear notificaciones de bienvenida para el nuevo usuario
            if ($newUserId) {
                $this->createWelcomeNotifications($newUserId);
            }
            
            return redirect()->to('/admin')->with('success', 'Usuario creado correctamente.');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error al crear el usuario. Intente nuevamente.');
        }
    }
    public function productos()
    {
        // Verificar si es admin o tienda
        if (session('role') !== 'admin' && session('role') !== 'tienda') {
            return redirect()->to('/quemas')->with('error', 'Acceso denegado: solo para administradores y tiendas.');
        }

        $productModel = new \App\Models\ProductModel();
        $tiendaModel = new \App\Models\TiendaModel();
        
        // Si es tienda, solo mostrar sus productos
        if (session('role') === 'tienda') {
            $tiendaId = session('id');
            $products = $productModel->findByTienda($tiendaId);
        } else {
            // Si es admin, mostrar todos los productos
            $products = $productModel->findAll();
        }
        
        // Obtener información de tiendas para mostrar en la tabla
        $tiendas = [];
        foreach ($products as $product) {
            if (!empty($product['tienda_id']) && !isset($tiendas[$product['tienda_id']])) {
                $tienda = $tiendaModel->find($product['tienda_id']);
                if ($tienda) {
                    $tiendas[$product['tienda_id']] = $tienda['tienda_nombre'];
                }
            }
        }

        // Estadísticas básicas de productos
        $totalProducts = is_array($products) ? count($products) : 0;
        $withImage = 0;
        $sumPrices = 0.0;
        $byCategory = [];
        $byProvider = [];

        foreach ($products as $p) {
            if (!empty($p['imagen'])) {
                $withImage++;
            }
            $price = isset($p['precio']) ? (float)$p['precio'] : 0.0;
            $sumPrices += $price;

            $cat = $p['categoria'] ?? 'Sin categoría';
            $byCategory[$cat] = ($byCategory[$cat] ?? 0) + 1;

            $prov = $p['proveedor'] ?? 'Sin proveedor';
            $byProvider[$prov] = ($byProvider[$prov] ?? 0) + 1;
        }

        $withoutImage = max(0, $totalProducts - $withImage);
        $avgPrice = $totalProducts > 0 ? round($sumPrices / $totalProducts, 2) : 0.0;

        // Obtener notificaciones del admin (solo si es admin)
        $notifications = [];
        $notificationCount = 0;
        if (session('role') === 'admin') {
            $adminNotificationModel = new \App\Models\AdminNotificationModel();
            $notifications = $adminNotificationModel->getUnreadNotifications(5);
            $notificationCount = $adminNotificationModel->countUnread();
        }

        return view('Admin/Productos', [
            'products' => $products,
            'tiendas' => $tiendas,
            'productStats' => [
                'total' => $totalProducts,
                'with_image' => $withImage,
                'without_image' => $withoutImage,
                'avg_price' => $avgPrice,
                'by_category' => $byCategory,
                'by_provider' => $byProvider,
            ],
            'notifications' => $notifications,
            'notificationCount' => $notificationCount
        ]);
    }

    public function agregarProducto()
    {
        if (session('role') !== 'admin' && session('role') !== 'tienda') {
            return redirect()->to('/quemas')->with('error', 'Acceso denegado.');
        }

        $validation =  \Config\Services::validation();
        $rules = [
            'nombre' => 'required|min_length[2]|max_length[100]',
            'descripcion' => 'required|min_length[10]|max_length[500]',
            'precio' => 'required|decimal|greater_than[0]',
            'categoria' => 'required|max_length[100]',
            'proveedor' => 'required|max_length[100]',
            'stock' => 'required|integer|greater_than_equal_to[0]',
            'stock_minimo' => 'required|integer|greater_than_equal_to[0]',
            'imagen' => 'if_exist|uploaded[imagen]|max_size[imagen,3072]|is_image[imagen]|ext_in[imagen,jpg,jpeg,png,webp]'
        ];

        // Mensajes personalizados de validación
        $messages = [
            'nombre' => [
                'required' => 'El nombre del producto es obligatorio.',
                'min_length' => 'El nombre debe tener al menos 2 caracteres.',
                'max_length' => 'El nombre no puede exceder 100 caracteres.'
            ],
            'descripcion' => [
                'required' => 'La descripción es obligatoria.',
                'min_length' => 'La descripción debe tener al menos 10 caracteres.',
                'max_length' => 'La descripción no puede exceder 500 caracteres.'
            ],
            'precio' => [
                'required' => 'El precio es obligatorio.',
                'decimal' => 'El precio debe ser un número decimal válido.',
                'greater_than' => 'El precio debe ser mayor a 0.'
            ],
            'categoria' => [
                'required' => 'Debes seleccionar una categoría.',
                'max_length' => 'La categoría no puede exceder 100 caracteres.'
            ],
            'proveedor' => [
                'required' => 'Debes seleccionar un proveedor.',
                'max_length' => 'El proveedor no puede exceder 100 caracteres.'
            ],
            'stock' => [
                'required' => 'El stock disponible es obligatorio.',
                'integer' => 'El stock debe ser un número entero.',
                'greater_than_equal_to' => 'El stock no puede ser negativo.'
            ],
            'stock_minimo' => [
                'required' => 'El stock mínimo es obligatorio.',
                'integer' => 'El stock mínimo debe ser un número entero.',
                'greater_than_equal_to' => 'El stock mínimo no puede ser negativo.'
            ],
            'imagen' => [
                'uploaded' => 'Error al subir la imagen.',
                'max_size' => 'La imagen no debe superar 3 MB.',
                'is_image' => 'El archivo debe ser una imagen válida.',
                'ext_in' => 'La imagen debe ser JPG, JPEG, PNG o WEBP.'
            ]
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Validaciones adicionales
        $stock = (int)$this->request->getPost('stock');
        $stockMinimo = (int)$this->request->getPost('stock_minimo');
        $precio = (float)$this->request->getPost('precio');
        
        // Validar que el stock disponible no sea mayor que el stock máximo (stock_minimo)
        if ($stock > $stockMinimo) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'El stock disponible no puede ser mayor que el stock máximo.');
        }
        
        // Validar precio positivo
        if ($precio <= 0) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'El precio debe ser mayor a 0.');
        }

        // Validar y procesar imagen
        $img = $this->request->getFile('imagen');
        $imgName = null;
        if ($img && $img->isValid() && !$img->hasMoved()) {
            // Validar tamaño máximo (3MB)
            if ($img->getSize() > 3 * 1024 * 1024) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'La imagen no debe superar 3 MB.');
            }
            
            // Validar tipo de archivo
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
            if (!in_array($img->getClientMimeType(), $allowedTypes)) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'El formato de imagen no es válido. Use JPG, PNG o WEBP.');
            }
            
            $imgName = $img->getRandomName();
            if (!$img->move(ROOTPATH . 'public/uploads', $imgName)) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Error al guardar la imagen. Intente nuevamente.');
            }
        }

        $productModel = new \App\Models\ProductModel();
        
        // Determinar estado del stock
        $estadoStock = 'disponible';
        if ($stock == 0) {
            $estadoStock = 'agotado';
        } elseif ($stock <= $stockMinimo) {
            $estadoStock = 'bajo_stock';
        }
        
        $data = [
            'nombre' => trim($this->request->getPost('nombre')),
            'descripcion' => trim($this->request->getPost('descripcion')),
            'precio' => $precio,
            'categoria' => trim($this->request->getPost('categoria')),
            'proveedor' => trim($this->request->getPost('proveedor')),
            'imagen' => $imgName,
            'stock' => $stock,
            'stock_minimo' => $stockMinimo,
            'estado_stock' => $estadoStock
        ];
        
        // Manejar asignación de tienda
        if (session('role') === 'tienda') {
            // Si es tienda, asignar automáticamente el tienda_id
            $data['tienda_id'] = session('id');
        } elseif (session('role') === 'admin') {
            // Si es admin, puede asignar cualquier tienda o dejar vacío
            $tiendaId = $this->request->getPost('tienda_id');
            $data['tienda_id'] = !empty($tiendaId) ? (int)$tiendaId : null;
        }
        
        if (!$productModel->insert($data)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error al guardar el producto. Intente nuevamente.');
        }

        return redirect()->to('/admin/productos')->with('success', 'Producto añadido correctamente.');
    }

        public function eliminarProducto($id)
    {
        if (session('role') !== 'admin' && session('role') !== 'tienda') {
            return redirect()->to('/quemas');
        }
        
        $productModel = new \App\Models\ProductModel();
        
        // Si es tienda, verificar que el producto pertenece a su tienda
        if (session('role') === 'tienda') {
            $product = $productModel->find($id);
            if (!$product || $product['tienda_id'] != session('id')) {
                return redirect()->to('/admin/productos')->with('error', 'No tienes permiso para eliminar este producto.');
            }
        }
        
        // Obtener información del producto antes de eliminarlo
        $product = $productModel->find($id);
        $productName = $product['nombre'] ?? 'Producto';
        
        // Eliminar el producto
        $productModel->delete($id);
        
        // Limpiar carritos y pedidos que contienen este producto
        $this->limpiarCarritosYPedidos();
        
        return redirect()->to('/admin/productos')->with('success', "Producto '{$productName}' eliminado correctamente. Se han actualizado los carritos y pedidos afectados.");
    }
    
    /**
     * Limpiar carritos y pedidos cuando se elimina un producto
     */
    private function limpiarCarritosYPedidos()
    {
        try {
            // Limpiar carritos
            $carritoModel = new \App\Models\CarritoModel();
            $carritoEliminados = $carritoModel->limpiarProductosEliminados();
            
            // Limpiar y recalcular pedidos
            $orderModel = new \App\Models\OrderModel();
            $resultadoPedidos = $orderModel->limpiarYRecalcularPedidos();
            
            // Log de la operación
            log_message('info', "Limpieza automática: {$carritoEliminados} items de carrito eliminados, {$resultadoPedidos['deleted_items']} items de pedidos eliminados, {$resultadoPedidos['updated_orders']} pedidos recalculados");
            
        } catch (\Exception $e) {
            log_message('error', "Error al limpiar carritos y pedidos: " . $e->getMessage());
        }
    }


    public function editarProducto($id)
    {
        if (session('role') !== 'admin' && session('role') !== 'tienda') {
            return redirect()->to('/quemas')->with('error', 'Acceso denegado: solo para administradores y tiendas.');
        }

        $productModel = new \App\Models\ProductModel();
        $product = $productModel->find($id);

        if (!$product) {
            return redirect()->back()->with('error', 'Producto no encontrado');
        }
        
        // Si es tienda, verificar que el producto pertenece a su tienda
        if (session('role') === 'tienda' && $product['tienda_id'] != session('id')) {
            return redirect()->to('/admin/productos')->with('error', 'No tienes permiso para editar este producto.');
        }

        // Reglas de validación (la imagen es opcional al editar)
        $rules = [
            'nombre' => 'required|min_length[2]|max_length[100]',
            'descripcion' => 'required',
            'precio' => 'required|decimal',
            'categoria' => 'required',
            'proveedor' => 'required',
            'imagen' => 'if_exist|is_image[imagen]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Obtener valores de stock
        $stock = (int)$this->request->getPost('stock');
        $stockMinimo = (int)$this->request->getPost('stock_minimo');
        
        // Determinar estado del stock
        $estadoStock = 'disponible';
        if ($stock == 0) {
            $estadoStock = 'agotado';
        } elseif ($stock <= $stockMinimo) {
            $estadoStock = 'bajo_stock';
        }
        
        // Obtener los datos del formulario
        $data = [
            'nombre' => $this->request->getPost('nombre'),
            'descripcion' => $this->request->getPost('descripcion'),
            'precio' => $this->request->getPost('precio'),
            'categoria' => $this->request->getPost('categoria'),
            'proveedor' => $this->request->getPost('proveedor'),
            'stock' => $stock,
            'stock_minimo' => $stockMinimo,
            'estado_stock' => $estadoStock
        ];

        // Manejar asignación de tienda en edición
        if (session('role') === 'admin') {
            // Si es admin, puede cambiar la asignación de tienda
            $tiendaId = $this->request->getPost('tienda_id');
            $data['tienda_id'] = !empty($tiendaId) ? $tiendaId : null;
        }
        // Si es tienda, no puede cambiar la asignación de tienda (se mantiene la original)

        // Manejar la imagen si se subió una nueva
        $img = $this->request->getFile('imagen');
        if ($img && $img->isValid() && !$img->hasMoved()) {
            // Eliminar la imagen anterior si existe
            if ($product['imagen']) {
                $oldImagePath = ROOTPATH . 'public/uploads/' . $product['imagen'];
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            
            // Guardar la nueva imagen
            $imgName = $img->getRandomName();
            $img->move(ROOTPATH . 'public/uploads', $imgName);
            $data['imagen'] = $imgName;
        }

        // Actualizar el producto
        if ($productModel->update($id, $data)) {
            return redirect()->to('/admin/productos')->with('success', 'Producto actualizado correctamente');
        } else {
            return redirect()->back()->with('error', 'Error al actualizar el producto');
        }
    }


    // ===== Reseñas (Admin) =====
    public function resenas()
    {
        if (session('role') !== 'admin') {
            return redirect()->to('/quemas')->with('error', 'Acceso denegado: solo para administradores.');
        }

        // Obtener notificaciones del admin
        $adminNotificationModel = new \App\Models\AdminNotificationModel();
        $notifications = $adminNotificationModel->getUnreadNotifications(5);
        $notificationCount = $adminNotificationModel->countUnread();

        $reviewModel = new \App\Models\ReviewModel();
        $reviews = $reviewModel->getProductReviews(100);

        // Estadísticas
        $total = 0; $conImagen = 0; $porRating = [1=>0,2=>0,3=>0,4=>0,5=>0];
        foreach ($reviews as $r) {
            $total++;
            if (!empty($r['image'])) { $conImagen++; }
            $rating = (int)($r['rating'] ?? 0);
            if ($rating >= 1 && $rating <= 5) { $porRating[$rating]++; }
        }

        return view('Admin/Resenas', [
            'reviews' => $reviews,
            'stats' => [
                'total' => $total,
                'with_image' => $conImagen,
                'by_rating' => $porRating,
            ],
            'notifications' => $notifications,
            'notificationCount' => $notificationCount
        ]);
    }

    public function eliminarResena($id)
    {
        if (session('role') !== 'admin') {
            return redirect()->to('/quemas');
        }
        $reviewModel = new \App\Models\ReviewModel();
        if ($reviewModel->deleteReview($id)) {
            return redirect()->to('/admin/resenas')->with('success', 'Reseña eliminada correctamente.');
        }
        return redirect()->back()->with('error', 'No se pudo eliminar la reseña.');
    }

    public function actualizarResena($id)
    {
        if (session('role') !== 'admin') {
            return redirect()->to('/quemas');
        }
        $reviewModel = new \App\Models\ReviewModel();
        $data = [
            'title' => $this->request->getPost('title'),
            'comment' => $this->request->getPost('comment'),
            'rating' => (int)$this->request->getPost('rating'),
            'status' => $this->request->getPost('status') ?? 'published',
        ];
        if ($reviewModel->updateReview($id, $data)) {
            return redirect()->to('/admin/resenas')->with('success', 'Reseña actualizada.');
        }
        return redirect()->back()->with('error', 'No se pudo actualizar la reseña.');
    }

    // ===== Gestión de Pedidos =====
    public function pedidos()
    {
        if (session('role') !== 'admin') {
            return redirect()->to('/quemas')->with('error', 'Acceso denegado: solo para administradores.');
        }

        // Obtener notificaciones del admin
        $adminNotificationModel = new \App\Models\AdminNotificationModel();
        $notifications = $adminNotificationModel->getUnreadNotifications(5);
        $notificationCount = $adminNotificationModel->countUnread();

        $orderModel = new \App\Models\OrderModel();
        $carritoModel = new \App\Models\CarritoModel();
        
        // Obtener pedidos confirmados
        $orders = $orderModel->getOrdersWithUser(50); // Últimos 50 pedidos
        
        // Obtener estadísticas que incluyan carritos
        $stats = $this->getOrderStatsWithCarts($orderModel, $carritoModel);

        return view('Admin/Pedidos', [
            'orders' => $orders,
            'stats' => $stats,
            'notifications' => $notifications,
            'notificationCount' => $notificationCount
        ]);
    }

    // Método para obtener estadísticas que incluyan carritos
    private function getOrderStatsWithCarts($orderModel, $carritoModel)
    {
        $stats = [];
        
        // Estadísticas de pedidos confirmados
        $stats['total_orders'] = $orderModel->countAllResults(false);
        $stats['pending'] = $orderModel->where('status', 'pending')->countAllResults(false);
        $stats['processing'] = $orderModel->where('status', 'processing')->countAllResults(false);
        $stats['completed'] = $orderModel->where('status', 'completed')->countAllResults(false);
        $stats['cancelled'] = $orderModel->where('status', 'cancelled')->countAllResults(false);
        
        // Estadísticas de carritos en proceso (usuarios únicos con carritos activos)
        $builder = $carritoModel->db->table('carrito');
        $builder->select('COUNT(DISTINCT usuario_id) as unique_users');
        $result = $builder->get()->getRowArray();
        $stats['carts_in_progress'] = $result['unique_users'] ?? 0;
        
        // Ingresos totales de pedidos completados
        $builder = $orderModel->db->table('orders');
        $builder->selectSum('total');
        $builder->where('status', 'completed');
        $result = $builder->get()->getRowArray();
        $stats['total_revenue'] = $result['total'] ?? 0;
        
        // Pedidos de hoy
        $today = date('Y-m-d');
        $stats['today_orders'] = $orderModel->where('DATE(created_at)', $today)->countAllResults(false);
        
        return $stats;
    }

    public function verPedido($id)
    {
        if (session('role') !== 'admin') {
            return redirect()->to('/quemas')->with('error', 'Acceso denegado.');
        }

        // Obtener notificaciones del admin
        $adminNotificationModel = new \App\Models\AdminNotificationModel();
        $notifications = $adminNotificationModel->getUnreadNotifications(5);
        $notificationCount = $adminNotificationModel->countUnread();

        $orderModel = new \App\Models\OrderModel();
        $order = $orderModel->getOrderWithUser($id);
        
        if (!$order) {
            return redirect()->to('/admin/pedidos')->with('error', 'Pedido no encontrado.');
        }

        $orderItems = $orderModel->getOrderProducts($id);

        return view('Admin/VerPedido', [
            'order' => $order,
            'orderItems' => $orderItems,
            'notifications' => $notifications,
            'notificationCount' => $notificationCount
        ]);
    }

    public function actualizarEstadoPedido($id)
    {
        if (session('role') !== 'admin') {
            return redirect()->to('/quemas')->with('error', 'Acceso denegado.');
        }

        $orderModel = new \App\Models\OrderModel();
        $newStatus = $this->request->getPost('status');
        
        if ($orderModel->updateOrderStatus($id, $newStatus)) {
            return redirect()->to('/admin/pedidos')->with('success', 'Estado del pedido actualizado correctamente.');
        } else {
            return redirect()->back()->with('error', 'Error al actualizar el estado del pedido.');
        }
    }

    public function eliminarPedido($id)
    {
        if (session('role') !== 'admin') {
            return redirect()->to('/quemas')->with('error', 'Acceso denegado.');
        }

        $orderModel = new \App\Models\OrderModel();
        $orderItemModel = new \App\Models\OrderItemModel();
        
        // Eliminar items del pedido primero
        $orderItemModel->deleteOrderItems($id);
        
        // Eliminar el pedido
        if ($orderModel->delete($id)) {
            return redirect()->to('/admin/pedidos')->with('success', 'Pedido eliminado correctamente.');
        } else {
            return redirect()->back()->with('error', 'Error al eliminar el pedido.');
        }
    }

    // Crear notificaciones de bienvenida para un nuevo usuario
    private function createWelcomeNotifications($userId)
    {
        $notificationModel = new \App\Models\NotificationModel();
        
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
    public function microstats()
{
    return view('Admin/microstats');
}

}