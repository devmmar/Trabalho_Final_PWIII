<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminMiddleware implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $usuario = session()->get('usuario');
        $tiposPermitidos = $arguments ?? ['admin'];

        if (! $usuario || ! in_array($usuario['tipo'] ?? null, $tiposPermitidos, true)) {
            return redirect()
                ->to(site_url('nao-autorizado'))
                ->with('erros', 'Voce nao tem permissao para acessar esta pagina.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
