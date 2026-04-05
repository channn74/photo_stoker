<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection 
 
 */



$routes->get('/', 'Auth::login');
$routes->get('/home/explore', 'Home::explore');
$routes->get('/home/index', 'Home::index');



$routes->group('auth', static function ($routes) {
    $routes->get('register', 'Auth::register');
    $routes->post('register', 'Auth::processRegister');
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::processLogin');
    $routes->get('logout', 'Auth::logout');
});



$routes->group('photo', static function ($routes) {
    $routes->get('upload', 'Photo::upload');
    $routes->post('upload', 'Photo::upload');
    $routes->get('edit/(:num)', 'Photo::edit/$1');
    $routes->post('edit/(:num)', 'Photo::edit/$1');
    $routes->get('delete/(:num)', 'Photo::delete/$1');
    $routes->get('my-photos', 'Photo::myPhotos');
    $routes->get('detail/(:num)', 'Photo::detail/$1');
});



$routes->group('profile', static function ($routes) {
    $routes->get('/', 'Profile::index');
    $routes->get('(:any)', 'Profile::index/$1');
    $routes->get('edit', 'Profile::edit');
    $routes->post('edit', 'Profile::edit');
});



$routes->set404Override();
$routes->get('(:any)', static function () {
    throw new \CodeIgniter\Exceptions\PageNotFoundException('Halaman tidak ditemukan');
});
