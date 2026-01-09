<?php

$routes->get('/', 'Auth::login');
$routes->get('/register', 'Auth::register');
$routes->post('/register', 'Auth::doRegister');
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::doLogin');
$routes->get('/logout', 'Auth::logout');

// User routes
$routes->group('user', function($routes) {
    $routes->get('tickets', 'User\Tickets::index');
    $routes->get('tickets/create', 'User\Tickets::create');
    $routes->post('tickets/store', 'User\Tickets::store');
    $routes->get('tickets/view/(:num)', 'User\Tickets::view/$1');
    $routes->post('tickets/reply/(:num)', 'User\Tickets::addReply/$1');
});

// Admin routes
$routes->group('admin', function($routes) {
    $routes->get('tickets', 'Admin\Tickets::index');
    $routes->get('tickets/view/(:num)', 'Admin\Tickets::view/$1');
    $routes->post('tickets/status/(:num)', 'Admin\Tickets::updateStatus/$1');
    $routes->post('tickets/reply/(:num)', 'Admin\Tickets::addReply/$1');
});