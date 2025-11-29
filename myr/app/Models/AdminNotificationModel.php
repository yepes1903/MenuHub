<?php
namespace App\Models;

use CodeIgniter\Model;

class AdminNotificationModel extends Model
{
    protected $table = 'admin_notifications';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'type', 
        'title', 
        'message', 
        'tienda_id',
        'is_read', 
        'created_at'
    ];
    protected $returnType = 'array';
    protected $useTimestamps = false;

    protected $validationRules = [
        'type' => 'required|in_list[store_validation,store_approved,store_rejected]',
        'title' => 'required|min_length[3]|max_length[255]',
        'message' => 'required|min_length[5]|max_length[1000]',
        'tienda_id' => 'permit_empty|numeric'
    ];

    /**
     * Obtener notificaciones no leídas
     */
    public function getUnreadNotifications($limit = 10)
    {
        return $this->where('is_read', 0)
                   ->orderBy('created_at', 'DESC')
                   ->limit($limit)
                   ->find();
    }

    /**
     * Obtener todas las notificaciones
     */
    public function getAllNotifications($limit = 20, $offset = 0)
    {
        return $this->orderBy('created_at', 'DESC')
                   ->limit($limit, $offset)
                   ->find();
    }

    /**
     * Marcar notificación como leída
     */
    public function markAsRead($notification_id)
    {
        return $this->where('id', $notification_id)
                   ->set('is_read', 1)
                   ->update();
    }

    /**
     * Marcar todas las notificaciones como leídas
     */
    public function markAllAsRead()
    {
        return $this->where('is_read', 0)
                   ->set('is_read', 1)
                   ->update();
    }

    /**
     * Contar notificaciones no leídas
     */
    public function countUnread()
    {
        return $this->where('is_read', 0)->countAllResults();
    }

    /**
     * Crear notificación de solicitud de tienda
     */
    public function createStoreValidationNotification($tienda_id, $tienda_nombre)
    {
        return $this->insert([
            'type' => 'store_validation',
            'title' => 'Nueva Solicitud de Tienda',
            'message' => "La tienda '{$tienda_nombre}' está en etapa de validación y requiere aprobación.",
            'tienda_id' => $tienda_id,
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Crear notificación de tienda aprobada
     */
    public function createStoreApprovedNotification($tienda_id, $tienda_nombre)
    {
        return $this->insert([
            'type' => 'store_approved',
            'title' => 'Tienda Aprobada',
            'message' => "La tienda '{$tienda_nombre}' ha sido aprobada y está activa.",
            'tienda_id' => $tienda_id,
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Crear notificación de tienda rechazada
     */
    public function createStoreRejectedNotification($tienda_id, $tienda_nombre)
    {
        return $this->insert([
            'type' => 'store_rejected',
            'title' => 'Tienda Rechazada',
            'message' => "La tienda '{$tienda_nombre}' ha sido rechazada.",
            'tienda_id' => $tienda_id,
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Obtener estadísticas
     */
    public function getStats()
    {
        $total = $this->countAllResults();
        $unread = $this->where('is_read', 0)->countAllResults();
        
        // Contar por tipo
        $pending = $this->where('type', 'store_validation')->where('is_read', 0)->countAllResults();
        $approved = $this->where('type', 'store_approved')->countAllResults();
        $rejected = $this->where('type', 'store_rejected')->countAllResults();

        return [
            'total' => $total,
            'unread' => $unread,
            'pending_validation' => $pending,
            'approved' => $approved,
            'rejected' => $rejected
        ];
    }
}




