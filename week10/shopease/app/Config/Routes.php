<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'HomeController::index');
$routes->get('about', 'HomeController::about');
$routes->get('contact', 'HomeController::contact');
$routes->post('contact', 'HomeController::sendContact');

// Katalog, Pencarian & Detail Produk
$routes->get('catalog', 'ProductController::catalog');
$routes->get('product/(:num)', 'ProductController::detail/$1');

// Keranjang, Checkout & Pesanan
$routes->get('cart', 'CartController::index');
$routes->post('cart/add', 'CartController::add');
$routes->post('cart/update', 'CartController::update');
$routes->post('cart/remove/(:num)', 'CartController::remove/$1');
$routes->post('cart/clear', 'CartController::clear');
$routes->get('checkout', 'CartController::checkout');
$routes->post('checkout', 'CartController::processCheckout');
$routes->get('orders', 'CartController::orders');
$routes->post('orders/confirm/(:segment)', 'CartController::confirmPayment/$1');

// Autentikasi
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::attemptRegister');
$routes->get('logout', 'AuthController::logout');
$routes->post('logout', 'AuthController::logout');
