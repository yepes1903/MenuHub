<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddStockToProductos extends Migration
{
    public function up()
    {
        $this->forge->addColumn('productos', [
            'stock' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'default' => 0,
                'comment' => 'Cantidad disponible en stock'
            ],
            'stock_minimo' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'default' => 5,
                'comment' => 'Stock mínimo para alertas'
            ],
            'estado_stock' => [
                'type' => 'ENUM',
                'constraint' => ['disponible', 'agotado', 'bajo_stock'],
                'default' => 'disponible',
                'comment' => 'Estado del stock del producto'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('productos', ['stock', 'stock_minimo', 'estado_stock']);
    }
}

