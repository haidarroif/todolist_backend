<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->resource('api/kategori', ['controller' => 'Api\KategoriController']);
$routes->resource('api/tugas', ['controller' => 'Api\TugasController']);
