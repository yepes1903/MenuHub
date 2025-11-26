<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTiendaIdToReviews extends Migration
{
    public function up()
    {
        $this->forge->addColumn('reviews', [
            'tienda_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
                'after' => 'product_id',
                'comment' => 'ID de la tienda para reseñas de locales'
            ],
            'review_type' => [
                'type' => 'ENUM',
                'constraint' => ['product', 'tienda'],
                'default' => 'product',
                'after' => 'tienda_id',
                'comment' => 'Tipo de reseña: producto o tienda'
            ]
        ]);

        // Agregar índice para mejorar consultas
        $this->forge->addKey('tienda_id');
        $this->forge->addKey('review_type');
    }

    public function down()
    {
        $this->forge->dropColumn('reviews', ['tienda_id', 'review_type']);
    }
}
