<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Libraries\ApiClient;

class RelatorioController extends BaseController
{
    protected ApiClient $api;

    public function __construct()
    {
        $this->api = new ApiClient();
    }

    public function consumo()
    {
        $query = http_build_query([
            'categoria' => $this->request->getGet('categoria'),
            'inicio' => $this->request->getGet('inicio'),
            'fim' => $this->request->getGet('fim'),
        ]);

        $resposta = $this->api->get('api/admin/relatorios/consumo?' . $query);

        return view('pages/relatorios/consumo', [
            'dados' => $resposta['ok'] ? $resposta['data'] : ['produtos' => [], 'categorias' => [], 'filtros' => []],
        ]);
    }

    public function vendas()
    {
        $query = http_build_query([
            'inicio' => $this->request->getGet('inicio'),
            'fim' => $this->request->getGet('fim'),
        ]);

        $resposta = $this->api->get('api/admin/relatorios/vendas?' . $query);

        return view('pages/relatorios/vendas', [
            'dados' => $resposta['ok'] ? $resposta['data'] : ['vendas' => [], 'grafico' => [], 'filtros' => []],
        ]);
    }
}
