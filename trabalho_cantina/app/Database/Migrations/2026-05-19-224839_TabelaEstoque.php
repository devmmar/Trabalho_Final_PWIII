<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TabelaEstoque extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('estoques')) {
            return;
        }

        $this->forge->addField(
            [
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'auto_increment' => true
                ],

                'id_produto' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true
                ],
                'quantidade' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true
                ],
                'fornecedor' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true
                ],
                'observacao' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true
                ]
            ]
        );
        $this->forge->addKey('id', true);
        $this->forge->createTable('estoques');
    }

    public function down()
    {
        if ($this->db->tableExists('estoques')) {
            $this->forge->dropTable('estoques');
        }
    }
}
