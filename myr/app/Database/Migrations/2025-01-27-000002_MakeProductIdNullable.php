<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class MakeProductIdNullable extends Migration
{
    public function up()
    {
        // Hacer que product_id sea nullable
        $this->forge->modifyColumn('reviews', [
            'product_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
                'comment' => 'ID del producto (nullable para reseñas de tiendas)'
            ]
        ]);
    }

    public function down()
    {
        // Revertir el cambio
        $this->forge->modifyColumn('reviews', [
            'product_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => false,
                'comment' => 'ID del producto'
            ]
        ]);
    }
}
