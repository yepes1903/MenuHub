<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use Config\Database;

class CreateAdminNotificationsTable extends Migration
{
    public function up()
    {
        $db = Database::connect();

        if ($db->tableExists('admin_notifications')) {
            return;
        }

        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'type' => [
                'type' => 'ENUM',
                'constraint' => ['store_validation', 'store_approved', 'store_rejected'],
                'default' => 'store_validation',
            ],
            'title' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'message' => [
                'type' => 'TEXT',
            ],
            'tienda_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
            ],
            'is_read' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 0,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('type');
        $this->forge->addKey('is_read');
        $this->forge->addKey('created_at');
        $this->forge->addKey('tienda_id');
        
        $this->forge->addForeignKey('tienda_id', 'tiendas', 'id', 'CASCADE', 'CASCADE');
        
        $this->forge->createTable('admin_notifications');
    }

    public function down()
    {
        $db = Database::connect();

        if (! $db->tableExists('admin_notifications')) {
            return;
        }

        $this->forge->dropTable('admin_notifications');
    }
}




