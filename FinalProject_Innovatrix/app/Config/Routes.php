<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Dashboard::index', ['filter' => 'auth']);
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->post('logout', 'Auth::logout', ['filter' => 'auth']);

$routes->get('products', 'Products::index', ['filter' => 'auth']);
$routes->get('products/new', 'Products::new', ['filter' => 'auth']);
$routes->post('products', 'Products::create', ['filter' => 'auth']);
$routes->get('products/(:num)/edit', 'Products::edit/$1', ['filter' => 'auth']);
$routes->post('products/(:num)', 'Products::update/$1', ['filter' => 'auth']);
$routes->post('products/(:num)/delete', 'Products::delete/$1', ['filter' => 'auth']);

$routes->get('customers', 'Customers::index', ['filter' => 'auth']);
$routes->get('customers/new', 'Customers::new', ['filter' => 'auth']);
$routes->post('customers', 'Customers::create', ['filter' => 'auth']);
$routes->get('customers/(:num)/edit', 'Customers::edit/$1', ['filter' => 'auth']);
$routes->post('customers/(:num)', 'Customers::update/$1', ['filter' => 'auth']);
$routes->post('customers/(:num)/delete', 'Customers::delete/$1', ['filter' => 'auth']);

$routes->get('sales/new', 'Sales::new', ['filter' => 'auth']);
$routes->post('sales', 'Sales::create', ['filter' => 'auth']);
$routes->get('sales', 'Sales::index', ['filter' => 'auth']);

$routes->get('staff', 'Staff::index', ['filter' => 'auth']);
$routes->get('staff/new', 'Staff::new', ['filter' => 'auth']);
$routes->post('staff', 'Staff::create', ['filter' => 'auth']);
$routes->get('staff/(:num)/edit', 'Staff::edit/$1', ['filter' => 'auth']);
$routes->post('staff/(:num)', 'Staff::update/$1', ['filter' => 'auth']);
$routes->post('staff/(:num)/delete', 'Staff::delete/$1', ['filter' => 'auth']);

$routes->get('archives', 'Archives::index', ['filter' => 'auth']);

$routes->post(
    'archives/products/(:num)/restore',
    'Archives::restoreProduct/$1',
    ['filter' => 'auth']
);

$routes->post(
    'archives/customers/(:num)/restore',
    'Archives::restoreCustomer/$1',
    ['filter' => 'auth']
);

$routes->post(
    'archives/staff/(:num)/restore',
    'Archives::restoreStaff/$1',
    ['filter' => 'auth']
);