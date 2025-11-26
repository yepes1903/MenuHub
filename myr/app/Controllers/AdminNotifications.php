<?php
namespace App\Controllers;

use App\Models\AdminNotificationModel;

class AdminNotifications extends BaseController
{
    protected $adminNotificationModel;

    public function __construct()
    {
        $this->adminNotificationModel = new AdminNotificationModel();
    }

    /**
     * Obtener notificaciones no leídas (AJAX)
     */
    public function getUnread()
    {
        if (session('role') !== 'admin') {
            return $this->response->setJSON(['success' => false, 'message' => 'Solo para administradores']);
        }

        $notifications = $this->adminNotificationModel->getUnreadNotifications(10);
        $count = $this->adminNotificationModel->countUnread();

        return $this->response->setJSON([
            'success' => true,
            'notifications' => $notifications,
            'count' => $count
        ]);
    }

    /**
     * Página principal de notificaciones de admin
     */
    public function index()
    {
        if (session('role') !== 'admin') {
            return redirect()->to('/quemas')->with('error', 'Solo para administradores');
        }

        $notifications = $this->adminNotificationModel->getAllNotifications(50);
        $stats = $this->adminNotificationModel->getStats();

        $data = [
            'notifications' => $notifications,
            'stats' => $stats
        ];

        return view('admin/notifications', $data);
    }

    /**
     * Marcar notificación como leída
     */
    public function markAsRead($id)
    {
        if (session('role') !== 'admin') {
            return $this->response->setJSON(['success' => false, 'message' => 'Solo para administradores']);
        }

        $result = $this->adminNotificationModel->markAsRead($id);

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
        if (session('role') !== 'admin') {
            return $this->response->setJSON(['success' => false, 'message' => 'Solo para administradores']);
        }

        $result = $this->adminNotificationModel->markAllAsRead();

        if ($result) {
            return $this->response->setJSON(['success' => true]);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Error al marcar como leídas']);
        }
    }

    /**
     * Crear notificación de prueba
     */
    public function createTest()
    {
        if (session('role') !== 'admin') {
            return $this->response->setJSON(['success' => false, 'message' => 'Solo para administradores']);
        }

        $result = $this->adminNotificationModel->createStoreValidationNotification(
            1, 
            'Restaurante de Prueba'
        );

        if ($result) {
            return $this->response->setJSON(['success' => true, 'message' => 'Notificación de prueba creada']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Error al crear notificación']);
        }
    }

    /**
     * Obtener estadísticas
     */
    public function getStats()
    {
        if (session('role') !== 'admin') {
            return $this->response->setJSON(['success' => false, 'message' => 'Solo para administradores']);
        }

        $stats = $this->adminNotificationModel->getStats();

        return $this->response->setJSON([
            'success' => true,
            'stats' => $stats
        ]);
    }
}




