<?php

namespace App\Models;

use CodeIgniter\Model;

class EstoqueModel extends Model
{
    protected $table = 'estoques';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['id_produto', 'quantidade', 'fornecedor', 'observacao', 'tipo'];

    protected $useTimestamps = true;
}
