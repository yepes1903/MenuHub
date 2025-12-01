<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTiendaIdToProducts extends Migration
{
    public function up()
    {
        // Agregar columna tienda_id
        $this->forge->addColumn('productos', [
            'tienda_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
                'after' => 'id'
            ]
        ]);

        // Agregar índice y clave foránea mediante ALTER TABLE para compatibilidad
        $this->db->query('CREATE INDEX idx_productos_tienda_id ON productos(tienda_id)');
        $this->db->query('ALTER TABLE productos\n            ADD CONSTRAINT fk_productos_tienda\n            FOREIGN KEY (tienda_id) REFERENCES tiendas(id)\n            ON UPDATE CASCADE ON DELETE CASCADE');
    }

    public function down()
    {
        // Eliminar clave foránea e índice antes de eliminar la columna
        $this->db->query('ALTER TABLE productos DROP FOREIGN KEY fk_productos_tienda');
        $this->db->query('DROP INDEX idx_productos_tienda_id ON productos');
        $this->forge->dropColumn('productos', 'tienda_id');
    }
}
