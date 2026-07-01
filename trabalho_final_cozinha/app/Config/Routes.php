<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Cozinha::index');
$routes->get('pedidos', 'Cozinha::index');
$routes->get('pedido/(:num)', 'Cozinha::detalhes/$1');
$routes->post('pedido/(:num)/preparar', 'Cozinha::preparar/$1');
$routes->post('pedido/(:num)/cancelar', 'Cozinha::cancelar/$1');
$routes->post('pedido/(:num)/finalizar', 'Cozinha::finalizar/$1');
