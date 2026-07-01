<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CompatibilizarParteTres extends Migration
{
    public function up()
    {
        $this->garantirProdutos();
        $this->garantirEstoques();
        $this->garantirUsuarios();
    }

    public function down()
    {
    }

    private function garantirProdutos(): void
    {
        if (! $this->db->tableExists('produtos')) {
            return;
        }

        $campos = $this->db->getFieldNames('produtos');
        $novasColunas = [];

        if (! in_array('promocao', $campos, true)) {
            $novasColunas['promocao'] = ['type' => 'BOOLEAN', 'default' => false];
        }

        if (! in_array('estoque', $campos, true)) {
            $novasColunas['estoque'] = ['type' => 'INT', 'constraint' => 11, 'default' => 0];
        }

        if (! in_array('estoque_limite', $campos, true)) {
            $novasColunas['estoque_limite'] = ['type' => 'INT', 'constraint' => 11, 'default' => 0];
        }

        if ($novasColunas !== []) {
            $this->forge->addColumn('produtos', $novasColunas);
        }
    }

    private function garantirEstoques(): void
    {
        if ($this->db->tableExists('estoques')) {
            return;
        }

        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'id_produto' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'quantidade' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'fornecedor' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'observacao' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'tipo' => ['type' => 'VARCHAR', 'constraint' => 7, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('estoques');
    }

    private function garantirUsuarios(): void
    {
        if (! $this->db->tableExists('usuarios')) {
            $this->forge->addField([
                'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'email' => ['type' => 'VARCHAR', 'constraint' => 150, 'unique' => true],
                'senha_hash' => ['type' => 'VARCHAR', 'constraint' => 255],
                'tipo' => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'usuario'],
                'bloqueado' => ['type' => 'BOOLEAN', 'default' => false],
                'reset_token' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'reset_token_date' => ['type' => 'DATETIME', 'null' => true],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);

            $this->forge->addKey('id', true);
            $this->forge->createTable('usuarios');
        } elseif (! in_array('bloqueado', $this->db->getFieldNames('usuarios'), true)) {
            $this->forge->addColumn('usuarios', [
                'bloqueado' => ['type' => 'BOOLEAN', 'default' => false],
            ]);
        }

        $existeAdmin = $this->db->table('usuarios')->where('email', 'admin@totem.local')->countAllResults();

        if (! $existeAdmin) {
            $this->db->table('usuarios')->insert([
                'email' => 'admin@totem.local',
                'senha_hash' => password_hash('123456', PASSWORD_DEFAULT),
                'tipo' => 'admin',
                'bloqueado' => 0,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }
}
