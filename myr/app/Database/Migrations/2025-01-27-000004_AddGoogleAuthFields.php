<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddGoogleAuthFields extends Migration
{
    public function up()
    {
        // Agregar campos para autenticación con Google a la tabla users
        $this->forge->addColumn('users', [
            'google_id' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'comment' => 'ID de Google OAuth'
            ],
            'google_email' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'comment' => 'Email de Google OAuth'
            ],
            'avatar' => [
                'type' => 'VARCHAR',
                'constraint' => 500,
                'null' => true,
                'comment' => 'URL del avatar de Google'
            ],
            'email_verified' => [
                'type' => 'BOOLEAN',
                'default' => false,
                'comment' => 'Si el email está verificado'
            ]
        ]);

        // Agregar campos para autenticación con Google a la tabla tiendas
        $this->forge->addColumn('tiendas', [
            'google_id' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'comment' => 'ID de Google OAuth'
            ],
            'google_email' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'comment' => 'Email de Google OAuth'
            ],
            'avatar' => [
                'type' => 'VARCHAR',
                'constraint' => 500,
                'null' => true,
                'comment' => 'URL del avatar de Google'
            ],
            'email_verified' => [
                'type' => 'BOOLEAN',
                'default' => false,
                'comment' => 'Si el email está verificado'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('users', ['google_id', 'google_email', 'avatar', 'email_verified']);
        $this->forge->dropColumn('tiendas', ['google_id', 'google_email', 'avatar', 'email_verified']);
    }
}

