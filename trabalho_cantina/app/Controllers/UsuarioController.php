<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Libraries\ApiClient;

class UsuarioController extends BaseController
{
    protected ApiClient $api;

    public function __construct()
    {
        $this->api = new ApiClient();
    }

    public function cadastrar(): string
    {
        return view('pages/auth/cadastrar', ['titulo' => 'Criar conta']);
    }

    public function salvarUsuario()
    {
        $data = [
            'email' => $this->request->getPost('email'),
            'senha' => $this->request->getPost('senha'),
            'tipo' => 'usuario',
        ];

        $resposta = $this->api->post('api/admin/usuarios', $data);

        if (! $resposta['ok']) {
            return redirect()->back()->withInput()->with('erros', 'Erro ao salvar');
        }

        return redirect()->to(site_url('login'))->with('sucesso', 'Conta criada. Faca o login');
    }

    public function login(): string
    {
        return view('pages/auth/login', ['titulo' => 'Login']);
    }

    public function autenticar()
    {
        $email = $this->request->getPost('email');
        $senha = $this->request->getPost('senha');

        $resposta = $this->api->post('api/login', [
            'email' => $email,
            'senha' => $senha,
        ]);

        if ($resposta['ok'] && !empty($resposta['data']['usuario'])) {
            $registro = $resposta['data']['usuario'];
            session()->set('logado', true);
            session()->set('usuario', $registro);

            return redirect()->to(site_url('admin/lanches'));
        }

        $mensagem = (int) ($resposta['status'] ?? 0) === 403
            ? 'Usuario bloqueado. Procure o administrador.'
            : 'Credenciais invalidas';

        return redirect()
            ->to(site_url('login'))
            ->with('erros', $mensagem)
            ->withInput();
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(site_url('login'));
    }

    public function naoAutorizado(): string
    {
        return view('pages/auth/nao_autorizado', ['titulo' => 'Nao autorizado']);
    }

    public function perfil(): string
    {
        return view('pages/auth/perfil', [
            'titulo' => 'Meus dados',
            'usuario' => session()->get('usuario'),
        ]);
    }

    public function atualizarPerfil()
    {
        $usuario = session()->get('usuario');

        if (! $usuario) {
            return redirect()->to(site_url('login'));
        }

        $resposta = $this->api->post('api/admin/usuarios/' . $usuario['id'], [
            'email' => $this->request->getPost('email'),
            'tipo' => $usuario['tipo'],
            'senha' => $this->request->getPost('senha'),
        ]);

        if (! $resposta['ok']) {
            return redirect()->back()->withInput()->with('erros', 'Erro ao atualizar dados pela API.');
        }

        $usuarioAtualizado = $this->api->get('api/admin/usuarios/' . $usuario['id']);

        if ($usuarioAtualizado['ok']) {
            session()->set('usuario', $usuarioAtualizado['data']);
        }

        return redirect()->to(site_url('perfil'))->with('sucesso', 'Dados atualizados.');
    }

    public function recuperarSenha(): string
    {
        return view('pages/auth/recuperar_senha', ['titulo' => 'Recuperar senha']);
    }

    public function enviarRecuperacao()
    {
        return redirect()
            ->to(site_url('recuperar-senha'))
            ->with('sucesso', 'Recuperacao sera implementada pela API.');
    }

    public function redefinirSenha(string $token): string
    {
        return view('pages/auth/redefinir_senha', [
            'titulo' => 'Nova senha',
            'token' => $token,
        ]);
    }

    public function salvarNovaSenha()
    {
        $token = $this->request->getPost('token');
        $senha = $this->request->getPost('senha');
        $confirmarSenha = $this->request->getPost('confirmar_senha');
        if ($senha !== $confirmarSenha) {
            return redirect()
                ->to(site_url('redefinir-senha/' . $token))
                ->with('erros', 'As senhas nao conferem.');
        }

        if (strlen($senha) < 6) {
            return redirect()
                ->to(site_url('redefinir-senha/' . $token))
                ->with('erros', 'A senha deve ter pelo menos 6 caracteres.');
        }

        return redirect()->to(site_url('login'))->with('sucesso', 'Senha redefinida com sucesso. Faca login.');
    }
}
