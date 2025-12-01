<?php
namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\CarritoModel;
use App\Models\ProductModel;
use App\Models\PaymentModel;
use App\Models\NotificationModel;
use App\Services\EmailService;

class Payments extends Controller
{
    public function page()
    {
        if (!session('id')) {
            return redirect()->to('/login')->with('error', 'Debes iniciar sesión');
        }

        // Obtener dirección del usuario si no hay una dirección de envío guardada
        $userAddress = session('adress') ?? '';
        $deliveryAddress = session('delivery_address') ?? $userAddress;
        
        // Si hay una dirección de envío guardada, usarla; si no, usar la del usuario
        if (empty(session('delivery_address')) && !empty($userAddress)) {
            session()->set('delivery_address', $userAddress);
        }

        // Opcional: asegurar que exista/actualizar un pedido en processing aquí si se desea
        return view('payments/checkout', [
            'userAddress' => $userAddress
        ]);
    }

    public function summary()
    {
        if (!session('id')) {
            return $this->response->setJSON(['error' => 'No autenticado'])->setStatusCode(401);
        }
        $userId = (int) session('id');

        $payload = $this->request->getJSON(true);
        if (!$payload) {
            $payload = $this->request->getPost() ?? [];
        }

        $deliveryMethod = $payload['delivery_method'] ?? session('delivery_method') ?? 'delivery';
        $deliveryNote = $payload['delivery_note'] ?? session('delivery_note') ?? null;
        $deliveryAddress = $payload['delivery_address'] ?? session('delivery_address') ?? null;

        if ($deliveryMethod === 'pickup' && empty($deliveryAddress)) {
            $deliveryAddress = 'Recoger en tienda';
        } elseif (empty($deliveryAddress)) {
            $deliveryAddress = 'Dirección pendiente';
        }

        session()->set([
            'delivery_method' => $deliveryMethod,
            'delivery_note' => $deliveryNote,
            'delivery_address' => $deliveryAddress
        ]);
        $orderModel = new OrderModel();
        $orderItemModel = new OrderItemModel();
        $carritoModel = new CarritoModel();

        $order = $orderModel->where(['user_id' => $userId, 'status' => 'processing'])->first();
        $items = [];
        $total = 0;

        if ($order) {
            $items = $orderItemModel->getOrderItems($order['id']);
            foreach ($items as $it) {
                $total += (float) ($it['subtotal'] ?? ((float)($it['price'] ?? 0) * (int)($it['quantity'] ?? 0)));
            }
        } else {
            $cart = $carritoModel->getCarritoUsuario($userId);
            foreach ($cart as $ci) {
                $items[] = [
                    'product_id' => $ci['producto_id'],
                    'nombre' => $ci['nombre'] ?? 'Producto',
                    'quantity' => (int) $ci['cantidad'],
                    'price' => (float) $ci['precio'],
                    'subtotal' => (float) $ci['precio'] * (int) $ci['cantidad'],
                    'imagen' => $ci['imagen'] ?? null,
                ];
                $total += (float) $ci['precio'] * (int) $ci['cantidad'];
            }
        }

        $response = [
            'success' => true,
            'items' => $items,
            'total' => $total,
            'delivery_method' => $order['delivery_method'] ?? session('delivery_method') ?? 'delivery',
            'delivery_address' => $order['delivery_address'] ?? session('delivery_address') ?? '',
            'delivery_note' => $order['delivery_note'] ?? session('delivery_note') ?? '',
        ];

        return $this->response->setJSON($response);
    }

