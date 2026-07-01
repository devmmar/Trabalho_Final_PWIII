<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'api\ApiController::api_status');

// Rotas de API
$routes->get('api/status', 'api\ApiController::api_status');
$routes->post('api/login', 'api\ApiController::login');
$routes->get('api/produtos', 'api\ApiController::get_produtos');
$routes->post('api/checkout', 'api\ApiController::checkout');
$routes->get('api/pedidos', 'api\ApiController::get_pedidos');
$routes->get('api/pedidos/(:num)', 'api\ApiController::get_pedido/$1');
$routes->post('api/pedidos/(:num)/preparar', 'api\ApiController::preparar_pedido/$1');
$routes->post('api/pedidos/(:num)/cancelar', 'api\ApiController::cancelar_pedido/$1');
$routes->post('api/pedidos/(:num)/finalizar', 'api\ApiController::finalizar_pedido/$1');

// Rotas administrativas consumidas pelo projeto trabalho_cantina
$routes->get('api/admin/produtos', 'api\ApiController::admin_produtos');
$routes->get('api/admin/produtos/(:num)', 'api\ApiController::admin_produto/$1');
$routes->post('api/admin/produtos', 'api\ApiController::admin_criar_produto');
$routes->post('api/admin/produtos/(:num)', 'api\ApiController::admin_atualizar_produto/$1');
$routes->delete('api/admin/produtos/(:num)', 'api\ApiController::admin_excluir_produto/$1');

$routes->get('api/admin/estoques', 'api\ApiController::admin_estoques');
$routes->get('api/admin/estoques/(:num)/historico', 'api\ApiController::admin_historico_estoque/$1');
$routes->post('api/admin/estoques/movimentar', 'api\ApiController::admin_movimentar_estoque');

$routes->get('api/admin/usuarios', 'api\ApiController::admin_usuarios');
$routes->get('api/admin/usuarios/(:num)', 'api\ApiController::admin_usuario/$1');
$routes->post('api/admin/usuarios', 'api\ApiController::admin_criar_usuario');
$routes->post('api/admin/usuarios/(:num)', 'api\ApiController::admin_atualizar_usuario/$1');
$routes->post('api/admin/usuarios/(:num)/bloquear', 'api\ApiController::admin_bloquear_usuario/$1');
$routes->post('api/admin/usuarios/(:num)/desbloquear', 'api\ApiController::admin_desbloquear_usuario/$1');

$routes->get('api/admin/relatorios/consumo', 'api\ApiController::admin_relatorio_consumo');
$routes->get('api/admin/relatorios/vendas', 'api\ApiController::admin_relatorio_vendas');
