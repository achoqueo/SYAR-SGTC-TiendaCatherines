<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->group('api/v1', ['namespace' => 'App\Controllers\Api'], static function ($routes) {
    // Módulo 01: Usuarios y Acceso (RF-1.1 a RF-1.4)
    $routes->post('auth/login', 'AuthController::login');
    $routes->post('auth/logout', 'AuthController::logout');
    $routes->put('auth/credentials', 'AuthController::updateCredentials');
    $routes->post('auth/forgot-password', 'AuthController::forgotPassword');
    $routes->post('auth/reset-password', 'AuthController::resetPassword');

    // Módulo 02: Clientes (RF-1.5 a RF-1.9)
    $routes->get('clientes', 'ClienteController::index');
    $routes->get('clientes/(:num)', 'ClienteController::show/$1');
    $routes->post('clientes', 'ClienteController::create');
    $routes->put('clientes/(:num)', 'ClienteController::update/$1');

    // Módulo 03 & 08: Productos, Categorías, Marcas y Promociones (RF-1.10 a RF-1.17 & RF-1.38)
    $routes->get('productos', 'ProductoController::index');
    $routes->post('productos', 'ProductoController::create');
    $routes->put('productos/(:num)', 'ProductoController::update/$1');
    $routes->patch('productos/(:num)/desactivar', 'ProductoController::deactivate/$1');
    $routes->get('categorias', 'CatalogoController::categorias');
    $routes->post('categorias', 'CatalogoController::crearCategoria');
    $routes->get('marcas', 'CatalogoController::marcas');
    $routes->post('marcas', 'CatalogoController::crearMarca');
    $routes->get('promociones', 'CatalogoController::promociones');
    $routes->post('promociones', 'CatalogoController::crearPromocion');

    // Módulo 04: Inventario, Lotes FEFO y Kardex (RF-1.18 a RF-1.23)
    $routes->get('inventario', 'InventarioController::index');
    $routes->get('inventario/kardex', 'InventarioController::kardex');
    $routes->post('inventario/ajuste', 'InventarioController::registrarAjuste');
    $routes->post('inventario/lotes', 'InventarioController::registrarLote');

    // Módulo 05: Ventas POS (RF-1.24 a RF-1.29 & RF-1.39)
    $routes->get('ventas', 'VentaController::index');
    $routes->post('ventas', 'VentaController::create');

    // Módulo 06: Proveedores y Compras (RF-1.30 a RF-1.32)
    $routes->get('proveedores', 'CompraController::proveedores');
    $routes->post('proveedores', 'CompraController::crearProveedor');
    $routes->get('compras', 'CompraController::index');
    $routes->post('compras', 'CompraController::create');

    // Módulo 07: Reportes y Dashboard KPIs (RF-1.33 a RF-1.37)
    $routes->get('reportes/dashboard', 'ReporteController::dashboard');
    $routes->get('reportes/ventas', 'ReporteController::ventas');
    $routes->get('reportes/rotacion', 'ReporteController::rotacion');
    $routes->get('reportes/clientes', 'ReporteController::frecuenciaClientes');
});
