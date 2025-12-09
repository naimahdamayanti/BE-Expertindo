<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');

// ========================
//  GROUP API
// ========================
$routes->group('api', ['namespace' => 'App\Controllers'], static function ($routes) {

    // 🔐 AUTH
    $routes->get('auth', 'AuthController::index');
    $routes->post('auth/register', 'AuthController::register');
    $routes->post('auth/login', 'AuthController::login');
    $routes->post('auth/logout', 'AuthController::logout');

    // 📚 Artikel
    $routes->resource('artikel', [
        'controller' => 'ArtikelController',
        'only' => ['index', 'show', 'create', 'update', 'delete']
    ]);

    // 🏫 In House Training
    $routes->resource('in-house-training', [
        'controller' => 'InHouseTrainingController',
        'only' => ['index', 'show', 'create', 'update', 'delete']
    ]);

    // 🗓 Jadwal
    $routes->resource('jadwal', [
        'controller' => 'JadwalController',
        'only' => ['index', 'show', 'create', 'update', 'delete']
    ]);

    // 👨‍🏫 Staff Ahli
    $routes->resource('staff-ahli', [
        'controller' => 'StaffAhliController',
        'only' => ['index', 'show', 'create', 'update', 'delete']
    ]);

    // 💬 Testimoni
    $routes->resource('testimoni', [
        'controller' => 'TestimoniController',
        'only' => ['index', 'show', 'create', 'update', 'delete']
    ]);

    // 📜 Sertifikasi
    $routes->resource('sertifikasi', [
        'controller' => 'SertifikasiController',
        'only' => ['index', 'show', 'create', 'update', 'delete']
    ]);

    // 🎓 Public Training
    $routes->resource('publictraining', [
        'controller' => 'PublicController',
        'only' => ['index', 'show', 'create', 'update', 'delete']
    ]);

    // 📞 Kontak
    $routes->resource('kontak', ['controller' => 'KontakController', 'only' => ['index', 'show', 'create', 'update', 'delete']]); // 📞 Kont
    
    // 👨‍💼 Konsultan
    $routes->resource('konsultan', [
        'controller' => 'KonsultanController',
        'only' => ['index', 'show', 'create', 'update', 'delete']
    ]);
});
