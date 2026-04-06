<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');
$routes->get('books', 'BookController::index');
$routes->get('books/(:num)', 'BookController::detail/$1');
