<?php

namespace App\Controllers;

class Cozinha extends BaseController
{
    private function dadosBase(): array
    {
        return [
            'apiKey' => env('API_KEY'),
            'apiBaseUrl' => env('API_BASE_URL') ?: 'http://localhost/trabalho_final_api/',
        ];
    }

    public function index(): string
    {
        return view('cozinha/pedidos', $this->dadosBase());
    }

    public function detalhes($id): string
    {
        $dados = $this->dadosBase();
        $dados['idPedido'] = $id;

        return view('cozinha/detalhes', $dados);
    }

    public function cancelar($id)
    {
        return $this->atualizarStatus($id, 'cancelar');
    }

    public function preparar($id)
    {
        return $this->atualizarStatus($id, 'preparar');
    }

    public function finalizar($id)
    {
        return $this->atualizarStatus($id, 'finalizar');
    }

    private function atualizarStatus($id, string $acao)
    {
        $dados = $this->dadosBase();
        $cliente = service('curlrequest');

        $resposta = $cliente->post(rtrim($dados['apiBaseUrl'], '/') . '/api/pedidos/' . $id . '/' . $acao, [
            'headers' => [
                'apiKey' => $dados['apiKey'],
            ],
            'http_errors' => false,
        ]);

        if ($resposta->getStatusCode() !== 200) {
            return redirect()->to(site_url('pedido/' . $id))->with('erro', 'Nao foi possivel atualizar o pedido.');
        }

        return redirect()->to(site_url('/'))->with('mensagem', 'Pedido atualizado com sucesso.');
    }
}
