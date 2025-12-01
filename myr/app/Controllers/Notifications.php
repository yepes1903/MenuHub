<?php
namespace App\Controllers;

use App\Models\NotificationModel;
use App\Models\UserModel;

class Notifications extends BaseController
{
    protected $notificationModel;
    protected $userModel;

    public function __construct()
    {
        $this->notificationModel = new NotificationModel();
        $this->userModel = new UserModel();
    }

    /**
     * Obtener notificaciones no leídas (AJAX)
     */
    public function getUnread()
    {
        if (!session()->get('logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'No autorizado']);
        }

        $user_id = session()->get('id');
        $notifications = $this->notificationModel->getUnreadNotifications($user_id, 10);
        $count = $this->notificationModel->countUnread($user_id);

        return $this->response->setJSON([
            'success' => true,
            'notifications' => $notifications,
            'count' => $count
        ]);
    }

    /**
     * Obtener todas las notificaciones
     */
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $user_id = session()->get('id');
        $notifications = $this->notificationModel->getAllNotifications($user_id, 50);
        $stats = $this->notificationModel->getNotificationStats($user_id);

        $data = [
            'notifications' => $notifications,
            'stats' => $stats
        ];

        return view('notifications/index', $data);
    }

    /**
     * Marcar notificación como leída
     */
    public function markAsRead($id)
    {
        if (!session()->get('logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'No autorizado']);
        }

        $user_id = session()->get('id');
        $result = $this->notificationModel->markAsRead($id, $user_id);

        if ($result) {
            return $this->response->setJSON(['success' => true]);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Error al marcar como leída']);
        }
    }

    /**
     * Marcar todas las notificaciones como leídas
     */
    public function markAllAsRead()
    {
        if (!session()->get('logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'No autorizado']);
        }

        $user_id = session()->get('id');
        $result = $this->notificationModel->markAllAsRead($user_id);

        if ($result) {
            return $this->response->setJSON(['success' => true]);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Error al marcar como leídas']);
        }
    }

    /**
     * Crear notificación de prueba (solo para admin)
     */
    public function createTest()
    {
        if (session('role') !== 'admin') {
            return $this->response->setJSON(['success' => false, 'message' => 'Solo para administradores']);
        }

        $result = $this->notificationModel->createAdminNotification(
            'new_store_request',
            'Nueva Solicitud de Tienda',
            'Se ha recibido una nueva solicitud de tienda que requiere revisión.',
            ['store_id' => 123, 'store_name' => 'Tienda de Prueba']
        );

        if ($result) {
            return $this->response->setJSON(['success' => true, 'message' => 'Notificación de prueba creada']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Error al crear notificación']);
        }
    }

    /**
     * Obtener estadísticas de notificaciones
     */
    public function getStats()
    {
        if (!session()->get('logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'No autorizado']);
        }

        $user_id = session()->get('id');
        $stats = $this->notificationModel->getNotificationStats($user_id);

        return $this->response->setJSON([
            'success' => true,
            'stats' => $stats
        ]);
    }
}




