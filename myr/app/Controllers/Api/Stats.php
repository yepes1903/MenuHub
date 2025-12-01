<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\ProductModel;
use App\Models\TiendaModel;
use App\Models\OrderModel;

/**
 * Microservicio de Estadísticas
 * 
 * API REST simple que proporciona estadísticas básicas de la aplicación
 * Endpoint: /api/stats
 */
class Stats extends BaseController
{
    protected $userModel;
    protected $productModel;
    protected $tiendaModel;
    protected $orderModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->productModel = new ProductModel();
        $this->tiendaModel = new TiendaModel();
        $this->orderModel = new OrderModel();
    }

    /**
     * Obtiene estadísticas generales de la aplicación
     * GET /api/stats
     */
    public function index()
    {
        try {
            // Estadísticas básicas
            $stats = [
                'status' => 'success',
                'timestamp' => date('Y-m-d H:i:s'),
                'data' => [
                    'users' => [
                        'total' => $this->getTotalUsers(),
                        'active_today' => $this->getActiveUsersToday(),
                    ],
                    'stores' => [
                        'total' => $this->getTotalStores(),
                        'active' => $this->getActiveStores(),
                    ],
                    'products' => [
                        'total' => $this->getTotalProducts(),
                        'available' => $this->getAvailableProducts(),
                    ],
                    'orders' => [
                        'total' => $this->getTotalOrders(),
                        'today' => $this->getOrdersToday(),
                    ],
                ],
                'system' => [
                    'php_version' => PHP_VERSION,
                    'environment' => ENVIRONMENT,
                    'server_time' => date('Y-m-d H:i:s'),
                ]
            ];

            return $this->response
                ->setStatusCode(200)
                ->setContentType('application/json')
                ->setJSON($stats);

        } catch (\Exception $e) {
            return $this->response
                ->setStatusCode(500)
                ->setContentType('application/json')
                ->setJSON([
                    'status' => 'error',
                    'message' => 'Error al obtener estadísticas',
                    'error' => $e->getMessage()
                ]);
        }
    }

    /**
     * Health check del microservicio
     * GET /api/stats/health
     */
    public function health()
    {
        $health = [
            'status' => 'healthy',
            'timestamp' => date('Y-m-d H:i:s'),
            'service' => 'Stats Microservice',
            'version' => '1.0.0',
            'checks' => [
                'database' => $this->checkDatabase(),
                'memory' => $this->checkMemory(),
            ]
        ];

        return $this->response
            ->setContentType('application/json')
            ->setJSON($health);
    }

    /**
     * Estadísticas de usuarios
     * GET /api/stats/users
     */
    public function users()
    {
        try {
            $stats = [
                'status' => 'success',
                'data' => [
                    'total' => $this->getTotalUsers(),
                    'by_role' => $this->getUsersByRole(),
                    'active_today' => $this->getActiveUsersToday(),
                    'new_this_week' => $this->getNewUsersThisWeek(),
                ]
            ];

            return $this->response
                ->setContentType('application/json')
                ->setJSON($stats);

        } catch (\Exception $e) {
            return $this->response
                ->setStatusCode(500)
                ->setContentType('application/json')
                ->setJSON([
                    'status' => 'error',
                    'message' => $e->getMessage()
                ]);
        }
    }

    /**
     * Estadísticas de tiendas
     * GET /api/stats/stores
     */
    public function stores()
    {
        try {
            $stats = [
                'status' => 'success',
                'data' => [
                    'total' => $this->getTotalStores(),
                    'active' => $this->getActiveStores(),
                    'pending' => $this->getPendingStores(),
                    'by_category' => $this->getStoresByCategory(),
                ]
            ];

            return $this->response
                ->setContentType('application/json')
                ->setJSON($stats);

        } catch (\Exception $e) {
            return $this->response
                ->setStatusCode(500)
                ->setContentType('application/json')
                ->setJSON([
                    'status' => 'error',
                    'message' => $e->getMessage()
                ]);
        }
    }

    // ==================== Métodos privados ====================

    private function getTotalUsers(): int
    {
        return $this->userModel->countAllResults();
    }

    private function getActiveUsersToday(): int
    {
        $today = date('Y-m-d');
        // Aproximación: usuarios que podrían estar activos
        // En un caso real, esto buscaría en logs o tabla de sesiones
        return 0; // Placeholder
    }

    private function getTotalStores(): int
    {
        return $this->tiendaModel->countAllResults();
    }

    private function getActiveStores(): int
    {
        return $this->tiendaModel->where('estado', 'activo')->countAllResults();
    }

    private function getPendingStores(): int
    {
        return $this->tiendaModel->where('estado', 'pendiente')->countAllResults();
    }

    private function getTotalProducts(): int
    {
        return $this->productModel->countAllResults();
    }

    private function getAvailableProducts(): int
    {
        return $this->productModel->where('stock >', 0)->countAllResults();
    }

    private function getTotalOrders(): int
    {
        return $this->orderModel->countAllResults();
    }

    private function getOrdersToday(): int
    {
        $today = date('Y-m-d');
        return $this->orderModel
            ->like('created_at', $today, 'after')
            ->countAllResults();
    }

    private function getUsersByRole(): array
    {
        $db = \Config\Database::connect();
        $builder = $db->table('users');
        $builder->select('role, COUNT(*) as count');
        $builder->groupBy('role');
        $results = $builder->get()->getResultArray();
        
        $byRole = [];
        foreach ($results as $row) {
            $byRole[$row['role']] = (int)$row['count'];
        }
        
        return $byRole;
    }

    private function getNewUsersThisWeek(): int
    {
        $weekAgo = date('Y-m-d', strtotime('-7 days'));
        // Asumiendo que hay una columna created_at o similar
        // Esto es un placeholder
        return 0;
    }

    private function getStoresByCategory(): array
    {
        $db = \Config\Database::connect();
        $builder = $db->table('tiendas');
        $builder->select('categoria, COUNT(*) as count');
        $builder->where('estado', 'activo');
        $builder->groupBy('categoria');
        $results = $builder->get()->getResultArray();
        
        $byCategory = [];
        foreach ($results as $row) {
            $byCategory[$row['categoria']] = (int)$row['count'];
        }
        
        return $byCategory;
    }

    private function checkDatabase(): string
    {
        try {
            $db = \Config\Database::connect();
            $db->query('SELECT 1');
            return 'connected';
        } catch (\Exception $e) {
            return 'disconnected';
        }
    }

    private function checkMemory(): array
    {
        return [
            'usage' => round(memory_get_usage(true) / 1024 / 1024, 2) . ' MB',
            'peak' => round(memory_get_peak_usage(true) / 1024 / 1024, 2) . ' MB',
            'limit' => ini_get('memory_limit'),
        ];
    }
}




