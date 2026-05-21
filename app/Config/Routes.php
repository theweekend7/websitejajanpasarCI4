<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ─── Public Routes ───────────────────────────────────────────
$routes->get('/', 'Home::index');
$routes->get('/catalog', 'Home::catalog');
$routes->get('/product/(:segment)', 'Home::productDetail/$1');

// ─── Auth Routes ─────────────────────────────────────────────
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::doLogin');
$routes->get('/register', 'Auth::register');
$routes->post('/register', 'Auth::doRegister');
$routes->get('/logout', 'Auth::logout');

// ─── Customer Routes ─────────────────────────────────────────
$routes->group('customer', ['filter' => 'auth:customer'], function ($routes) {
    $routes->get('catalog', 'Customer::catalog');
    $routes->get('product/(:segment)', 'Customer::productDetail/$1');
    $routes->get('cart', 'Customer::cart');
    $routes->post('cart/add', 'Customer::addToCart');
    $routes->post('cart/update', 'Customer::updateCart');
    $routes->post('cart/remove', 'Customer::removeFromCart');
    $routes->get('checkout', 'Customer::checkout');
    $routes->post('checkout/place', 'Customer::placeOrder');
    $routes->get('orders', 'Customer::orders');
    $routes->get('orders/(:segment)', 'Customer::orderDetail/$1');
    $routes->get('profile', 'Customer::profile');
    $routes->post('profile/update', 'Customer::updateProfile');
});

// ─── Admin Routes ─────────────────────────────────────────────
$routes->group('admin', ['filter' => 'auth:admin'], function ($routes) {
    $routes->get('/', 'Admin::dashboard');
    $routes->get('dashboard', 'Admin::dashboard');

    // Products
    $routes->get('products', 'Admin::products');
    $routes->get('products/create', 'Admin::createProduct');
    $routes->post('products/store', 'Admin::storeProduct');
    $routes->get('products/edit/(:num)', 'Admin::editProduct/$1');
    $routes->post('products/update/(:num)', 'Admin::updateProduct/$1');
    $routes->post('products/delete/(:num)', 'Admin::deleteProduct/$1');
    $routes->post('products/toggle/(:num)', 'Admin::toggleProduct/$1');

    // Categories
    $routes->get('categories', 'Admin::categories');
    $routes->post('categories/store', 'Admin::storeCategory');
    $routes->post('categories/delete/(:num)', 'Admin::deleteCategory/$1');

    // Customers
    $routes->get('customers', 'Admin::customers');
    $routes->get('customers/(:num)', 'Admin::customerDetail/$1');
    $routes->post('customers/toggle/(:num)', 'Admin::toggleCustomer/$1');

    // Orders
    $routes->get('orders', 'Admin::orders');
    $routes->post('orders/update-status/(:num)', 'Admin::updateOrderStatus/$1');

    // Bank Accounts
    $routes->get('bank-accounts', 'Admin::bankAccounts');
    $routes->post('bank-accounts/store', 'Admin::storeBankAccount');
    $routes->post('bank-accounts/delete/(:num)', 'Admin::deleteBankAccount/$1');
});

// ─── Kasir Routes ─────────────────────────────────────────────
$routes->group('kasir', ['filter' => 'auth:kasir'], function ($routes) {
    $routes->get('/', 'Kasir::dashboard');
    $routes->get('dashboard', 'Kasir::dashboard');
    $routes->get('deliveries', 'Kasir::deliveries');
    $routes->post('deliveries/confirm/(:num)', 'Kasir::confirmDelivery/$1');
    $routes->post('deliveries/update/(:num)', 'Kasir::updateDelivery/$1');
    $routes->get('sales-report', 'Kasir::salesReport');
    $routes->get('sales-report/export', 'Kasir::exportReport');
    $routes->get('balance-report', 'Kasir::balanceReport');
    $routes->get('orders', 'Kasir::orders');
    $routes->get('orders/(:num)', 'Kasir::orderDetail/$1');
    $routes->post('orders/confirm-payment/(:num)', 'Kasir::confirmPayment/$1');
});

// ─── API Routes (AJAX) ────────────────────────────────────────
$routes->group('api', function ($routes) {
    $routes->get('products', 'Api::products');
    $routes->get('cart/count', 'Api::cartCount');
    $routes->post('cart/add', 'Api::addToCart');
    $routes->post('cart/remove', 'Api::removeFromCart');
});
