<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TabelaProdutos extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [ 'type' => 'INT', 'auto_increment' => true, 'constraint' => 11, 'unsigned' => true ],
            'nome' => [ 'type' => 'VARCHAR', 'constraint' => 100, 'null' => false ],
            'preco' => [ 'type' => 'DECIMAL', 'constraint' => '8,2', 'null' => false ],
            'foto' => [ 'type' => 'VARCHAR', 'constraint' => 255, 'null' => true ],
            'tipo' => [ 'type' => 'VARCHAR', 'constraint' => 100, 'null' => false ],
            'disponivel' => [ 'type' => 'BOOLEAN', 'default' => true ],
            'created_at' => [ 'type' => 'datetime', 'null' => true ],
            'updated_at' => [ 'type' => 'datetime', 'null' => true ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('produtos', true);
    }

    public function down()
    {
        $this->forge->dropTable('produtos', true);
    }
}
