<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::loginProcess');

$routes->get('/register', 'AuthController::register');
$routes->post('/register', 'AuthController::registerProcess');

$routes->get('/logout', 'AuthController::logout');

$routes->get('/dashboard', 'Dashboard::index');

$routes->group('siswa', function ($routes) {
    $routes->get('dashboard', 'Siswa::dashboard');
    $routes->get('pendaftaran', 'Siswa::pendaftaran');
    $routes->post('pendaftaran/save', 'Siswa::savePendaftaran');
    $routes->post('pendaftaran/upload', 'Siswa::uploadFile');
    $routes->get('pendaftaran/get-data', 'Siswa::getPendaftaranData');
    $routes->get('status', 'Siswa::status');
    $routes->get('pengumuman', 'Siswa::pengumuman');
});