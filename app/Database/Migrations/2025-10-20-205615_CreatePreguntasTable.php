<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePreguntasTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'texto' => [
                'type' => 'TEXT',
            ],
            'tipo' => [
                'type' => 'ENUM',
                'constraint' => ['cerrada', 'abierta'],
                'default' => 'cerrada',
            ],
            'opciones' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'seccion' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'orden' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ],
            'created_at DATETIME DEFAULT CURRENT_TIMESTAMP',

            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('preguntas');
    }

    public function down()
    {
        $this->forge->dropTable('preguntas');
    }
}
