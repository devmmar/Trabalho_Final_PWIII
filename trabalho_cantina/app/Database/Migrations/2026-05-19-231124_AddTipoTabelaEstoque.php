<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTipoTabelaEstoque extends Migration
{
    public function up()
    {
        if (! $this->db->tableExists('estoques')) {
            return;
        }

        if (in_array('tipo', $this->db->getFieldNames('estoques'), true)) {
            return;
        }

        $this->forge->addColumn('estoques', [
            'tipo' => [
                'type' => 'varchar',
                'constraint' => 7,
                'null' => true,
                'comment' => 'entrada/saida'
            ]
        ]);
    }

    public function down()
    {
        if (
            $this->db->tableExists('estoques') &&
            in_array('tipo', $this->db->getFieldNames('estoques'), true)
        ) {
            $this->forge->dropColumn('estoques', 'tipo');
        }
    }
}
