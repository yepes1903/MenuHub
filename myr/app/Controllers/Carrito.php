<?php
namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\CarritoModel;
use App\Models\ProductModel;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\NotificationModel;
use Config\Database;

class Carrito extends Controller
{
    protected $carritoModel;
    protected static $orderSchemaChecked = false;
    
    public function __construct()
    {
        $this->carritoModel = new CarritoModel();
        helper(['form', 'url']);
    }
    
    public function index()
    {
        if (!session('id')) {
            return redirect()->to('/login')->with('error', 'Debes iniciar sesión');
        }
        
        $orderModel = new OrderModel();
        $currentOrder = $orderModel->where([
            'user_id' => session('id'),
            'status' => 'processing'
        ])->first();
        
        // Obtener dirección del usuario si no hay una dirección de envío guardada
        $userAddress = session('adress') ?? '';
        $deliveryAddress = session('delivery_address') ?? $userAddress;
        
        // Generar costo de envío aleatorio (entre 0 y 10,000)
        $shippingCost = rand(0, 10000);
        
        // Calcular subtotal y total
        $subtotal = $this->carritoModel->getTotalCarritoValidado(session('id'));
        $deliveryMethod = session('delivery_method') ?? 'delivery';
        
        // Si el método es pickup, el envío es 0
        $finalShippingCost = ($deliveryMethod === 'pickup') ? 0 : $shippingCost;
        $total = $subtotal + $finalShippingCost;
        
        $data = [
            'items' => $this->carritoModel->getCarritoUsuarioValidado(session('id')),
            'subtotal' => $subtotal,
            'total' => $total,
            'shippingCost' => $shippingCost,
            'currentOrder' => $currentOrder,
            'deliveryMethod' => $deliveryMethod,
            'deliveryAddress' => $deliveryAddress,
            'deliveryNote' => session('delivery_note') ?? '',
            'userAddress' => $userAddress // Pasar también la dirección del usuario para el JavaScript
        ];
        
        return view('carrito', $data);
    }
    
