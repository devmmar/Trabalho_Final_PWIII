<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Libraries\ApiClient;

class AdminUsuarioController extends BaseController
{
    protected ApiClient $api;

    public function __construct()
    {
        $this->api = new ApiClient();
    }

    public function index()
    {
        $resposta = $this->api->get('api/admin/usuarios');

        return view('pages/usuarios/index', [
            'usuarios' => $resposta['ok'] ? $resposta['data'] : [],
        ]);
    }

    public function novo()
    {
        return view('pages/usuarios/form', [
            'usuario' => null,
            'acao' => site_url('admin/usuarios/salvar'),
        ]);
    }

    public function salvar()
    {
        $resposta = $this->api->post('api/admin/usuarios', $this->dadosUsuario(true));

        if (! $resposta['ok']) {
            return redirect()->back()->withInput()->with('erros', 'Erro ao cadastrar usuario pela API.');
        }

        return redirect()->to(site_url('admin/usuarios'));
    }

    public function editar($id)
    {
        $resposta = $this->api->get('api/admin/usuarios/' . $id);

        if (! $resposta['ok']) {
            return redirect()->to(site_url('admin/usuarios'));
        }

        return view('pages/usuarios/form', [
            'usuario' => $resposta['data'],
            'acao' => site_url('admin/usuarios/atualizar/' . $id),
        ]);
    }

    public function atualizar($id)
    {
        $resposta = $this->api->post('api/admin/usuarios/' . $id, $this->dadosUsuario(false));

        if (! $resposta['ok']) {
            return redirect()->back()->withInput()->with('erros', 'Erro ao atualizar usuario pela API.');
        }

        return redirect()->to(site_url('admin/usuarios'));
    }

    public function bloquear($id)
    {
        $this->api->post('api/admin/usuarios/' . $id . '/bloquear');

        return redirect()->to(site_url('admin/usuarios'));
    }

    public function desbloquear($id)
    {
        $this->api->post('api/admin/usuarios/' . $id . '/desbloquear');

        return redirect()->to(site_url('admin/usuarios'));
    }

    private function dadosUsuario(bool $novo): array
    {
        $dados = [
            'email' => $this->request->getPost('email'),
            'tipo' => $this->request->getPost('tipo') ?: 'usuario',
            'bloqueado' => $this->request->getPost('bloqueado') ? 1 : 0,
        ];

        $senha = $this->request->getPost('senha');

        if ($novo || $senha) {
            $dados['senha'] = $senha;
        }

        return $dados;
    }
}
