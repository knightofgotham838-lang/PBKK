<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// === Halaman Publik (Storefront) ===
$routes->get('/', 'HomeController::index');
$routes->get('about', 'HomeController::about');
$routes->get('contact', 'HomeController::contact');
$routes->post('contact', 'HomeController::sendContact');
$routes->get('catalog', 'ProductController::catalog');
$routes->get('product/(:num)', 'ProductController::detail/$1');

// === Autentikasi (Session-Based Authentication) ===
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::attemptRegister');
$routes->post('logout', 'AuthController::logout');
$routes->get('logout', 'AuthController::logout');

// === Proteksi Aset Privat: Bukti Transfer (Pemilik Pesanan / Operator / Admin) ===
$routes->get('payments/proof/(:segment)', 'PaymentProofController::show/$1', ['filter' => 'auth']);

// === Area Customer (Dijaga AuthFilter role: customer) ===
$routes->group('', ['filter' => 'auth:customer'], static function (RouteCollection $routes) {
    $routes->get('cart', 'CartController::index');
    $routes->post('cart/add', 'CartController::add');
    $routes->post('cart/update', 'CartController::update');
    $routes->post('cart/remove/(:num)', 'CartController::remove/$1');
    $routes->post('cart/clear', 'CartController::clear');
    $routes->get('checkout', 'CartController::checkout');
    $routes->post('checkout', 'CartController::processCheckout');
    $routes->get('orders', 'CartController::orders');
    $routes->post('orders/upload-proof/(:segment)', 'CartController::uploadProof/$1');
});

// === Area Operator Toko & Administrator (Dijaga AuthFilter role: operator, admin) ===
$routes->group('admin', ['filter' => 'auth:operator,admin'], static function (RouteCollection $routes) {
    $routes->get('/', 'AdminController::dashboard');

    // CRUD Produk (Create, Read, Update, Delete)
    $routes->get('products', 'AdminProductController::index');
    $routes->get('products/create', 'AdminProductController::create');
    $routes->post('products/store', 'AdminProductController::store');
    $routes->get('products/show/(:num)', 'AdminProductController::show/$1');
    $routes->get('products/edit/(:num)', 'AdminProductController::edit/$1');
    $routes->post('products/update/(:num)', 'AdminProductController::update/$1');
    $routes->post('products/delete/(:num)', 'AdminProductController::delete/$1');

    $routes->get('orders', 'AdminController::orders');
    $routes->get('shipments', 'AdminController::shipments');
    $routes->post('shipments/update/(:segment)', 'AdminController::updateShipment/$1');
    $routes->get('stock', 'AdminController::stock');
    $routes->post('stock/update/(:num)', 'AdminController::updateStock/$1');
});

// === Area Khusus Administrator (Dijaga AuthFilter role: admin) ===
$routes->group('admin', ['filter' => 'auth:admin'], static function (RouteCollection $routes) {
    $routes->get('payments', 'AdminController::payments');
    $routes->post('payments/verify/(:segment)', 'AdminController::verifyPayment/$1');
    $routes->get('customers', 'AdminController::customers');
    $routes->post('customers/toggle/(:num)', 'AdminController::toggleCustomerStatus/$1');
    $routes->post('customers/role/(:num)', 'AdminController::updateUserRole/$1');
});