    public function agregar()
    {
        if (!session('id')) {
            return $this->response->setJSON(['error' => 'Debes iniciar sesión para agregar al carrito']);
        }
        $producto_id = $this->request->getPost('producto_id');
        $cantidad = $this->request->getPost('cantidad') ?? 1;
        
        if (!is_numeric($producto_id) || !is_numeric($cantidad) || $cantidad < 1) {
            return $this->response->setJSON(['error' => 'Datos no válidos']);
        }
        
        $productModel = new ProductModel();
        $producto = $productModel->find($producto_id);
        
        if (!$producto) {
            return $this->response->setJSON(['error' => 'Producto no encontrado']);
        }
        
        // Verificar si el producto pertenece a una tienda
        if (empty($producto['tienda_id'])) {
            return $this->response->setJSON(['error' => 'Este producto no está disponible para compra']);
        }
        
        // Verificar stock disponible
        if (!$productModel->tieneStockSuficiente($producto_id, $cantidad)) {
            $stockDisponible = $producto['stock'] ?? 0;
            return $this->response->setJSON([
                'error' => 'stock_insuficiente',
                'message' => "Stock insuficiente. Solo hay {$stockDisponible} unidades disponibles.",
                'stock_disponible' => $stockDisponible
            ]);
        }
        
        // Verificar si el carrito ya tiene productos de otra tienda
        $carritoActual = $this->carritoModel->getCarritoUsuario(session('id'));
        if (!empty($carritoActual)) {
            // Obtener la tienda del primer producto en el carrito
            $primerProducto = $productModel->find($carritoActual[0]['producto_id']);
            if ($primerProducto) {
                $primerTiendaId = (int) ($primerProducto['tienda_id'] ?? 0);
                $nuevaTiendaId  = (int) ($producto['tienda_id'] ?? 0);

                if ($primerTiendaId !== $nuevaTiendaId) {
                // Obtener nombres de las tiendas
                $tiendaModel = new \App\Models\TiendaModel();
                $tiendaActual = $tiendaModel->find($primerProducto['tienda_id']);
                $tiendaNueva = $tiendaModel->find($producto['tienda_id']);
                
                $nombreTiendaActual = $tiendaActual ? $tiendaActual['tienda_nombre'] : 'Tienda actual';
                $nombreTiendaNueva = $tiendaNueva ? $tiendaNueva['tienda_nombre'] : 'Nueva tienda';
                
                    return $this->response->setJSON([
                        'error' => 'tienda_diferente',
                        'message' => "Tu carrito contiene productos de <strong>{$nombreTiendaActual}</strong>. No puedes agregar productos de <strong>{$nombreTiendaNueva}</strong>.",
                        'tienda_actual' => $nombreTiendaActual,
                        'tienda_nueva' => $nombreTiendaNueva
                    ]);
                }
            }
        }
        
        $item = $this->carritoModel->where([
            'usuario_id' => session('id'),
            'producto_id' => $producto_id
        ])->first();
        
        $isNewItem = false;
        if ($item) {
            $this->carritoModel->update($item['id'], [
                'cantidad' => $item['cantidad'] + $cantidad
            ]);
        } else {
            $this->carritoModel->insert([
                'usuario_id' => session('id'),
                'producto_id' => $producto_id,
                'cantidad' => $cantidad,
                'fecha_agregado' => date('Y-m-d H:i:s')
            ]);
            $isNewItem = true;
        }
        
        // Crear notificación de producto agregado al carrito
        if (session('id')) {
            $notificationModel = new NotificationModel();
            $productName = $producto['nombre'] ?? 'Producto';
            
            if ($isNewItem) {
                $notificationModel->createCartNotification(session('id'), $productName);
            } else {
                // Notificación para actualización de cantidad
                $notificationModel->createNotification(
                    session('id'),
                    'Carrito actualizado',
                    "Has actualizado la cantidad de '{$productName}' en tu carrito.",
                    'info',
                    base_url('carrito'),
                    'Ver carrito'
                );
            }
        }
        
        // Crear o actualizar pedido automáticamente
        $this->crearOActualizarPedido();
        
        return $this->response->setJSON([
            'success' => true,
            'count' => $this->carritoModel->contarItems(session('id')),
            'message' => 'Producto agregado al carrito y pedido actualizado'
        ]);
    }
    
    public function actualizar()
    {
        $item_id = $this->request->getPost('item_id');
        $change = (int)$this->request->getPost('change');
        
        if (!is_numeric($item_id)) {
            return $this->response->setJSON(['error' => 'ID de item no válido']);
        }
        
        $item = $this->carritoModel->find($item_id);
        
        if (!$item || $item['usuario_id'] != session('id')) {
            return $this->response->setJSON(['error' => 'Item no válido']);
        }
        
        $nueva_cantidad = $item['cantidad'] + $change;
        
        if ($nueva_cantidad < 1) {
            return $this->response->setJSON(['error' => 'La cantidad no puede ser menor a 1']);
        }
        
        $this->carritoModel->update($item_id, ['cantidad' => $nueva_cantidad]);
        
        // Actualizar pedido automáticamente
        $this->crearOActualizarPedido();
        
        $productModel = new ProductModel();
        $producto = $productModel->find($item['producto_id']);
        $nuevo_precio = $producto['precio'] * $nueva_cantidad;
        
        return $this->response->setJSON([
            'success' => true,
            'newQuantity' => $nueva_cantidad,
            'newPrice' => number_format($nuevo_precio, 2),
            'newSubtotal' => number_format($this->carritoModel->getTotalCarrito(session('id')), 2),
            'newTotal' => number_format($this->carritoModel->getTotalCarrito(session('id')), 2)
        ]);
    }
    
