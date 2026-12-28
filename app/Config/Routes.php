<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Dashboard::index');
$routes->get('products', 'Products::index');
$routes->get('products/basket/(:num)', 'Products::basket/$1');
$routes->post('products/callback/(:num)', 'Products::callback/$1');
