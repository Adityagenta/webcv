<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('/about', 'Home::about');
$routes->get('/resume', 'Home::resume');
$routes->get('/contact', 'Home::contact');