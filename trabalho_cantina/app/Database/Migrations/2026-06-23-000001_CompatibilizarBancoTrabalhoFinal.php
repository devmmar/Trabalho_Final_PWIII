<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CompatibilizarBancoTrabalhoFinal extends Migration
{
    public function up()
    {
        $this->adicionarColunasProdutos();
        $this->criarTabelaEstoques();
        $this->criarTabelaUsuarios();
        $this->garantirTotalPedidos();
    }

    public function down()
    {
        if ($this->db->tableExists('estoques')) {
            $this->forge->dropTable('estoques');
        }

        if ($this->db->tableExists('usuarios')) {
            $this->forge->dropTable('usuarios');
        }

        if ($this->db->tableExists('produtos')) {
            $campos = $this->db->getFieldNames('produtos');

            foreach (['promocao', 'estoque', 'estoque_limite'] as $campo) {
                if (in_array($campo, $campos, true)) {
                    $this->forge->dropColumn('produtos', $campo);
                }
            }
        }
    }

    private function adicionarColunasProdutos(): void
    {
        if (! $this->db->tableExists('produtos')) {
            return;
        }

        $campos = $this->db->getFieldNames('produtos');
        $novasColunas = [];

        if (! in_array('promocao', $campos, true)) {
            $novasColunas['promocao'] = [
                'type' => 'BOOLEAN',
                'default' => false,
            ];
        }

        if (! in_array('estoque', $campos, true)) {
            $novasColunas['estoque'] = [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ];
        }

        if (! in_array('estoque_limite', $campos, true)) {
            $novasColunas['estoque_limite'] = [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ];
        }

        if ($novasColunas !== []) {
            $this->forge->addColumn('produtos', $novasColunas);
        }
    }

    private function criarTabelaEstoques(): void
    {
        if ($this->db->tableExists('estoques')) {
            return;
        }

        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'id_produto' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'quantidade' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'fornecedor' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'observacao' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'tipo' => [
                'type' => 'VARCHAR',
                'constraint' => 7,
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('estoques');
    }

    private function criarTabelaUsuarios(): void
    {
        if ($this->db->tableExists('usuarios')) {
            return;
        }

        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'email' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
                'unique' => true,
            ],
            'senha_hash' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'tipo' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'default' => 'usuario',
            ],
            'reset_token' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'reset_token_date' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('usuarios');

        $this->db->table('usuarios')->insert([
            'email' => 'admin@totem.local',
            'senha_hash' => password_hash('123456', PASSWORD_DEFAULT),
            'tipo' => 'admin',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    private function garantirTotalPedidos(): void
    {
        if (! $this->db->tableExists('pedidos')) {
            return;
        }

        $campos = $this->db->getFieldNames('pedidos');

        if (! in_array('total', $campos, true)) {
            $this->forge->addColumn('pedidos', [
                'total' => [
                    'type' => 'DECIMAL',
                    'constraint' => '8,2',
                    'default' => 0,
                ],
            ]);
        }
    }
}
