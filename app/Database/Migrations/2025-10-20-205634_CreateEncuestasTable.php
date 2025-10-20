<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEncuestasTable extends Migration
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
            'provincia_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'sexo' => [
                'type' => 'ENUM',
                'constraint' => ['F', 'M', 'Otro', 'Prefiero no responder'],
            ],
            'edad' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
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
        $this->forge->addForeignKey('provincia_id', 'provincias', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('encuestas');
    }

    public function down()
    {
        $this->forge->dropTable('encuestas');
    }
}
