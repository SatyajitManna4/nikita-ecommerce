<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'HomeController::index');

$routes->get('cart', 'CartController::index');
$routes->post('cart/add', 'CartController::add');
$routes->post('cart/remove', 'CartController::remove');

// $routes->get('login', 'AuthController::loginForm');
// $routes->post('login', 'AuthController::authenticate');
// $routes->get('logout', 'AuthController::logout');
