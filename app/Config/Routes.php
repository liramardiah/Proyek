<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Landing::index');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::authenticate');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::store');
$routes->get('logout', 'Auth::logout');

$routes->get('tracking', 'User::orders', ['filter' => 'role:user']);
$routes->get('my/orders', 'User::orders', ['filter' => 'role:user']);

$routes->group('admin', ['filter' => 'role:admin,karyawan'], static function ($routes) {
    $routes->get('dashboard', 'Admin::dashboard');

    // Customers
    $routes->get('customers', 'Customers::index');
    $routes->get('customers/create', 'Customers::create');
    $routes->post('customers', 'Customers::store');
    $routes->get('customers/(:num)', 'Customers::show/$1');
    $routes->get('customers/(:num)/edit', 'Customers::edit/$1');
    $routes->post('customers/(:num)/update', 'Customers::update/$1');
    $routes->post('customers/(:num)/delete', 'Customers::destroy/$1');
    // Admin Users (registered accounts without customer profile)
    $routes->get('users/(:num)', 'AdminUsers::show/$1');
    $routes->get('users/(:num)/edit', 'AdminUsers::edit/$1');
    $routes->post('users/(:num)/update', 'AdminUsers::update/$1');
    $routes->post('users/(:num)/delete', 'AdminUsers::destroy/$1');
    // Orders
    $routes->get('orders', 'Orders::index');
    $routes->get('orders/create', 'Orders::create');
    $routes->post('orders', 'Orders::store');
    $routes->get('orders/(:num)', 'Orders::show/$1');
    $routes->get('orders/(:num)/edit', 'Orders::edit/$1');
    $routes->post('orders/(:num)/update', 'Orders::update/$1');
    $routes->post('orders/(:num)/delete', 'Orders::destroy/$1');
    // Payments
    $routes->get('payments', 'Payments::index');
    $routes->get('payments/create', 'Payments::create');
    $routes->post('payments', 'Payments::store');
    $routes->get('payments/(:num)', 'Payments::show/$1');
    $routes->get('payments/(:num)/print', 'Payments::print/$1');
    $routes->get('payments/(:num)/edit', 'Payments::edit/$1');
    $routes->post('payments/(:num)/update', 'Payments::update/$1');
    $routes->post('payments/(:num)/delete', 'Payments::destroy/$1');
});

$routes->group('admin', ['filter' => 'role:admin'], static function ($routes) {
    // Reports
    $routes->get('reports', 'Reports::index');
    $routes->get('reports/create', 'Reports::create');
    $routes->get('reports/export', 'Reports::export');
    $routes->post('reports', 'Reports::store');
    $routes->get('reports/(:num)', 'Reports::show/$1');
    $routes->get('reports/(:num)/edit', 'Reports::edit/$1');
    $routes->post('reports/(:num)/update', 'Reports::update/$1');
    $routes->post('reports/(:num)/delete', 'Reports::destroy/$1');

    // Services
    $routes->get('services', 'Services::index');
    $routes->get('services/create', 'Services::create');
    $routes->post('services', 'Services::store');
    $routes->get('services/(:num)', 'Services::show/$1');
    $routes->get('services/(:num)/edit', 'Services::edit/$1');
    $routes->post('services/(:num)/update', 'Services::update/$1');
    $routes->post('services/(:num)/delete', 'Services::destroy/$1');
});
