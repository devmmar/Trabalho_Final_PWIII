<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('cadastrar', 'UsuarioController::cadastrar');
$routes->post('salvar_usuario', 'UsuarioController::salvarUsuario');
$routes->get('login', 'UsuarioController::login');
$routes->post('login', 'UsuarioController::autenticar');
$routes->get('logout', 'UsuarioController::logout');
$routes->get('nao-autorizado', 'UsuarioController::naoAutorizado');
$routes->get('perfil', 'UsuarioController::perfil', ['filter' => 'auth']);
$routes->post('perfil', 'UsuarioController::atualizarPerfil', ['filter' => 'auth']);
$routes->get('recuperar-senha', 'UsuarioController::recuperarSenha');
$routes->post('recuperar-senha', 'UsuarioController::enviarRecuperacao');
$routes->get('redefinir-senha/(:segment)', 'UsuarioController::redefinirSenha/$1');
$routes->post('redefinir-senha', 'UsuarioController::salvarNovaSenha');
$routes->get('email/teste', 'EmailController::enviar');

$routes->group('admin', ['filter' => 'auth'], static function ($routes) {
    $routes->get('lanches', 'LancheController::index');
    $routes->get('estoque', 'EstoqueController::index');
    $routes->get('estoque/historico/(:num)', 'EstoqueController::historico/$1');
    $routes->get('relatorios/consumo', 'RelatorioController::consumo');
    $routes->get('relatorios/vendas', 'RelatorioController::vendas');

    $routes->group('', ['filter' => 'admin:admin,super_admin'], static function ($routes) {
        $routes->get('lanches/novo', 'LancheController::novo');
        $routes->post('lanches/salvar', 'LancheController::salvar');
        $routes->get('lanches/editar/(:num)', 'LancheController::editar/$1');
        $routes->post('lanches/atualizar/(:num)', 'LancheController::atualizar/$1');
        $routes->get('lanches/excluir/(:num)', 'LancheController::excluir/$1');
        $routes->get('estoque/adicionar/(:num)', 'EstoqueController::adicionar/$1');
        $routes->get('estoque/remover/(:num)', 'EstoqueController::remover/$1');
        $routes->post('estoque/salvar', 'EstoqueController::salvar');
        $routes->get('usuarios', 'AdminUsuarioController::index');
        $routes->get('usuarios/novo', 'AdminUsuarioController::novo');
        $routes->post('usuarios/salvar', 'AdminUsuarioController::salvar');
        $routes->get('usuarios/editar/(:num)', 'AdminUsuarioController::editar/$1');
        $routes->post('usuarios/atualizar/(:num)', 'AdminUsuarioController::atualizar/$1');
        $routes->post('usuarios/bloquear/(:num)', 'AdminUsuarioController::bloquear/$1');
        $routes->post('usuarios/desbloquear/(:num)', 'AdminUsuarioController::desbloquear/$1');
    });
});
