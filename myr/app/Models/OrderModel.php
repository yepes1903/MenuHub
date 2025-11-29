<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id',
        'total',
        'status',
        'delivery_method',
        'delivery_address',
        'delivery_note',
        'phone',
        'notes',
        'created_at',
        'updated_at'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Obtener pedidos con información del usuario
    public function getOrdersWithUser($limit = null)
    {
        $builder = $this->db->table('orders o');
        $builder->select('o.*, u.username, u.email, u.phone as user_phone');
        $builder->join('users u', 'u.id = o.user_id', 'left');
        $builder->orderBy('o.created_at', 'DESC');
        
        if ($limit) {
            $builder->limit($limit);
        }
        
        return $builder->get()->getResultArray();
    }

    // Obtener un pedido con información del usuario
    public function getOrderWithUser($orderId)
    {
        $builder = $this->db->table('orders o');
        $builder->select('o.*, u.username, u.email, u.phone as user_phone');
        $builder->join('users u', 'u.id = o.user_id', 'left');
        $builder->where('o.id', $orderId);
        
        return $builder->get()->getRowArray();
    }

    // Obtener productos de un pedido
    public function getOrderProducts($orderId)
    {
        $builder = $this->db->table('order_items oi');
        $builder->select('oi.*, p.nombre, p.precio, p.imagen');
        $builder->join('productos p', 'p.id = oi.product_id', 'left');
        $builder->where('oi.order_id', $orderId);
        
        return $builder->get()->getResultArray();
    }

    // Obtener estadísticas de pedidos
    public function getOrderStats()
    {
        $stats = [];
        
        // Total de pedidos
        $stats['total_orders'] = $this->countAllResults(false);
        
        // Pedidos por estado
        $stats['pending'] = $this->where('status', 'pending')->countAllResults(false);
        $stats['processing'] = $this->where('status', 'processing')->countAllResults(false);
        $stats['completed'] = $this->where('status', 'completed')->countAllResults(false);
        $stats['cancelled'] = $this->where('status', 'cancelled')->countAllResults(false);
        
        // Ingresos totales
        $builder = $this->db->table('orders');
        $builder->selectSum('total');
        $builder->where('status', 'completed');
        $result = $builder->get()->getRowArray();
        $stats['total_revenue'] = $result['total'] ?? 0;
        
        // Pedidos de hoy
        $today = date('Y-m-d');
        $stats['today_orders'] = $this->where('DATE(created_at)', $today)->countAllResults(false);
        
        return $stats;
    }

    // Actualizar estado del pedido
    public function updateOrderStatus($orderId, $status)
    {
        $allowedStatuses = ['pending', 'processing', 'completed', 'cancelled'];
        
        if (!in_array($status, $allowedStatuses)) {
            return false;
        }
        
        return $this->update($orderId, ['status' => $status]);
    }

    // Obtener pedidos por estado
    public function getOrdersByStatus($status, $limit = null)
    {
        $builder = $this->db->table('orders o');
        $builder->select('o.*, u.username, u.email');
        $builder->join('users u', 'u.id = o.user_id', 'left');
        $builder->where('o.status', $status);
        $builder->orderBy('o.created_at', 'DESC');
        
        if ($limit) {
            $builder->limit($limit);
        }
        
        return $builder->get()->getResultArray();
    }

    // Obtener pedidos por usuario
    public function getOrdersByUser(int $userId, ?int $limit = null): array
    {
        $builder = $this->db->table('orders o');
        $builder->select('o.*');
        $builder->where('o.user_id', $userId);
        $builder->orderBy('o.created_at', 'DESC');
        if ($limit) {
            $builder->limit($limit);
        }
        return $builder->get()->getResultArray();
    }
    
    /**
     * Limpiar items de pedidos que referencian productos eliminados
     */
    public function limpiarItemsProductosEliminados()
    {
        // Eliminar items de pedidos que referencian productos que ya no existen
        $this->db->query("
            DELETE FROM order_items 
            WHERE product_id NOT IN (SELECT id FROM productos)
        ");
        
        return $this->db->affectedRows();
    }
    
    /**
     * Recalcular totales de pedidos que tienen items eliminados
     */
    public function recalcularTotalesPedidos()
    {
        // Obtener pedidos que tienen items eliminados
        $ordersWithDeletedItems = $this->db->query("
            SELECT DISTINCT o.id, o.user_id
            FROM orders o
            LEFT JOIN order_items oi ON o.id = oi.order_id
            WHERE oi.product_id IS NULL
            AND o.status IN ('processing', 'pending')
        ")->getResultArray();
        
        $orderItemModel = new OrderItemModel();
        $updatedCount = 0;
        
        foreach ($ordersWithDeletedItems as $order) {
            // Recalcular total basado en items existentes
            $newTotal = $this->db->query("
                SELECT SUM(oi.subtotal) as total
                FROM order_items oi
                WHERE oi.order_id = ?
            ", [$order['id']])->getRowArray();
            
            $total = $newTotal['total'] ?? 0;
            
            // Actualizar el total del pedido
            $this->update($order['id'], [
                'total' => $total,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            
            $updatedCount++;
        }
        
        return $updatedCount;
    }
    
    /**
     * Limpiar y recalcular pedidos automáticamente
     */
    public function limpiarYRecalcularPedidos()
    {
        // Primero limpiar items de productos eliminados
        $deletedItems = $this->limpiarItemsProductosEliminados();
        
        // Luego recalcular totales
        $updatedOrders = $this->recalcularTotalesPedidos();
        
        return [
            'deleted_items' => $deletedItems,
            'updated_orders' => $updatedOrders
        ];
    }
}
