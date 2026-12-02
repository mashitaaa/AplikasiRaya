<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ---------- Publik ----------
$routes->get('/', 'Home::index');
$routes->get('cara-beli', 'Home::howto');
$routes->get('event', 'Events::index');
$routes->get('event/(:segment)', 'Events::show/$1');

// ---------- Autentikasi ----------
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::store');
$routes->get('logout', 'Auth::logout');

// ---------- Webhook payment gateway (tanpa CSRF, diverifikasi HMAC) ----------
$routes->post('payment/webhook', 'Payment::webhook');

// ---------- Customer ----------
$routes->group('', ['filter' => 'auth:customer'], static function ($routes) {
    $routes->post('checkout/start', 'Checkout::start');
    $routes->get('checkout', 'Checkout::index');
    $routes->post('checkout', 'Checkout::place');
    $routes->get('order/(:segment)/pay', 'Payment::choose/$1');
    $routes->post('order/(:segment)/pay', 'Payment::charge/$1');
    $routes->get('order/(:segment)/instruction', 'Payment::instruction/$1');
    $routes->post('order/(:segment)/cancel', 'Payment::cancel/$1');
    $routes->post('payment/simulate/(:segment)', 'Payment::simulate/$1');
    $routes->get('order/(:segment)/success', 'Payment::success/$1');
    $routes->get('my/orders', 'Account::orders');
    $routes->get('my/tickets', 'Account::tickets');
    $routes->get('ticket/(:segment)', 'Account::ticket/$1');
});

// ---------- Panel Admin & Organizer ----------
$routes->group('panel', ['filter' => 'auth:admin,organizer', 'namespace' => 'App\Controllers\Panel'], static function ($routes) {
    $routes->get('/', 'Dashboard::index');
    $routes->get('events', 'Events::index');
    $routes->get('events/new', 'Events::new');
    $routes->post('events', 'Events::create');
    $routes->get('events/(:num)', 'Events::show/$1');
    $routes->get('events/(:num)/edit', 'Events::edit/$1');
    $routes->post('events/(:num)', 'Events::update/$1');
    $routes->post('events/(:num)/delete', 'Events::delete/$1');
    $routes->get('orders', 'Orders::index');
    $routes->get('orders/(:segment)', 'Orders::show/$1');
    $routes->post('orders/(:segment)/cancel', 'Orders::cancel/$1');
    $routes->post('orders/(:segment)/confirm', 'Orders::confirm/$1');
    $routes->get('payments', 'Payments::index');
    $routes->get('reports', 'Reports::index');
    $routes->get('reports/export', 'Reports::export');

    // Khusus admin
    $routes->group('', ['filter' => 'auth:admin'], static function ($routes) {
        $routes->get('categories', 'Categories::index');
        $routes->post('categories', 'Categories::save');
        $routes->post('categories/(:num)', 'Categories::save/$1');
        $routes->post('categories/(:num)/delete', 'Categories::delete/$1');
        $routes->get('users', 'Users::index');
        $routes->post('users', 'Users::save');
        $routes->post('users/(:num)', 'Users::save/$1');
        $routes->post('users/(:num)/toggle', 'Users::toggle/$1');
    });
});

// ---------- Petugas tiket (validasi di lokasi) ----------
$routes->group('scan', ['filter' => 'auth:officer,admin,organizer'], static function ($routes) {
    $routes->get('/', 'Scan::index');
    $routes->post('check', 'Scan::check');
    $routes->post('checkin', 'Scan::checkin');
});
