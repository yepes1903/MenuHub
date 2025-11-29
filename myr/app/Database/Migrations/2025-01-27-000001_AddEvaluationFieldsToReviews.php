<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddEvaluationFieldsToReviews extends Migration
{
    public function up()
    {
        $this->forge->addColumn('reviews', [
            'aspectos_evaluacion' => [
                'type' => 'TEXT',
                'null' => true,
                'comment' => 'JSON con evaluación detallada de aspectos del local'
            ],
            'destacados' => [
                'type' => 'TEXT',
                'null' => true,
                'comment' => 'JSON con aspectos destacados del local'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('reviews', ['aspectos_evaluacion', 'destacados']);
    }
}
