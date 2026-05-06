<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->group('kesiswaan', ['namespace' => 'App\Modules\Kesiswaan\Controllers'], static function ($routes) {
    $routes->get('/', 'Siswa::index');
    $routes->get('create', 'Siswa::create');
    $routes->post('store', 'Siswa::store');
    $routes->get('edit/(:num)', 'Siswa::edit/$1');
    $routes->post('update/(:num)', 'Siswa::update/$1');
    $routes->post('delete/(:num)', 'Siswa::delete/$1');
});