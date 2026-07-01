<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TabelaPedidosProduto extends Migration
{
      public function up()
    {
        if ($this->db->tableExists('pedidos_produtos')) {
            return;
        }

        $this->forge->addField([
            'id' => [ 'type' => 'INT', 'auto_increment' => true, 'constraint' => 11, 'unsigned' => true ],
            'id_pedido' => [ 'type' => 'int', 'constraint' => 11],
            'id_produto' => [ 'type' => 'int', 'constraint' => 11],
            'quantidade' => [ 'type' => 'int', 'constraint' => 11],
            'preco_unitario' => [ 'type' => 'float'],
            'created_at'=>[ 'type' => 'datetime', 'null' => true ],
            'updated_at'=>[ 'type' => 'datetime', 'null' => true],
            'deleted_at'=>[ 'type' => 'datetime', 'null' => true]
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('pedidos_produtos');
    }

    public function down()
    {
        if ($this->db->tableExists('pedidos_produtos')) {
            $this->forge->dropTable('pedidos_produtos');
        }
    }
}
