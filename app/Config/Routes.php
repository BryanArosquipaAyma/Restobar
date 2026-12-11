<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->setAutoRoute(false);

$routes->get('/', 'PedidoController::index', ['filter' => 'auth']);

// ============================================================
// CRUD COMPLETO - PEDIDO (Entidad principal)
// ============================================================

// READ
$routes->get('pedidos', 'PedidoController::index');
$routes->get('pedidos/ver/(:num)', 'PedidoController::ver/$1');

// CREATE
$routes->get('pedidos/nuevo', 'PedidoController::nuevo');
$routes->post('pedidos/registrar', 'PedidoController::registrar');

// UPDATE
$routes->get('pedidos/editar/(:num)', 'PedidoController::editar/$1');
$routes->post('pedidos/actualizar/(:num)', 'PedidoController::actualizar/$1');

// DELETE (Desactivacion logica)
$routes->post('pedidos/cancelar/(:num)', 'PedidoController::cancelar/$1');

// ============================================================
// PRODUCTOS (Consulta)
// ============================================================
$routes->get('productos', 'ProductoController::index');

// Health check
$routes->get('health', function() {
    return \Config\Services::response()->setJSON(['status' => 'ok', 'system' => 'Sagras CI4 - Guia 4']);
});
$routes->get('productos/nuevo', 'ProductoController::nuevo');
$routes->post('productos/registrar', 'ProductoController::registrar');

// Autenticacion de usuarios
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::authenticate');
$routes->get('logout', 'AuthController::logout');


// Paneles según el rol del usuario
$routes->get('mozo', 'DashboardController::mozo');
$routes->get('cocina', 'CocinaController::index');
$routes->post('cocina/estado/(:num)', 'CocinaController::cambiarEstado/$1');
$routes->get('admin', 'DashboardController::admin');

// Plano de mesas
$routes->get('mesas', 'MesaController::index');
$routes->post('mesas/liberar/(:num)', 'MesaController::liberar/$1');

$routes->get('pos', 'PosController::index');
$routes->post('pos/registrar', 'PosController::registrar');

// Gestion de personal de Gerencia
$routes->get('personal', 'PersonalController::index');
$routes->get('personal/nuevo', 'PersonalController::nuevo');
$routes->post('personal/registrar', 'PersonalController::registrar');
$routes->get('personal/editar/(:num)', 'PersonalController::editar/$1');
$routes->post('personal/actualizar/(:num)', 'PersonalController::actualizar/$1');
$routes->post('personal/estado/(:num)', 'PersonalController::cambiarEstado/$1');

// Reportes de Gerencia
$routes->get('reportes/ventas.csv', 'ReportesController::ventasCsv');

// Módulo de caja y cobros
$routes->get('caja', 'CajaController::index');
$routes->get('caja/boleta/(:num)', 'CajaController::boleta/$1');
$routes->post('caja/cobrar/(:num)', 'CajaController::cobrar/$1');
