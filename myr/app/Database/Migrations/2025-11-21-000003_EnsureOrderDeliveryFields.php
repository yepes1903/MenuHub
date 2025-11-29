<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use Config\Database;

class EnsureOrderDeliveryFields extends Migration
{

    public function up()
    {
        $db = Database::connect();
        $fieldsToAdd = [];

        if (! $db->fieldExists('delivery_method', 'orders')) {
            $fieldsToAdd['delivery_method'] = [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'delivery',
                'after'      => 'status',
            ];
        }

        if (! $db->fieldExists('delivery_address', 'orders')) {
            $fieldsToAdd['delivery_address'] = [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'delivery_method',
            ];
        }

        if (! $db->fieldExists('delivery_note', 'orders')) {
            $fieldsToAdd['delivery_note'] = [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'delivery_address',
            ];
        }

        if (! $db->fieldExists('phone', 'orders')) {
            $fieldsToAdd['phone'] = [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
                'after'      => 'delivery_note',
            ];
        }

        if (! $db->fieldExists('notes', 'orders')) {
            $fieldsToAdd['notes'] = [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'phone',
            ];
        }

        if (! empty($fieldsToAdd)) {
            $this->forge->addColumn('orders', $fieldsToAdd);
        }
    }

    public function down()
    {
        // No revert action to avoid dropping columnas que puedan existir previamente.
    }
}

