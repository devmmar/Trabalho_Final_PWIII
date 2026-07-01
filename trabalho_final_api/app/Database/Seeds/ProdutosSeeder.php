<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProdutosSeeder extends Seeder
{
    public function run()
    {
        $produtos = [
            [ 'nome' => 'Xis Salada', 'preco' => 18.00, 'tipo' => 'Lanches', 'disponivel' => true ],
            [ 'nome' => 'Xis Bacon', 'preco' => 22.00, 'tipo' => 'Lanches', 'disponivel' => true ],
            [ 'nome' => 'Cachorro Quente', 'preco' => 14.00, 'tipo' => 'Lanches', 'disponivel' => true ],
            [ 'nome' => 'Pastel de Carne', 'preco' => 10.00, 'tipo' => 'Salgados', 'disponivel' => true ],
            [ 'nome' => 'Pastel de Queijo', 'preco' => 9.00, 'tipo' => 'Salgados', 'disponivel' => true ],
            [ 'nome' => 'Coxinha', 'preco' => 7.00, 'tipo' => 'Salgados', 'disponivel' => true ],
            [ 'nome' => 'Refrigerante Lata', 'preco' => 6.00, 'tipo' => 'Bebidas', 'disponivel' => true ],
            [ 'nome' => 'Suco Natural', 'preco' => 8.00, 'tipo' => 'Bebidas', 'disponivel' => true ],
            [ 'nome' => 'Agua Mineral', 'preco' => 4.00, 'tipo' => 'Bebidas', 'disponivel' => true ],
            [ 'nome' => 'Brownie', 'preco' => 7.50, 'tipo' => 'Doces', 'disponivel' => true ],
            [ 'nome' => 'Brigadeiro', 'preco' => 3.50, 'tipo' => 'Doces', 'disponivel' => true ],
        ];

        $this->db->table('produtos')->truncate();

        foreach ($produtos as $produto) {
            $produto['created_at'] = date('Y-m-d H:i:s');
            $produto['updated_at'] = date('Y-m-d H:i:s');
            $this->db->table('produtos')->insert($produto);
        }
    }
}
