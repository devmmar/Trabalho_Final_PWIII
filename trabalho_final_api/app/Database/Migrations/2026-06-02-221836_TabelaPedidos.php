<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TabelaPedidos extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [ 'type' => 'INT', 'auto_increment' => true, 'constraint' => 11, 'unsigned' => true ],
            'status' => [ 'type' => 'VARCHAR', 'constraint' => 255, 'null' => false ],
            'total' => [ 'type' => 'DECIMAL', 'constraint' => '8,2', 'null' => false, 'default' => 0 ],
            'created_at'=>[ 'type' => 'datetime', 'null' => true],
            'updated_at'=>[ 'type' => 'datetime', 'null' => true],
            'deleted_at'=>[ 'type' => 'datetime', 'null' => true]
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('pedidos', true);
    }

    public function down()
    {
        $this->forge->dropTable('pedidos', true);
    }
}
