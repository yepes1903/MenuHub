<?php
namespace App\Models;

use CodeIgniter\Model;

class NotificationModel extends Model
{
    protected $table = 'notifications';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id', 
        'type', 
        'title', 
        'message', 
        'action_url',
        'action_text',
        'is_read', 
        'created_at', 
        'updated_at'
    ];
    protected $returnType = 'array';
    protected $useTimestamps = false;

    protected $validationRules = [
        'user_id' => 'required|numeric',
        'type' => 'required|in_list[info,success,warning,error]',
        'title' => 'required|min_length[3]|max_length[255]',
        'message' => 'required|min_length[5]|max_length[1000]'
    ];

    /**
     * Obtener notificaciones no leídas para un usuario
     */
    public function getUnreadNotifications($user_id, $limit = 10)
    {
        return $this->where('user_id', $user_id)
                   ->where('is_read', 0)
                   ->orderBy('created_at', 'DESC')
                   ->limit($limit)
                   ->find();
    }

    /**
     * Obtener todas las notificaciones para un usuario
     */
    public function getAllNotifications($user_id, $limit = 20, $offset = 0)
    {
        return $this->where('user_id', $user_id)
                   ->orderBy('created_at', 'DESC')
                   ->limit($limit, $offset)
                   ->find();
    }

    /**
     * Obtener notificaciones para un usuario (con paginación)
     */
    public function getUserNotifications($user_id, $limit = 10, $offset = 0)
    {
        return $this->where('user_id', $user_id)
                   ->orderBy('created_at', 'DESC')
                   ->limit($limit, $offset)
                   ->find();
    }

    /**
     * Marcar notificación como leída
     */
    public function markAsRead($notification_id, $user_id)
    {
        return $this->where('id', $notification_id)
                   ->where('user_id', $user_id)
                   ->set('is_read', 1)
                   ->update();
    }

    /**
     * Marcar todas las notificaciones como leídas
     */
    public function markAllAsRead($user_id)
    {
        return $this->where('user_id', $user_id)
                   ->where('is_read', 0)
                   ->set('is_read', 1)
                   ->update();
    }

    /**
     * Contar notificaciones no leídas
     */
    public function countUnread($user_id)
    {
        return $this->where('user_id', $user_id)
                   ->where('is_read', 0)
                   ->countAllResults();
    }

    /**
     * Alias por compatibilidad con llamadas existentes
     */
    public function countUnreadNotifications($user_id)
    {
        return $this->countUnread($user_id);
    }

    /**
     * Crear notificación genérica para un usuario, guardando action_url/text en data
     */
    public function createNotification(int $user_id, string $title, string $message, string $type = 'info', ?string $action_url = null, ?string $action_text = null)
    {
        return $this->insert([
            'user_id' => $user_id,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'action_url' => $action_url,
            'action_text' => $action_text,
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Notificación específica para "producto agregado al carrito"
     */
    public function createCartNotification(int $user_id, string $productName)
    {
        return $this->createNotification(
            $user_id,
            'Producto agregado al carrito',
            "Has agregado '{$productName}' a tu carrito.",
            'info',
            base_url('carrito'),
            'Ver carrito'
        );
    }

    /**
     * Crear notificación para administradores
     */
    public function createAdminNotification($type, $title, $message, $data = null)
    {
        // Obtener todos los administradores
        $userModel = new \App\Models\UserModel();
        $admins = $userModel->where('role', 'admin')->findAll();

        $notifications = [];
        foreach ($admins as $admin) {
            $notifications[] = [
                'user_id' => $admin['id'],
                'type' => $type,
                'title' => $title,
                'message' => $message,
                'data' => $data ? json_encode($data) : null,
                'is_read' => 0,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
        }

        if (!empty($notifications)) {
            return $this->insertBatch($notifications);
        }

        return false;
    }

    /**
     * Crear notificación para un usuario específico
     */
    public function createUserNotification($user_id, $type, $title, $message, $data = null)
    {
        return $this->insert([
            'user_id' => $user_id,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => $data ? json_encode($data) : null,
            'is_read' => 0
        ]);
    }

    /**
     * Obtener estadísticas de notificaciones
     */
    public function getNotificationStats($user_id)
    {
        $total = $this->where('user_id', $user_id)->countAllResults();
        $unread = $this->where('user_id', $user_id)->where('is_read', 0)->countAllResults();
        
        // Contar por tipo
        $byType = [];
        $types = ['new_store_request', 'new_review', 'new_user', 'order_update', 'product_update', 'system_alert'];
        
        foreach ($types as $type) {
            $byType[$type] = $this->where('user_id', $user_id)
                                 ->where('type', $type)
                                 ->where('is_read', 0)
                                 ->countAllResults();
        }

        return [
            'total' => $total,
            'unread' => $unread,
            'by_type' => $byType
        ];
    }

    /**
     * Eliminar notificaciones antiguas (más de 30 días)
     */
    public function cleanupOldNotifications()
    {
        $thirtyDaysAgo = date('Y-m-d H:i:s', strtotime('-30 days'));
        return $this->where('created_at <', $thirtyDaysAgo)->delete();
    }
}