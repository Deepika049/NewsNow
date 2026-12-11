
<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');

$routes->get('DatabaseTest', 'DatabaseTest::index');

$routes->get('category', 'Category::index');

$routes->get('article/(:num)', 'Article::index/$1');

$routes->get('search', 'Search::index');

// Login
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::checkLogin');

// Registration
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::saveRegister');

// Logout
$routes->get('logout', 'Auth::logout');

// Admin
$routes->get('admin', 'Admin::index');

$routes->get('admin/add', 'Admin::add');

$routes->post('admin/save', 'Admin::save');

$routes->get('admin/edit/(:num)', 'Admin::edit/$1');

$routes->post('admin/update/(:num)', 'Admin::update/$1');

$routes->post('admin/delete/(:num)', 'Admin::delete/$1');

$routes->get('forgot-password', 'Auth::forgotPassword');
$routes->post('reset-password', 'Auth::resetPassword');