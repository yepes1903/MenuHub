<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDeliveryMethodToOrders extends Migration
{
    public function up()
    {
        $fields = [
            'delivery_method' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'delivery',
                'after'      => 'status',
            ],
            'delivery_note' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'delivery_address',
            ],
        ];

        $this->forge->addColumn('orders', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('orders', ['delivery_method', 'delivery_note']);
    }
}




