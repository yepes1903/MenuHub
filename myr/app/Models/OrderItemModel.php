<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderItemModel extends Model
{
    protected $table = 'order_items';
    protected $primaryKey = 'id';
    protected $allowedFields = ['order_id', 'product_id', 'quantity', 'price', 'subtotal'];
    protected $useTimestamps = false;

    // Obtener items de un pedido
    public function getOrderItems($orderId)
    {
        $builder = $this->db->table('order_items oi');
        $builder->select('oi.*, p.nombre, p.imagen');
        $builder->join('productos p', 'p.id = oi.product_id', 'left');
        $builder->where('oi.order_id', $orderId);
        
        return $builder->get()->getResultArray();
    }

    // Crear items de pedido
    public function createOrderItems($orderId, $items)
    {
        $data = [];
        foreach ($items as $item) {
            $data[] = [
                'order_id' => $orderId,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'subtotal' => $item['quantity'] * $item['price']
            ];
        }
        
        return $this->insertBatch($data);
    }

    // Eliminar items de un pedido
    public function deleteOrderItems($orderId)
    {
        return $this->where('order_id', $orderId)->delete();
    }
}
