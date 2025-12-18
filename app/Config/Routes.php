<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/about', 'page::about');
$routes->get('/contact', 'page::contact');
$routes->get('/faqs', 'page::faqs');
$routes->get('/news', 'News::index');
$routes->get('/news/(:any)', 'News::viewNews/$1');
$routes->get('about/(:segment)', 'News::viewNewsBySlug/$1');
$routes->get('employee/(:num)', 'page::viewEmployeeDetail/$1');

$routes->group('admin', function($routes){
	// Rute untuk Berita/Pencapaian
	$routes->get('news', 'NewsAdmin::index');
	$routes->get('news/(:segment)/preview', 'NewsAdmin::preview/$1');
    $routes->add('news/new', 'NewsAdmin::create');
	$routes->add('news/(:segment)/edit', 'NewsAdmin::edit/$1');
	$routes->get('news/(:segment)/delete', 'NewsAdmin::delete/$1');

    // Rute BARU untuk Biodata Pegawai
    $routes->get('employee', 'EmployeeAdmin::index'); // Daftar & Read
    $routes->add('employee/new', 'EmployeeAdmin::create'); // Tambah (Create)
    $routes->add('employee/(:num)/edit', 'EmployeeAdmin::edit/$1'); // Edit (Update)
    $routes->get('employee/(:num)/delete', 'EmployeeAdmin::delete/$1'); // Hapus (Delete)
});

