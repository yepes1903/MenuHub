<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\TiendaModel;
use App\Models\UserModel;
use App\Models\ProductModel;
use App\Models\OrderModel;
use App\Models\ReviewModel;
use App\Services\EmailService;

class TiendaController extends Controller
{
    protected $tiendaModel;
    protected $userModel;
    protected $productModel;
    protected $orderModel;
    protected $reviewModel;

    public function __construct()
    {
        $this->tiendaModel = new TiendaModel();
        $this->userModel = new UserModel();
        $this->productModel = new ProductModel();
        $this->orderModel = new OrderModel();
        $this->reviewModel = new ReviewModel();
    }

    private function calcularEstadoStock(int $stock, int $stockMaximo): string
    {
        if ($stock <= 0) {
            return 'agotado';
        }

        if ($stock <= $stockMaximo) {
            return 'bajo_stock';
        }

        return 'disponible';
    }

    // Listar todas las tiendas (para administradores)
    public function index()
    {
        // Verificar si es administrador
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Acceso denegado.');
        }

        // Obtener notificaciones del admin
        $adminNotificationModel = new \App\Models\AdminNotificationModel();
        $notifications = $adminNotificationModel->getUnreadNotifications(5);
        $notificationCount = $adminNotificationModel->countUnread();

        $tiendas = $this->tiendaModel->findAll();
        return view('Admin/tiendas', [
            'tiendas' => $tiendas,
            'notifications' => $notifications,
            'notificationCount' => $notificationCount
        ]);
    }

    // Aprobar tienda
    public function aprobar($id)
    {
        // Verificar si es administrador
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Acceso denegado.');
        }

        $tienda = $this->tiendaModel->find($id);
        if (!$tienda) {
            return redirect()->back()->with('error', 'Tienda no encontrada.');
        }

        $this->tiendaModel->cambiarEstado($id, 'activo');
        
        // Crear notificación de tienda aprobada
        $adminNotificationModel = new \App\Models\AdminNotificationModel();
        $adminNotificationModel->insert([
            'type' => 'store_approved',
            'title' => 'Tienda Aprobada',
            'message' => "La tienda '{$tienda['tienda_nombre']}' ha sido aprobada y está ahora activa.",
            'tienda_id' => $id,
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        // Enviar email de bienvenida cuando la tienda es aprobada
        $emailService = new EmailService();
        $emailSent = $emailService->sendWelcomeEmail($tienda['email'], $tienda['tienda_nombre'], 'tienda');
        
        if (!$emailSent) {
            log_message('warning', 'No se pudo enviar el email de bienvenida a la tienda aprobada: ' . $tienda['email']);
        }
        
        return redirect()->back()->with('success', 'Tienda aprobada correctamente.');
    }

    // Rechazar tienda
    public function rechazar($id)
    {
        // Verificar si es administrador
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Acceso denegado.');
        }

        $tienda = $this->tiendaModel->find($id);
        if (!$tienda) {
            return redirect()->back()->with('error', 'Tienda no encontrada.');
        }

        $this->tiendaModel->cambiarEstado($id, 'inactivo');
        
        // Crear notificación de tienda rechazada
        $adminNotificationModel = new \App\Models\AdminNotificationModel();
        $adminNotificationModel->insert([
            'type' => 'store_rejected',
            'title' => 'Tienda Rechazada',
            'message' => "La tienda '{$tienda['tienda_nombre']}' ha sido rechazada y está ahora inactiva.",
            'tienda_id' => $id,
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        return redirect()->back()->with('success', 'Tienda rechazada.');
    }

    // Suspender tienda
    public function suspender($id)
    {
        // Verificar si es administrador
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Acceso denegado.');
        }

        $tienda = $this->tiendaModel->find($id);
        if (!$tienda) {
            return redirect()->back()->with('error', 'Tienda no encontrada.');
        }

        $this->tiendaModel->cambiarEstado($id, 'inactivo');
        return redirect()->back()->with('success', 'Tienda suspendida.');
    }

    // Ver detalles de tienda
    public function ver($id)
    {
        // Verificar si es administrador
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Acceso denegado.');
        }

        // Obtener notificaciones del admin
        $adminNotificationModel = new \App\Models\AdminNotificationModel();
        $notifications = $adminNotificationModel->getUnreadNotifications(5);
        $notificationCount = $adminNotificationModel->countUnread();

        $tienda = $this->tiendaModel->find($id);
        if (!$tienda) {
            return redirect()->back()->with('error', 'Tienda no encontrada.');
        }

        return view('Admin/ver_tienda', [
            'tienda' => $tienda,
            'notifications' => $notifications,
            'notificationCount' => $notificationCount
        ]);
    }

    // Editar tienda
    public function editar($id)
    {
        // Verificar si es administrador
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Acceso denegado.');
        }

        // Obtener notificaciones del admin
        $adminNotificationModel = new \App\Models\AdminNotificationModel();
        $notifications = $adminNotificationModel->getUnreadNotifications(5);
        $notificationCount = $adminNotificationModel->countUnread();

        $tienda = $this->tiendaModel->find($id);
        if (!$tienda) {
            return redirect()->back()->with('error', 'Tienda no encontrada.');
        }

        return view('Admin/editar_tienda', [
            'tienda' => $tienda,
            'notifications' => $notifications,
            'notificationCount' => $notificationCount
        ]);
    }

    // Actualizar tienda
    public function actualizar($id)
    {
        // Verificar si es administrador
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Acceso denegado.');
        }

        $tienda = $this->tiendaModel->find($id);
        if (!$tienda) {
            return redirect()->back()->with('error', 'Tienda no encontrada.');
        }

        $data = [
            'tienda_nombre' => $this->request->getPost('tienda_nombre'),
            'propietario_nombre' => $this->request->getPost('propietario_nombre'),
            'email' => $this->request->getPost('email'),
            'direccion' => $this->request->getPost('direccion'),
            'telefono' => $this->request->getPost('telefono'),
            'categoria' => $this->request->getPost('categoria'),
            'horario' => $this->request->getPost('horario'),
            'estado' => $this->request->getPost('estado')
        ];

        // Manejar cambio de contraseña si se proporcionó
        $nuevaPassword = $this->request->getPost('nueva_password');
        if (!empty($nuevaPassword)) {
            $data['password'] = password_hash($nuevaPassword, PASSWORD_DEFAULT);
        }

        $this->tiendaModel->update($id, $data);
        return redirect()->to('/admin/tiendas')->with('success', 'Tienda actualizada correctamente.');
    }

    // Eliminar tienda
    public function eliminar($id)
    {
        // Verificar si es administrador
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Acceso denegado.');
        }

        $tienda = $this->tiendaModel->find($id);
        if (!$tienda) {
            return redirect()->back()->with('error', 'Tienda no encontrada.');
        }

        $this->tiendaModel->delete($id);
        return redirect()->back()->with('success', 'Tienda eliminada correctamente.');
    }

    // Buscar tiendas
    public function buscar()
    {
        $termino = $this->request->getGet('q');
        $tiendas = $this->tiendaModel->searchTiendas($termino);
        
        return $this->response->setJSON(['tiendas' => $tiendas]);
    }

    // Obtener tiendas por categoría
    public function porCategoria($categoria)
    {
        $tiendas = $this->tiendaModel->getTiendasByCategoria($categoria);
        
        return $this->response->setJSON(['tiendas' => $tiendas]);
    }

    // Dashboard de tienda (para tiendas logueadas)
    public function dashboard()
    {
        // Verificar si es tienda
        if (!session()->get('logged_in') || session()->get('role') !== 'tienda') {
            return redirect()->to('/login')->with('error', 'Acceso denegado.');
        }

        $tiendaId = session()->get('id');
        $tienda = $this->tiendaModel->find($tiendaId);
        
        // Obtener estadísticas reales
        $stats = $this->obtenerEstadisticasTienda($tiendaId);
        
        return view('Tienda/dashboard', [
            'tienda' => $tienda,
            'stats' => $stats
        ]);
    }

    // Obtener estadísticas de la tienda
    private function obtenerEstadisticasTienda($tiendaId)
    {
        // Contar productos de la tienda
        $totalProductos = $this->productModel->where('tienda_id', $tiendaId)->countAllResults();
        
        // Obtener IDs de productos de la tienda para consultas relacionadas
        $productosTienda = $this->productModel->where('tienda_id', $tiendaId)->findColumn('id');
        
        // Inicializar contadores
        $totalPedidos = 0;
        $totalResenas = 0;
        $totalVistas = 0;
        
        // Solo hacer consultas adicionales si hay productos
        if (!empty($productosTienda)) {
            // Contar pedidos relacionados con productos de la tienda
            $totalPedidos = $this->orderModel
                ->join('order_items', 'orders.id = order_items.order_id')
                ->whereIn('order_items.product_id', $productosTienda)
                ->countAllResults();
            
            // Contar reseñas de productos de la tienda
            $totalResenas = $this->reviewModel
                ->whereIn('product_id', $productosTienda)
                ->countAllResults();
            
            // Calcular vistas estimadas basadas en productos y pedidos
            // Fórmula: productos * 20 + pedidos * 5 (simulación realista)
            $totalVistas = ($totalProductos * 20) + ($totalPedidos * 5);
        }
        
        return [
            'productos' => $totalProductos,
            'pedidos' => $totalPedidos,
            'resenas' => $totalResenas,
            'vistas' => $totalVistas
        ];
    }

    // Método adicional para obtener estadísticas detalladas (opcional)
    public function estadisticasDetalladas()
    {
        // Verificar si es tienda
        if (!session()->get('logged_in') || session()->get('role') !== 'tienda') {
            return redirect()->to('/login')->with('error', 'Acceso denegado.');
        }

        $tiendaId = session()->get('id');
        $stats = $this->obtenerEstadisticasTienda($tiendaId);
        
        // Agregar estadísticas adicionales
        $productosTienda = $this->productModel->where('tienda_id', $tiendaId)->findColumn('id');
        
        if (!empty($productosTienda)) {
            // Promedio de calificación de reseñas
            $promedioCalificacion = $this->reviewModel
                ->selectAvg('rating')
                ->whereIn('product_id', $productosTienda)
                ->first();
            
            $stats['promedio_calificacion'] = $promedioCalificacion['rating'] ?? 0;
            
            // Productos más populares (con más reseñas)
            $productosPopulares = $this->productModel
                ->select('productos.*, COUNT(reviews.id) as total_resenas')
                ->join('reviews', 'productos.id = reviews.product_id', 'left')
                ->where('productos.tienda_id', $tiendaId)
                ->groupBy('productos.id')
                ->orderBy('total_resenas', 'DESC')
                ->limit(5)
                ->findAll();
            
            $stats['productos_populares'] = $productosPopulares;
        }
        
        return $this->response->setJSON($stats);
    }

    // Perfil de tienda
    public function perfil()
    {
        // Verificar si es tienda
        if (!session()->get('logged_in') || session()->get('role') !== 'tienda') {
            return redirect()->to('/login')->with('error', 'Acceso denegado.');
        }

        $tiendaId = session()->get('id');
        $tienda = $this->tiendaModel->find($tiendaId);
        
        return view('Tienda/perfil', ['tienda' => $tienda]);
    }

    // Actualizar perfil de tienda
    public function actualizarPerfil()
    {
        // Verificar si es tienda
        if (!session()->get('logged_in') || session()->get('role') !== 'tienda') {
            return redirect()->to('/login')->with('error', 'Acceso denegado.');
        }

        $tiendaId = session()->get('id');
        $data = [
            'tienda_nombre' => $this->request->getPost('tienda_nombre'),
            'propietario_nombre' => $this->request->getPost('propietario_nombre'),
            'direccion' => $this->request->getPost('direccion'),
            'telefono' => $this->request->getPost('telefono'),
            'categoria' => $this->request->getPost('categoria'),
            'horario' => $this->request->getPost('horario')
        ];

        // Manejar cambio de contraseña si se proporcionó
        $nuevaPassword = $this->request->getPost('nueva_password');
        if (!empty($nuevaPassword)) {
            $data['password'] = password_hash($nuevaPassword, PASSWORD_DEFAULT);
        }

        $this->tiendaModel->update($tiendaId, $data);
        
        // Actualizar datos en la sesión
        session()->set([
            'username' => $data['tienda_nombre'],
            'tienda_nombre' => $data['tienda_nombre'],
            'propietario_nombre' => $data['propietario_nombre'],
            'categoria' => $data['categoria'],
            'horario' => $data['horario']
        ]);

        return redirect()->back()->with('success', 'Perfil actualizado correctamente.');
    }

    // ===== GESTIÓN DE PRODUCTOS DE TIENDA =====

    // Mostrar productos de la tienda
    public function productos()
    {
        // Verificar si es tienda
        if (!session()->get('logged_in') || session()->get('role') !== 'tienda') {
            return redirect()->to('/login')->with('error', 'Acceso denegado.');
        }

        $tiendaId = session()->get('id');
        $tienda = $this->tiendaModel->find($tiendaId);
        $products = $this->productModel->findByTienda($tiendaId);

        // Estadísticas básicas de productos
        $totalProducts = is_array($products) ? count($products) : 0;
        $withImage = 0;
        $sumPrices = 0.0;
        $byCategory = [];

        foreach ($products as $p) {
            if (!empty($p['imagen'])) {
                $withImage++;
            }
            $price = isset($p['precio']) ? (float)$p['precio'] : 0.0;
            $sumPrices += $price;

            $cat = $p['categoria'] ?? 'Sin categoría';
            $byCategory[$cat] = ($byCategory[$cat] ?? 0) + 1;
        }

        $withoutImage = max(0, $totalProducts - $withImage);
        $avgPrice = $totalProducts > 0 ? round($sumPrices / $totalProducts, 2) : 0.0;

        return view('Tienda/productos', [
            'tienda' => $tienda,
            'products' => $products,
            'productStats' => [
                'total' => $totalProducts,
                'with_image' => $withImage,
                'without_image' => $withoutImage,
                'avg_price' => $avgPrice,
                'by_category' => $byCategory,
            ]
        ]);
    }

    // Crear producto para la tienda
    public function crearProducto()
    {
        // Verificar si es tienda
        if (!session()->get('logged_in') || session()->get('role') !== 'tienda') {
            return redirect()->to('/login')->with('error', 'Acceso denegado.');
        }

        $validation = \Config\Services::validation();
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

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Validaciones adicionales
        $stock = (int) $this->request->getPost('stock');
        $stockMinimo = (int) $this->request->getPost('stock_minimo');
        $precio = (float) $this->request->getPost('precio');
        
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

        $data = [
            'nombre' => trim($this->request->getPost('nombre')),
            'descripcion' => trim($this->request->getPost('descripcion')),
            'precio' => $precio,
            'categoria' => trim($this->request->getPost('categoria')),
            'proveedor' => trim($this->request->getPost('proveedor')),
            'imagen' => $imgName,
            'tienda_id' => session('id'), // Asignar automáticamente a la tienda
            'stock' => $stock,
            'stock_minimo' => $stockMinimo,
            'estado_stock' => $this->calcularEstadoStock($stock, $stockMinimo)
        ];

        if (!$this->productModel->insert($data)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error al guardar el producto. Intente nuevamente.');
        }
        
        return redirect()->to('/tienda/productos')->with('success', 'Producto creado correctamente.');
    }

    // Editar producto de la tienda
    public function editarProducto($id)
    {
        // Verificar si es tienda
        if (!session()->get('logged_in') || session()->get('role') !== 'tienda') {
            return redirect()->to('/login')->with('error', 'Acceso denegado.');
        }

        $tiendaId = session()->get('id');
        $product = $this->productModel->find($id);

        if (!$product) {
            return redirect()->back()->with('error', 'Producto no encontrado');
        }

        // Verificar que el producto pertenece a la tienda
        if ($product['tienda_id'] != $tiendaId) {
            return redirect()->to('/tienda/productos')->with('error', 'No tienes permiso para editar este producto.');
        }

        // Reglas de validación
        $rules = [
            'nombre' => 'required|min_length[2]|max_length[100]',
            'descripcion' => 'required',
            'precio' => 'required|decimal',
            'categoria' => 'required',
            'proveedor' => 'required',
            'stock' => 'required|integer|greater_than_equal_to[0]',
            'stock_minimo' => 'required|integer|greater_than_equal_to[0]',
            'imagen' => 'if_exist|is_image[imagen]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Obtener los datos del formulario
        $stock = (int) $this->request->getPost('stock');
        $stockMaximo = (int) $this->request->getPost('stock_minimo');

        $data = [
            'nombre' => $this->request->getPost('nombre'),
            'descripcion' => $this->request->getPost('descripcion'),
            'precio' => $this->request->getPost('precio'),
            'categoria' => $this->request->getPost('categoria'),
            'proveedor' => $this->request->getPost('proveedor'),
            'stock' => $stock,
            'stock_minimo' => $stockMaximo,
            'estado_stock' => $this->calcularEstadoStock($stock, $stockMaximo)
        ];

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
        if ($this->productModel->update($id, $data)) {
            $this->productModel->actualizarEstadoStock($id);
            return redirect()->to('/tienda/productos')->with('success', 'Producto actualizado correctamente');
        } else {
            return redirect()->back()->with('error', 'Error al actualizar el producto');
        }
    }

    // Eliminar producto de la tienda
    public function eliminarProducto($id)
    {
        // Verificar si es tienda
        if (!session()->get('logged_in') || session()->get('role') !== 'tienda') {
            return redirect()->to('/login')->with('error', 'Acceso denegado.');
        }

        $tiendaId = session()->get('id');
        $product = $this->productModel->find($id);

        // Verificar que el producto pertenece a la tienda
        if (!$product || $product['tienda_id'] != $tiendaId) {
            return redirect()->to('/tienda/productos')->with('error', 'No tienes permiso para eliminar este producto.');
        }

        // Obtener información del producto antes de eliminarlo
        $productName = $product['nombre'] ?? 'Producto';
        
        // Eliminar el producto
        $this->productModel->delete($id);
        
        // Limpiar carritos y pedidos que contienen este producto
        $this->limpiarCarritosYPedidos();
        
        return redirect()->to('/tienda/productos')->with('success', "Producto '{$productName}' eliminado correctamente. Se han actualizado los carritos y pedidos afectados.");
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
            log_message('info', "Limpieza automática (Tienda): {$carritoEliminados} items de carrito eliminados, {$resultadoPedidos['deleted_items']} items de pedidos eliminados, {$resultadoPedidos['updated_orders']} pedidos recalculados");
            
        } catch (\Exception $e) {
            log_message('error', "Error al limpiar carritos y pedidos (Tienda): " . $e->getMessage());
        }
    }

    // ===== GESTIÓN DE PEDIDOS =====
    
    // Ver pedidos de la tienda
    public function pedidos()
    {
        // Verificar si es tienda
        if (!session()->get('logged_in') || session()->get('role') !== 'tienda') {
            return redirect()->to('/login')->with('error', 'Acceso denegado.');
        }

        $tiendaId = session()->get('id');
        $tienda = $this->tiendaModel->find($tiendaId);

        if (!$tienda) {
            return redirect()->to('/login')->with('error', 'Tienda no encontrada.');
        }

        // Obtener pedidos que contienen productos de esta tienda
        $db = \Config\Database::connect();
        $builder = $db->table('orders o');
        $builder->select('o.*, u.username as cliente_nombre, u.email as cliente_email, u.phone as cliente_telefono');
        $builder->join('order_items oi', 'oi.order_id = o.id');
        $builder->join('productos p', 'p.id = oi.product_id');
        $builder->join('users u', 'u.id = o.user_id');
        $builder->where('p.tienda_id', $tiendaId);
        $builder->groupBy('o.id');
        $builder->orderBy('o.created_at', 'DESC');
        
        $pedidos = $builder->get()->getResultArray();

        // Enriquecer datos de pedidos
        foreach ($pedidos as &$pedido) {
            // Obtener items del pedido que pertenecen a esta tienda
            $itemsBuilder = $db->table('order_items oi');
            $itemsBuilder->select('oi.*, p.nombre as producto_nombre');
            $itemsBuilder->join('productos p', 'p.id = oi.product_id');
            $itemsBuilder->where('oi.order_id', $pedido['id']);
            $itemsBuilder->where('p.tienda_id', $tiendaId);
            $items = $itemsBuilder->get()->getResultArray();
            
            $pedido['productos_count'] = count($items);
            $pedido['productos_nombres'] = implode(', ', array_column($items, 'producto_nombre'));
        }

        // Calcular estadísticas
        $stats = [
            'pendientes' => count(array_filter($pedidos, fn($p) => $p['status'] === 'pending')),
            'processing' => count(array_filter($pedidos, fn($p) => $p['status'] === 'processing')),
            'completados' => count(array_filter($pedidos, fn($p) => $p['status'] === 'completed')),
            'cancelados' => count(array_filter($pedidos, fn($p) => $p['status'] === 'cancelled')),
        ];

        return view('Tienda/pedidos', [
            'tienda' => $tienda,
            'pedidos' => $pedidos,
            'stats' => $stats
        ]);
    }

    // Ver detalle de un pedido (AJAX)
    public function verPedido($pedidoId)
    {
        // Verificar si es tienda
        if (!session()->get('logged_in') || session()->get('role') !== 'tienda') {
            return $this->response->setJSON(['error' => 'No autorizado'])->setStatusCode(401);
        }

        $tiendaId = session()->get('id');
        
        // Obtener pedido
        $pedido = $this->orderModel->find($pedidoId);
        
        if (!$pedido) {
            return $this->response->setJSON(['error' => 'Pedido no encontrado'])->setStatusCode(404);
        }

        // Obtener items del pedido de esta tienda
        $db = \Config\Database::connect();
        $builder = $db->table('order_items oi');
        $builder->select('oi.*, p.nombre, p.precio');
        $builder->join('productos p', 'p.id = oi.product_id');
        $builder->where('oi.order_id', $pedidoId);
        $builder->where('p.tienda_id', $tiendaId);
        $items = $builder->get()->getResultArray();

        if (empty($items)) {
            return $this->response->setJSON(['error' => 'Este pedido no contiene productos de tu tienda'])->setStatusCode(403);
        }

        // Obtener datos del cliente
        $cliente = $this->userModel->find($pedido['user_id']);

        return $this->response->setJSON([
            'success' => true,
            'pedido' => [
                'id' => $pedido['id'],
                'cliente_nombre' => $cliente['username'] ?? 'N/A',
                'cliente_email' => $cliente['email'] ?? 'N/A',
                'cliente_telefono' => $cliente['phone'] ?? 'N/A',
                'direccion' => $pedido['direccion'] ?? 'N/A',
                'total' => number_format($pedido['total'], 2),
                'estado' => $pedido['status'],
                'fecha_pedido' => date('d/m/Y H:i', strtotime($pedido['created_at'])),
                'items' => $items
            ]
        ]);
    }

    // Ver detalle completo de un pedido (Vista HTML)
    public function verPedidoCompleto($pedidoId)
    {
        // Verificar si es tienda
        if (!session()->get('logged_in') || session()->get('role') !== 'tienda') {
            return redirect()->to('/login')->with('error', 'Acceso denegado.');
        }

        $tiendaId = session()->get('id');
        $tienda = $this->tiendaModel->find($tiendaId);

        if (!$tienda) {
            return redirect()->to('/login')->with('error', 'Tienda no encontrada.');
        }

        // Obtener pedido con datos del usuario
        $db = \Config\Database::connect();
        $builder = $db->table('orders o');
        $builder->select('o.*, u.username, u.email, u.phone as user_phone');
        $builder->join('users u', 'u.id = o.user_id');
        $builder->where('o.id', $pedidoId);
        $order = $builder->get()->getRowArray();

        if (!$order) {
            return redirect()->to('tienda/pedidos')->with('error', 'Pedido no encontrado.');
        }

        // Obtener items del pedido de esta tienda
        $itemsBuilder = $db->table('order_items oi');
        $itemsBuilder->select('oi.*, p.nombre, p.imagen, p.precio as product_price');
        $itemsBuilder->join('productos p', 'p.id = oi.product_id');
        $itemsBuilder->where('oi.order_id', $pedidoId);
        $itemsBuilder->where('p.tienda_id', $tiendaId);
        $orderItems = $itemsBuilder->get()->getResultArray();

        if (empty($orderItems)) {
            return redirect()->to('tienda/pedidos')->with('error', 'Este pedido no contiene productos de tu tienda.');
        }

        // Calcular el total de los productos de esta tienda
        $totalTienda = 0;
        foreach ($orderItems as &$item) {
            $item['subtotal'] = $item['quantity'] * $item['price'];
            $totalTienda += $item['subtotal'];
        }

        return view('Tienda/ver_pedido', [
            'tienda' => $tienda,
            'order' => $order,
            'orderItems' => $orderItems,
            'totalTienda' => $totalTienda
        ]);
    }

    // Cambiar estado de un pedido
    public function cambiarEstadoPedido($pedidoId)
    {
        // Verificar si es tienda
        if (!session()->get('logged_in') || session()->get('role') !== 'tienda') {
            // Si es AJAX, devolver JSON
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['error' => 'No autorizado'])->setStatusCode(401);
            }
            return redirect()->to('/login')->with('error', 'Acceso denegado.');
        }

        $tiendaId = session()->get('id');
        
        // Obtener el nuevo estado (puede venir de JSON o POST)
        $nuevoEstado = null;
        if ($this->request->isAJAX() || $this->request->getHeaderLine('Content-Type') === 'application/json') {
            $json = $this->request->getJSON();
            $nuevoEstado = $json->estado ?? null;
        } else {
            $nuevoEstado = $this->request->getPost('status');
        }

        if (!$nuevoEstado || !in_array($nuevoEstado, ['pending', 'processing', 'completed', 'cancelled'])) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['error' => 'Estado inválido'])->setStatusCode(400);
            }
            return redirect()->back()->with('error', 'Estado inválido');
        }

        // Verificar que el pedido contiene productos de esta tienda
        $db = \Config\Database::connect();
        $builder = $db->table('order_items oi');
        $builder->join('productos p', 'p.id = oi.product_id');
        $builder->where('oi.order_id', $pedidoId);
        $builder->where('p.tienda_id', $tiendaId);
        $items = $builder->get()->getResultArray();

        if (empty($items)) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['error' => 'No tienes permiso para modificar este pedido'])->setStatusCode(403);
            }
            return redirect()->back()->with('error', 'No tienes permiso para modificar este pedido');
        }

        // Actualizar estado
        $this->orderModel->update($pedidoId, ['status' => $nuevoEstado]);

        // Responder según el tipo de petición
        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Estado actualizado correctamente'
            ]);
        }
        
        return redirect()->back()->with('success', 'Estado del pedido actualizado correctamente');
    }
}

