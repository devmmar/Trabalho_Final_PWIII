<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Libraries\ApiClient;

class LancheController extends BaseController
{
    protected ApiClient $api;

    public function __construct()
    {
        $this->api = new ApiClient();
    }

    public function index(): string
    {
        $busca = $this->request->getGet('busca');
        $filtro_preco = $this->request->getGet('filtro_preco');
        $resposta = $this->api->get('api/admin/produtos');
        $lanches = $resposta['ok'] ? $resposta['data'] : [];

        if ($busca) {
            $lanches = array_values(array_filter($lanches, static fn ($lanche) => stripos($lanche['nome'], $busca) !== false));
        }

        if ($filtro_preco) {
            $lanches = array_values(array_filter($lanches, static function ($lanche) use ($filtro_preco) {
                $preco = (float) $lanche['preco'];

                return match ($filtro_preco) {
                    'abaixo_5' => $preco < 5,
                    '5_a_10' => $preco >= 5 && $preco <= 10,
                    'acima_10' => $preco > 10,
                    default => true,
                };
            }));
        }

        return view('pages/lanches/index', [
            'titulo' => 'Lista de produtos',
            'lanches' => $lanches,
            'busca' => $busca,
            'filtro_preco' => $filtro_preco,
        ]);
    }

    public function novo(): string
    {
        return view('pages/lanches/cadastro', [
            'lanche' => null,
            'acao' => site_url('admin/lanches/salvar'),
        ]);
    }

    public function editar($id): string
    {
        $resposta = $this->api->get('api/admin/produtos/' . $id);

        if (!$resposta['ok']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Produto nao encontrado');
        }

        return view('pages/lanches/cadastro', [
            'lanche' => $resposta['data'],
            'acao' => site_url('admin/lanches/atualizar/' . $id),
        ]);
    }

    public function salvar()
    {
        $dados = $this->dadosProduto();
        $foto = $this->salvarFoto();

        if ($foto) {
            $dados['foto'] = $foto;
        }

        $resposta = $this->api->post('api/admin/produtos', $dados);

        if (!$resposta['ok']) {
            return redirect()->back()->withInput()->with('errors', ['Erro ao salvar produto pela API.']);
        }

        return redirect()->to(site_url('admin/lanches'));
    }

    public function atualizar($id)
    {
        $produtoAtual = $this->api->get('api/admin/produtos/' . $id);

        if (!$produtoAtual['ok']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Produto nao encontrado');
        }

        $dados = $this->dadosProduto();
        $foto = $this->salvarFoto();

        if ($foto) {
            $dados['foto'] = $foto;
        } else {
            $dados['foto'] = $produtoAtual['data']['foto'] ?? null;
        }

        $resposta = $this->api->post('api/admin/produtos/' . $id, $dados);

        if (!$resposta['ok']) {
            return redirect()->back()->withInput()->with('errors', ['Erro ao atualizar produto pela API.']);
        }

        return redirect()->to(site_url('admin/lanches'));
    }

    public function excluir($id)
    {
        $this->api->delete('api/admin/produtos/' . $id);

        return redirect()->to(site_url('admin/lanches'));
    }

    private function dadosProduto(): array
    {
        return [
            'nome' => $this->request->getPost('nome'),
            'preco' => $this->request->getPost('preco'),
            'tipo' => $this->request->getPost('tipo') ?: 'Lanches',
            'disponivel' => 1,
            'estoque' => $this->request->getPost('estoque') ?: 0,
            'estoque_limite' => $this->request->getPost('estoque_limite') ?: 0,
        ];
    }

    private function salvarFoto(): ?string
    {
        $foto = $this->request->getFile('foto');

        if (!$foto || !$foto->isValid() || $foto->hasMoved()) {
            return null;
        }

        $nomeFoto = $foto->getRandomName();
        $destinoApi = 'C:\\xampp\\htdocs\\trabalho_final_api\\public\\uploads\\produtos';

        if (! is_dir($destinoApi)) {
            mkdir($destinoApi, 0777, true);
        }

        $foto->move($destinoApi, $nomeFoto);

        return $nomeFoto;
    }
}
