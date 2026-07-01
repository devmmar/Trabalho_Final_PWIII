<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TabelaPedidos extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('pedidos')) {
            return;
        }

        $this->forge->addField([
            'id' => [ 'type' => 'INT', 'auto_increment' => true, 'constraint' => 11, 'unsigned' => true ],
            'status' => [ 'type' => 'VARCHAR', 'constraint' => 255, 'null' => false ],
            'created_at'=>[ 'type' => 'datetime', 'null' => true],
            'updated_at'=>[ 'type' => 'datetime', 'null' => true],
            'deleted_at'=>[ 'type' => 'datetime', 'null' => true]
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('pedidos');
    }

    public function down()
    {
        if ($this->db->tableExists('pedidos')) {
            $this->forge->dropTable('pedidos');
        }
    }
}