    public function eliminar()
    {
        if (!session('id')) {
            return $this->response->setJSON(['success' => false, 'error' => 'No hay sesión activa']);
        }
        
        $item_id = $this->request->getPost('item_id');
        
        if (!is_numeric($item_id)) {
            return $this->response->setJSON(['success' => false, 'error' => 'ID de producto inválido']);
        }
        
        $item = $this->carritoModel->find($item_id);
        
        if (!$item || $item['usuario_id'] != session('id')) {
            return $this->response->setJSON(['success' => false, 'error' => 'Producto no encontrado en el carrito']);
        }
        
        try {
            // Obtener información del producto antes de eliminarlo
            $productModel = new ProductModel();
            $producto = $productModel->find($item['producto_id']);
            $productName = $producto['nombre'] ?? 'Producto';
            
            $this->carritoModel->delete($item_id);
            
            // Crear notificación de producto eliminado
            if (session('id')) {
                $notificationModel = new NotificationModel();
                $notificationModel->createNotification(
                    session('id'),
                    'Producto eliminado del carrito',
                    "Has eliminado '{$productName}' de tu carrito.",
                    'info',
                    base_url('carrito'),
                    'Ver carrito'
                );
            }
            
            // Actualizar pedido automáticamente
            $this->crearOActualizarPedido();
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Producto eliminado correctamente',
                'newSubtotal' => number_format($this->carritoModel->getTotalCarrito(session('id')), 2),
                'newTotal' => number_format($this->carritoModel->getTotalCarrito(session('id')), 2),
                'newCount' => $this->carritoModel->contarItems(session('id'))
            ]);
            
        } catch (\Exception $e) {
            return $this->response->setJSON(['success' => false, 'error' => 'Error al eliminar el producto']);
        }
    }
    
    public function contarItems()
    {
        if (!session('id')) {
            return $this->response->setJSON(['count' => 0]);
        }
        
        // Limpiar productos eliminados antes de contar
        $this->carritoModel->limpiarProductosEliminados();
        $count = $this->carritoModel->contarItems(session('id'));
        return $this->response->setJSON(['count' => $count]);
    }

    public function actualizarMetodoEntrega()
    {
        if (!session('id')) {
            return $this->response->setJSON(['error' => 'Debes iniciar sesión'])->setStatusCode(401);
        }

        $this->ensureOrderDeliverySchema();

        $payload = $this->request->getJSON(true);
        if (!$payload) {
            $payload = $this->request->getPost() ?? [];
        }

        $method = $payload['method'] ?? 'delivery';
        $method = in_array($method, ['delivery', 'pickup'], true) ? $method : 'delivery';
        $address = trim((string) ($payload['address'] ?? ''));
        $note = trim((string) ($payload['note'] ?? ''));

        if ($method === 'pickup' && $address === '') {
            $address = 'Recoger en tienda';
        } elseif ($method === 'delivery' && $address === '') {
            $address = 'Dirección pendiente';
        }

        session()->set([
            'delivery_method' => $method,
            'delivery_address' => $address,
            'delivery_note' => $note
        ]);

        $orderModel = new OrderModel();
        $existingOrder = $orderModel->where([
            'user_id' => session('id'),
            'status' => 'processing'
        ])->first();

        if ($existingOrder) {
            $orderModel->update($existingOrder['id'], [
                'delivery_method' => $method,
                'delivery_address' => $address,
                'delivery_note' => $note,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'method' => $method,
            'address' => $address,
            'note' => $note
        ]);
    }
    
    /**
     * Crear o actualizar pedido automáticamente cuando se agrega un producto al carrito
     */
    private function crearOActualizarPedido()
    {
        $userId = session('id');
        if (!$userId) return;

        $this->ensureOrderDeliverySchema();
        
        $orderModel = new OrderModel();
        $orderItemModel = new OrderItemModel();
        $productModel = new ProductModel();
        
        $deliveryMethod = session('delivery_method') ?? 'delivery';
        $deliveryAddress = session('delivery_address') ?? ($deliveryMethod === 'pickup' ? 'Recoger en tienda' : 'Dirección pendiente');
        $deliveryNote = session('delivery_note') ?? null;

        // Buscar si ya existe un pedido en proceso para este usuario
        $existingOrder = $orderModel->where([
            'user_id' => $userId,
            'status' => 'processing'
        ])->first();
        
        // Obtener items del carrito (validados)
        $cartItems = $this->carritoModel->getCarritoUsuarioValidado($userId);
        if (empty($cartItems)) return;
        
        // Calcular total (validado)
        $total = $this->carritoModel->getTotalCarritoValidado($userId);
        
        if ($existingOrder) {
            // Actualizar pedido existente
            $orderModel->update($existingOrder['id'], [
                'total' => $total,
                'delivery_method' => $deliveryMethod,
                'delivery_address' => $deliveryAddress,
                'delivery_note' => $deliveryNote,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            
            // Eliminar items anteriores del pedido
            $orderItemModel->deleteOrderItems($existingOrder['id']);
            
            // Agregar nuevos items
            $orderItems = [];
            foreach ($cartItems as $item) {
                $orderItems[] = [
                    'order_id' => $existingOrder['id'],
                    'product_id' => $item['producto_id'],
                    'quantity' => $item['cantidad'],
                    'price' => $item['precio'],
                    'subtotal' => $item['precio'] * $item['cantidad']
                ];
            }
            $orderItemModel->createOrderItems($existingOrder['id'], $orderItems);
            
        } else {
            // Crear nuevo pedido
            $orderData = [
                'user_id' => $userId,
                'total' => $total,
                'status' => 'processing',
                'delivery_method' => $deliveryMethod,
                'delivery_address' => $deliveryAddress,
                'delivery_note' => $deliveryNote,
                'phone' => session('phone') ?? 'Sin teléfono',
                'notes' => 'Pedido creado automáticamente desde el carrito',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            $orderId = $orderModel->insert($orderData);
            
            if ($orderId) {
                // Crear items del pedido
                $orderItems = [];
                foreach ($cartItems as $item) {
                    $orderItems[] = [
                        'order_id' => $orderId,
                        'product_id' => $item['producto_id'],
                        'quantity' => $item['cantidad'],
                        'price' => $item['precio'],
                        'subtotal' => $item['precio'] * $item['cantidad']
                    ];
                }
                $orderItemModel->createOrderItems($orderId, $orderItems);
            }
        }
    }

    /**
     * Asegura que las columnas recientes del pedido existan antes de usarlas.
     */
    private function ensureOrderDeliverySchema(): void
    {
        if (self::$orderSchemaChecked) {
            return;
        }

        try {
            $db = Database::connect();
            $forge = Database::forge();

            $fieldsToAdd = [];

            if (! $db->fieldExists('delivery_method', 'orders')) {
                $fieldsToAdd['delivery_method'] = [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'default'    => 'delivery',
                    'after'      => 'status',
                ];
            }

            if (! $db->fieldExists('delivery_address', 'orders')) {
                $fieldsToAdd['delivery_address'] = [
                    'type'  => 'TEXT',
                    'null'  => true,
                    'after' => 'delivery_method',
                ];
            }

            if (! $db->fieldExists('delivery_note', 'orders')) {
                $fieldsToAdd['delivery_note'] = [
                    'type'  => 'TEXT',
                    'null'  => true,
                    'after' => 'delivery_address',
                ];
            }

            if (! $db->fieldExists('phone', 'orders')) {
                $fieldsToAdd['phone'] = [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => true,
                    'after'      => 'delivery_note',
                ];
            }

            if (! $db->fieldExists('notes', 'orders')) {
                $fieldsToAdd['notes'] = [
                    'type'  => 'TEXT',
                    'null'  => true,
                    'after' => 'phone',
                ];
            }

            if (! empty($fieldsToAdd)) {
                $forge->addColumn('orders', $fieldsToAdd);
            }
            self::$orderSchemaChecked = true;
        } catch (\Throwable $e) {
            log_message('error', 'No se pudo asegurar el esquema de pedidos: ' . $e->getMessage());
            self::$orderSchemaChecked = false;
        }
    }
    
    public function vaciar()
    {
        if (!session('id')) {
            return $this->response->setJSON(['error' => 'Debes iniciar sesión']);
        }
        
        $this->carritoModel->where('usuario_id', session('id'))->delete();
        
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Carrito vaciado correctamente',
            'count' => 0
        ]);
    }
}