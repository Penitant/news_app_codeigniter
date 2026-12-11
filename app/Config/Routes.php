<?php

use CodeIgniter\Router\RouteCollection;

$routes->get('/', 'Home::index');
$routes->get('category/(:num)', 'Home::category/$1');
$routes->get('article/(:num)', 'Home::article/$1');
$routes->get('search', 'Home::search');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::login');
$routes->get('signup', 'Auth::signup');
$routes->get('admin', 'Admin::index');
$routes->post('admin', 'Admin::index');
$routes->get('admin/create', 'Admin::form');
$routes->post('admin/create', 'Admin::form');
$routes->get('admin/edit/(:num)', 'Admin::form/$1');
$routes->post('admin/edit/(:num)', 'Admin::form/$1');
$routes->get('admin/delete/(:num)', 'Admin::delete/$1');
