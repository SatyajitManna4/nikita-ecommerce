<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'HomeController::index');

$routes->get('cart', 'CartController::index');
$routes->post('cart/add', 'CartController::add');
$routes->post('cart/remove', 'CartController::remove');
$routes->post('cart/update', 'CartController::update');


$routes->get('login', 'AuthController::loginForm');
$routes->post('login', 'AuthController::authenticate');
$routes->get('logout', 'AuthController::logout');

$routes->get('register', 'AuthController::registerForm');
$routes->post('register', 'AuthController::register');

$routes->get('order/checkout', 'OrderController::checkout');
$routes->post('order/place', 'OrderController::placeOrder');
$routes->get('order/success/(:num)', 'OrderController::success/$1');

$routes->get('wishlist', 'WishlistController::index');
$routes->post('wishlist/toggle', 'WishlistController::toggle');