    public function checkout()
    {
        if (!session('id')) {
            return $this->response->setJSON(['error' => 'Debes iniciar sesión'])->setStatusCode(401);
        }

        $userId = (int) session('id');

        $payload = $this->request->getJSON(true);
        if (!$payload) {
            $payload = $this->request->getPost() ?? [];
        }

        $deliveryMethod = $payload['delivery_method'] ?? session('delivery_method') ?? 'delivery';
        $deliveryNote = $payload['delivery_note'] ?? session('delivery_note') ?? null;
        $deliveryAddress = $payload['delivery_address'] ?? session('delivery_address') ?? null;

        if ($deliveryMethod === 'pickup' && empty($deliveryAddress)) {
            $deliveryAddress = 'Recoger en tienda';
        } elseif (empty($deliveryAddress)) {
            $deliveryAddress = 'Dirección pendiente';
        }

        session()->set([
            'delivery_method' => $deliveryMethod,
            'delivery_note' => $deliveryNote,
            'delivery_address' => $deliveryAddress
        ]);

        $orderModel = new OrderModel();
        $orderItemModel = new OrderItemModel();
        $carritoModel = new CarritoModel();
        $productModel = new ProductModel();
        $paymentModel = new PaymentModel();

         // Obtener pedido en proceso o crearlo desde el carrito si no existe
        $order = $orderModel->where(['user_id' => $userId, 'status' => 'processing'])->first();

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            if (!$order) {
                // Construir pedido desde carrito actual
                $cartItems = $carritoModel->getCarritoUsuario($userId);
                if (empty($cartItems)) {
                    throw new \RuntimeException('No hay pedido ni productos en el carrito');
                }
                $total = 0;
                foreach ($cartItems as $ci) {
                    $total += (float) $ci['precio'] * (int) $ci['cantidad'];
                }

                $orderId = $orderModel->insert([
                    'user_id' => $userId,
                    'total' => $total,
                    'status' => 'processing',
                    'delivery_method' => $deliveryMethod,
                    'delivery_address' => $deliveryAddress,
                    'delivery_note' => $deliveryNote,
                    'phone' => session('phone') ?? 'Sin teléfono',
                    'notes' => 'Pedido creado automáticamente en checkout',
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
                if (!$orderId) {
                    throw new \RuntimeException('No se pudo crear el pedido');
                }

                $dataItems = [];
                foreach ($cartItems as $ci) {
                    $dataItems[] = [
                        'order_id' => $orderId,
                        'product_id' => $ci['producto_id'],
                        'quantity' => (int) $ci['cantidad'],
                        'price' => (float) $ci['precio'],
                        'subtotal' => (float) $ci['precio'] * (int) $ci['cantidad']
                    ];
                }
                if ($dataItems) {
                    $orderItemModel->insertBatch($dataItems);
                }

                $order = $orderModel->find($orderId);
            }
            // Cargar items de la orden (reconstruidos desde carrito si no existieran)
            $items = $orderItemModel->where('order_id', $order['id'])->findAll();
            if (empty($items)) {
                // reconstruir desde carrito validado
                $cartItems = $carritoModel->getCarritoUsuario($userId);
                if (empty($cartItems)) {
                    throw new \RuntimeException('El carrito está vacío');
                }
                $dataItems = [];
                foreach ($cartItems as $ci) {
                    $dataItems[] = [
                        'order_id' => $order['id'],
                        'product_id' => $ci['producto_id'],
                        'quantity' => (int) $ci['cantidad'],
                        'price' => (float) $ci['precio'],
                        'subtotal' => (float) $ci['precio'] * (int) $ci['cantidad']
                    ];
                }
                if ($dataItems) {
                    $orderItemModel->insertBatch($dataItems);
                    $items = $orderItemModel->where('order_id', $order['id'])->findAll();
                }
            }

            if (empty($items)) {
                throw new \RuntimeException('No se pudieron cargar los productos del pedido');
            }

            // Asegurar total de la orden
            $computedTotal = 0;
            foreach ($items as $it) {
                $computedTotal += (float) ($it['subtotal'] ?? ((float)$it['price'] * (int)$it['quantity']));
            }
            if (empty($order['total']) || (float)$order['total'] <= 0) {
                $order['total'] = $computedTotal;
                $orderModel->update($order['id'], [
                    'total' => $computedTotal,
                    'delivery_method' => $deliveryMethod,
                    'delivery_address' => $deliveryAddress,
                    'delivery_note' => $deliveryNote,
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
            } else {
                $orderModel->update($order['id'], [
                    'delivery_method' => $deliveryMethod,
                    'delivery_address' => $deliveryAddress,
                    'delivery_note' => $deliveryNote,
                ]);
            }

            // Validar stock
            foreach ($items as $item) {
                $producto = $productModel->find($item['product_id']);
                if (!$producto) {
                    throw new \RuntimeException('Producto no encontrado');
                }
                if ((int) $producto['stock'] < (int) $item['quantity']) {
                    throw new \RuntimeException('Stock insuficiente para ' . ($producto['nombre'] ?? ('ID ' . $item['product_id'])));
                }
            }

            // Descontar stock
            foreach ($items as $item) {
                $ok = $productModel->reducirStock((int) $item['product_id'], (int) $item['quantity']);
                if (!$ok) {
                    throw new \RuntimeException('No se pudo descontar stock');
                }
            }

            // Simular pago (tarjeta aleatoria)
            $brands = ['Visa','Mastercard','Amex'];
            $brand = $brands[array_rand($brands)];
            $last4 = str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
            $authCode = strtoupper(bin2hex(random_bytes(4)));

            // Registrar pago
            $paymentId = $paymentModel->insert([
                'order_id' => (int) $order['id'],
                'user_id' => $userId,
                'amount' => (float) $order['total'],
                'status' => 'approved',
                'card_brand' => $brand,
                'card_last4' => $last4,
                'authorization_code' => $authCode,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            if (!$paymentId) {
                $modelErrors = $paymentModel->errors();
                $dbError = $paymentModel->db->error();
                $msg = 'No se pudo registrar el pago';
                if (!empty($modelErrors)) {
                    $msg .= ' (validación: ' . json_encode($modelErrors) . ')';
                }
                if (!empty($dbError['message'])) {
                    $msg .= ' (db: ' . $dbError['message'] . ')';
                }
                throw new \RuntimeException($msg);
            }

            // Completar pedido
            $orderModel->update($order['id'], [
                'status' => 'completed',
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            // Vaciar carrito del usuario
            $carritoModel->where('usuario_id', $userId)->delete();

            $db->transCommit();

            $invoiceUrl = base_url('payments/invoice/' . (int) $order['id']);
            $invoicePdfUrl = base_url('payments/invoice/' . (int) $order['id'] . '/pdf');

            // Preparar datos completos del pedido
            $orderDetails = $orderModel->getOrderWithUser($order['id']);
            $itemsWithProducts = $orderItemModel->getOrderItems($order['id']);
            $paymentData = $paymentModel->find($paymentId) ?? [
                'card_brand' => $brand,
                'card_last4' => $last4,
                'authorization_code' => $authCode,
                'amount' => (float) $order['total'],
                'status' => 'approved',
            ];

            // Enviar correo al usuario
            if ($orderDetails && !empty($orderDetails['email'])) {
                try {
                    $emailService = new EmailService();
                    $emailService->sendOrderConfirmation(
                        $orderDetails['email'],
                        $orderDetails['username'] ?? '',
                        $orderDetails,
                        $itemsWithProducts,
                        $paymentData,
                        $invoiceUrl
                    );
                } catch (\Throwable $mailException) {
                    log_message('error', 'No se pudo enviar la confirmación de compra: ' . $mailException->getMessage());
                }
            }

            // Calcular total con envío (igual que en invoice)
            $deliveryMethod = $order['delivery_method'] ?? 'delivery';
            $shippingCost = 0;
            if ($deliveryMethod === 'delivery') {
                mt_srand((int) $order['id']);
                $shippingCost = mt_rand(0, 10000);
                mt_srand();
            }
            $totalWithShipping = (float) $order['total'] + $shippingCost;

            // Crear notificación para el usuario
            try {
                $notificationModel = new NotificationModel();
                $notificationModel->createNotification(
                    $userId,
                    'Compra completada',
                    'Tu pedido #' . (int) $order['id'] . ' ha sido confirmado por $' . number_format($totalWithShipping, 2),
                    'success',
                    $invoiceUrl,
                    'Ver factura'
                );
            } catch (\Throwable $notificationException) {
                log_message('error', 'No se pudo crear la notificación de compra: ' . $notificationException->getMessage());
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Pago aprobado y pedido completado',
                'receipt' => [
                    'payment_id' => (int) $paymentId,
                    'order_id' => (int) $order['id'],
                    'amount' => (float) $order['total'],
                    'card' => $brand . ' •••• ' . $last4,
                    'authorization_code' => $authCode
                ],
                'delivery_method' => $deliveryMethod,
                'invoice_url' => $invoiceUrl,
                'invoice_pdf_url' => $invoicePdfUrl
            ]);
        } catch (\Throwable $e) {
            $db->transRollback();
            return $this->response->setJSON([
                'error' => $e->getMessage()
            ])->setStatusCode(400);
        }
    }

    public function invoice($orderId)
    {
        if (!session('id')) {
            return redirect()->to('/login');
        }
        $orderModel = new OrderModel();
        $orderItemModel = new OrderItemModel();
        $paymentModel = new PaymentModel();

        $order = $orderModel->getOrderWithUser($orderId);
        if (!$order || (int)$order['user_id'] !== (int)session('id')) {
            return redirect()->to('/carrito');
        }
        $items = $orderItemModel->getOrderItems($orderId);
        $payment = $paymentModel->where('order_id', $orderId)->orderBy('id', 'DESC')->first();

        // Calcular subtotal de productos
        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += (float) ($item['subtotal'] ?? ((float)$item['price'] * (int)$item['quantity']));
        }

        // Calcular costo de envío (aleatorio pero consistente basado en el ID de la orden)
        $deliveryMethod = $order['delivery_method'] ?? 'delivery';
        $shippingCost = 0;
        if ($deliveryMethod === 'delivery') {
            // Usar el ID de la orden como semilla para generar un costo de envío consistente
            mt_srand((int)$orderId);
            $shippingCost = mt_rand(0, 10000);
            mt_srand(); // Restaurar semilla aleatoria
        }

        // Calcular total (subtotal + envío)
        $total = $subtotal + $shippingCost;

        return view('payments/invoice', [
            'order' => $order,
            'items' => $items,
            'payment' => $payment,
            'subtotal' => $subtotal,
            'shippingCost' => $shippingCost,
            'total' => $total
        ]);
    }

    public function invoicePdf($orderId)
    {
        if (!session('id')) {
            return redirect()->to('/login');
        }

        $orderModel = new OrderModel();
        $orderItemModel = new OrderItemModel();
        $paymentModel = new PaymentModel();

        $order = $orderModel->getOrderWithUser($orderId);
        if (!$order || (int)$order['user_id'] !== (int)session('id')) {
            return redirect()->to('/carrito');
        }
        $items = $orderItemModel->getOrderItems($orderId);
        $payment = $paymentModel->where('order_id', $orderId)->orderBy('id', 'DESC')->first();

        // Calcular subtotal de productos
        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += (float) ($item['subtotal'] ?? ((float)$item['price'] * (int)$item['quantity']));
        }

        // Calcular costo de envío (aleatorio pero consistente basado en el ID de la orden)
        $deliveryMethod = $order['delivery_method'] ?? 'delivery';
        $shippingCost = 0;
        if ($deliveryMethod === 'delivery') {
            // Usar el ID de la orden como semilla para generar un costo de envío consistente
            mt_srand((int)$orderId);
            $shippingCost = mt_rand(0, 10000);
            mt_srand(); // Restaurar semilla aleatoria
        }

        // Calcular total (subtotal + envío)
        $total = $subtotal + $shippingCost;

        $html = view('payments/invoice_pdf', [
            'order' => $order,
            'items' => $items,
            'payment' => $payment,
            'subtotal' => $subtotal,
            'shippingCost' => $shippingCost,
            'total' => $total
        ]);

        // Generar PDF con Dompdf
        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="factura_' . $orderId . '.pdf"')
            ->setBody($dompdf->output());
    }
}


