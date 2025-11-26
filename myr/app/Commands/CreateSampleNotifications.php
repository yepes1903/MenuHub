<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\NotificationModel;
use App\Models\UserModel;

class CreateSampleNotifications extends BaseCommand
{
    protected $group       = 'MenuHub';
    protected $name        = 'notifications:create-sample';
    protected $description = 'Crea notificaciones de muestra para el sistema';

    public function run(array $params)
    {
        CLI::write('Creando notificaciones de muestra...', 'yellow');

        $notificationModel = new NotificationModel();
        $userModel = new UserModel();

        // Obtener un admin para las notificaciones
        $admin = $userModel->where('role', 'admin')->first();
        
        if (!$admin) {
            CLI::write('No se encontró ningún administrador en el sistema.', 'red');
            return;
        }

        $sampleNotifications = [
            [
                'type' => 'new_store_request',
                'title' => 'Nueva Solicitud de Tienda',
                'message' => 'Se ha recibido una nueva solicitud de tienda "Restaurante El Buen Sabor" que requiere revisión y aprobación.'
            ],
            [
                'type' => 'new_review',
                'title' => 'Nueva Reseña de Producto',
                'message' => 'El usuario Juan Pérez ha dejado una reseña de 5 estrellas para el producto "Pizza Margherita".'
            ],
            [
                'type' => 'new_user',
                'title' => 'Nuevo Usuario Registrado',
                'message' => 'Se ha registrado un nuevo usuario: María González (maria@email.com).'
            ],
            [
                'type' => 'order_update',
                'title' => 'Pedido Actualizado',
                'message' => 'El pedido #12345 ha cambiado de estado a "En preparación".'
            ],
            [
                'type' => 'product_update',
                'title' => 'Producto Actualizado',
                'message' => 'El producto "Hamburguesa Clásica" ha sido actualizado con nuevo precio: $15.000.'
            ],
            [
                'type' => 'system_alert',
                'title' => 'Alerta del Sistema',
                'message' => 'El servidor ha experimentado un pico de tráfico. Se recomienda monitorear el rendimiento.'
            ]
        ];

        $created = 0;
        foreach ($sampleNotifications as $notification) {
            $notificationData = [
                'user_id' => $admin['id'],
                'type' => $notification['type'],
                'title' => $notification['title'],
                'message' => $notification['message'],
                'is_read' => 0
            ];

            if ($notificationModel->insert($notificationData)) {
                $created++;
                CLI::write("✓ Notificación creada: {$notification['title']}", 'green');
            } else {
                CLI::write("✗ Error al crear: {$notification['title']}", 'red');
            }
        }

        CLI::write("Se crearon {$created} notificaciones de muestra.", 'green');
        CLI::write('Puedes ver las notificaciones en el panel de administración.', 'blue');
    }
}