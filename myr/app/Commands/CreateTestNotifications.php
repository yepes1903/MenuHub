<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\AdminNotificationModel;

class CreateTestNotifications extends BaseCommand
{
    protected $group       = 'notifications';
    protected $name        = 'notifications:create-test';
    protected $description = 'Crea notificaciones de prueba para el sistema de admin.';

    public function run(array $params)
    {
        CLI::write('Creando notificaciones de prueba...', 'yellow');

        $notificationModel = new AdminNotificationModel();

        $testNotifications = [
            [
                'type' => 'store_validation',
                'title' => 'Nueva Solicitud de Tienda',
                'message' => 'Se ha recibido una nueva solicitud de tienda "Restaurante El Buen Sabor" que requiere revisión y aprobación.',
                'tienda_id' => 1,
                'is_read' => 0,
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'type' => 'store_validation',
                'title' => 'Tienda en Revisión',
                'message' => 'La tienda "Cafetería Central" ha sido enviada para validación.',
                'tienda_id' => 2,
                'is_read' => 0,
                'created_at' => date('Y-m-d H:i:s', strtotime('-1 hour'))
            ],
            [
                'type' => 'store_approved',
                'title' => 'Tienda Aprobada',
                'message' => 'La tienda "Pizzería La Delicia" ha sido aprobada y está activa.',
                'tienda_id' => 3,
                'is_read' => 1,
                'created_at' => date('Y-m-d H:i:s', strtotime('-2 hours'))
            ],
            [
                'type' => 'store_rejected',
                'title' => 'Tienda Rechazada',
                'message' => 'La tienda "Panadería Artesanal" ha sido rechazada debido a información incompleta.',
                'tienda_id' => 4,
                'is_read' => 0,
                'created_at' => date('Y-m-d H:i:s', strtotime('-3 hours'))
            ],
            [
                'type' => 'store_validation',
                'title' => 'Nueva Solicitud de Tienda',
                'message' => 'Se ha recibido una nueva solicitud de tienda "Sushi Bar Tokyo" que requiere revisión y aprobación.',
                'tienda_id' => 5,
                'is_read' => 0,
                'created_at' => date('Y-m-d H:i:s', strtotime('-30 minutes'))
            ]
        ];

        $created = 0;
        foreach ($testNotifications as $notification) {
            if ($notificationModel->insert($notification)) {
                $created++;
                CLI::write("✓ Notificación creada: {$notification['title']}", 'green');
            } else {
                CLI::write("✗ Error al crear notificación: {$notification['title']}", 'red');
                CLI::write("Errores: " . implode(', ', $notificationModel->errors()), 'red');
            }
        }

        CLI::write("Se crearon {$created} notificaciones de prueba.", 'green');
        CLI::write('Puedes ver las notificaciones en el panel de admin.', 'blue');
    }
}




