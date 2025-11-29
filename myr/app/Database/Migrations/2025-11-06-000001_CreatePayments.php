<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use Config\Database;

class CreatePayments extends Migration
{
    public function up()
    {
        $db = Database::connect();

        if ($db->tableExists('payments')) {
            return;
        }

        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'order_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => false,
            ],
            'user_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => false,
            ],
            'amount' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
                'null' => false,
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['approved','declined','pending'],
                'default' => 'approved',
            ],
            'card_brand' => [
                'type' => 'VARCHAR',
                'constraint' => 32,
                'null' => true,
            ],
            'card_last4' => [
                'type' => 'VARCHAR',
                'constraint' => 4,
                'null' => true,
            ],
            'authorization_code' => [
                'type' => 'VARCHAR',
                'constraint' => 32,
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('order_id');
        $this->forge->addKey('user_id');
        $this->forge->createTable('payments');
    }

    public function down()
    {
        $db = Database::connect();

        if (! $db->tableExists('payments')) {
            return;
        }

        $this->forge->dropTable('payments');
    }
}


