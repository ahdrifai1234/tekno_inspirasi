<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('/semua-artikel', 'Home::semuaArtikel');
$routes->get('/artikel/detail/(:num)', 'Home::detail/$1');
$routes->get('/tentang', 'Home::tentang');

// Auth Routes
$routes->get('/login', 'AuthController::login');
$routes->post('/login/auth', 'AuthController::authenticate');
$routes->get('/logout', 'AuthController::logout');

// Admin Routes
$routes->get('/admin/dashboard', 'Admin\DashboardController::index');
$routes->get('/admin/artikel', 'Admin\ArtikelController::index');
$routes->get('/admin/artikel/create', 'Admin\ArtikelController::create');
$routes->post('/admin/artikel/store', 'Admin\ArtikelController::store');
$routes->get('/admin/artikel/edit/(:num)', 'Admin\ArtikelController::edit/$1');
$routes->post('/admin/artikel/update/(:num)', 'Admin\ArtikelController::update/$1');
$routes->get('/admin/artikel/delete/(:num)', 'Admin\ArtikelController::delete/$1');

// kategori Routes
$routes->get('/admin/kategori', 'Admin\KategoriController::index');
$routes->get('/admin/kategori/create', 'Admin\KategoriController::create');
$routes->post('/admin/kategori/store', 'Admin\KategoriController::store');
$routes->get('/admin/kategori/edit/(:num)', 'Admin\KategoriController::edit/$1');
$routes->post('/admin/kategori/update/(:num)', 'Admin\KategoriController::update/$1');
$routes->get('/admin/kategori/delete/(:num)', 'Admin\KategoriController::delete/$1');
