<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Libraries\ApiClient;

class EstoqueController extends BaseController
{
    protected ApiClient $api;

    public function __construct()
    {
        $this->api = new ApiClient();
    }

    public function index()
    {
        $resposta = $this->api->get('api/admin/estoques');

        return view('pages/estoques/index', [
            'produtos' => $resposta['ok'] ? $resposta['data'] : [],
        ]);
    }

    public function adicionar($id)
    {
        $produto = $this->buscarProduto($id);

        if (!$produto) {
            return redirect()->to(site_url('admin/estoque'));
        }

        return view('pages/estoques/adicionar', ['produto' => $produto]);
    }

    public function remover($id)
    {
        $produto = $this->buscarProduto($id);

        if (!$produto) {
            return redirect()->to(site_url('admin/estoque'));
        }

        return view('pages/estoques/remover', ['produto' => $produto]);
    }

    public function salvar()
    {
        $resposta = $this->api->post('api/admin/estoques/movimentar', [
            'id_produto' => $this->request->getPost('id_produto'),
            'quantidade' => $this->request->getPost('quantidade'),
            'fornecedor' => $this->request->getPost('fornecedor'),
            'observacao' => $this->request->getPost('observacao'),
            'tipo' => $this->request->getPost('tipo'),
        ]);

        if (!$resposta['ok']) {
            return redirect()->to(site_url('admin/estoque'))->with('erros', 'Erro ao movimentar estoque pela API.');
        }

        return redirect()->to(site_url('admin/estoque'));
    }

    public function historico($id = null)
    {
        if (empty($id)) {
            return redirect()->to(site_url('admin/estoque'));
        }

        $resposta = $this->api->get('api/admin/estoques/' . $id . '/historico');

        if (!$resposta['ok']) {
            return redirect()->to(site_url('admin/estoque'));
        }

        return view('pages/estoques/historico', [
            'produto' => $resposta['data']['produto'],
            'estoques' => $resposta['data']['estoques'],
        ]);
    }

    private function buscarProduto($id): ?array
    {
        $resposta = $this->api->get('api/admin/produtos/' . $id);

        return $resposta['ok'] ? $resposta['data'] : null;
    }
}
