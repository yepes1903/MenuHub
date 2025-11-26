<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\AdminNotificationModel;

class CreateAdminNotifications extends BaseCommand
{
    protected $group       = 'MenuHub';
    protected $name        = 'admin-notifications:create-sample';
    protected $description = 'Crea notificaciones de muestra para el admin';

    public function run(array $params)
    {
        CLI::write('Creando notificaciones de muestra para admin...', 'yellow');

        $adminNotificationModel = new AdminNotificationModel();

        $sampleNotifications = [
            [
                'type' => 'store_validation',
                'title' => 'Nueva Solicitud de Tienda',
                'message' => 'La tienda "Restaurante El Buen Sabor" está en etapa de validación y requiere aprobación.',
                'tienda_id' => 1
            ],
            [
                'type' => 'store_validation',
                'title' => 'Nueva Solicitud de Tienda',
                'message' => 'La tienda "Pizzería Italiana" está en etapa de validación y requiere aprobación.',
                'tienda_id' => 2
            ],
            [
                'type' => 'store_approved',
                'title' => 'Tienda Aprobada',
                'message' => 'La tienda "Café Central" ha sido aprobada y está activa.',
                'tienda_id' => 3
            ],
            [
                'type' => 'store_rejected',
                'title' => 'Tienda Rechazada',
                'message' => 'La tienda "Restaurante XYZ" ha sido rechazada por documentación incompleta.',
                'tienda_id' => 4
            ]
        ];

        $created = 0;
        foreach ($sampleNotifications as $notification) {
            $notificationData = [
                'type' => $notification['type'],
                'title' => $notification['title'],
                'message' => $notification['message'],
                'tienda_id' => $notification['tienda_id'],
                'is_read' => 0,
                'created_at' => date('Y-m-d H:i:s')
            ];

            if ($adminNotificationModel->insert($notificationData)) {
                $created++;
                CLI::write("✓ Notificación creada: {$notification['title']}", 'green');
            } else {
                CLI::write("✗ Error al crear: {$notification['title']}", 'red');
            }
        }

        CLI::write("Se crearon {$created} notificaciones de muestra para admin.", 'green');
        CLI::write('Puedes ver las notificaciones en el panel de administración.', 'blue');
    }
}




