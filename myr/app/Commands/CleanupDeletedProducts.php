<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\CarritoModel;
use App\Models\OrderModel;

class CleanupDeletedProducts extends BaseCommand
{
    protected $group       = 'Database';
    protected $name        = 'cleanup:deleted-products';
    protected $description = 'Limpia carritos y pedidos que contienen productos eliminados';

    public function run(array $params)
    {
        CLI::write('🧹 Iniciando limpieza de productos eliminados...', 'yellow');
        
        try {
            // Limpiar carritos
            $carritoModel = new CarritoModel();
            $carritoEliminados = $carritoModel->limpiarProductosEliminados();
            CLI::write("✅ Items de carrito eliminados: {$carritoEliminados}", 'green');
            
            // Limpiar y recalcular pedidos
            $orderModel = new OrderModel();
            $resultadoPedidos = $orderModel->limpiarYRecalcularPedidos();
            
            CLI::write("✅ Items de pedidos eliminados: {$resultadoPedidos['deleted_items']}", 'green');
            CLI::write("✅ Pedidos recalculados: {$resultadoPedidos['updated_orders']}", 'green');
            
            CLI::write('🎉 Limpieza completada exitosamente!', 'green');
            
        } catch (\Exception $e) {
            CLI::write("❌ Error durante la limpieza: " . $e->getMessage(), 'red');
            return EXIT_ERROR;
        }
        
        return EXIT_SUCCESS;
    }
}





