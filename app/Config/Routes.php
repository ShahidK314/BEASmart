<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Landing::index');
// Rute untuk fitur Autentikasi (Login/Logout)
$routes->get('auth', 'Auth::index');
$routes->post('auth/process', 'Auth::process');
$routes->get('auth/logout', 'Auth::logout');

// Rute untuk membuat admin pertama kali (yang sedang kamu akses)
$routes->get('auth/create_admin', 'Auth::create_admin');

// Rute untuk Dashboard
$routes->get('dashboard', 'Dashboard::index');
// Rute untuk Kriteria
$routes->get('kriteria', 'Kriteria::index');
$routes->post('kriteria/tambah', 'Kriteria::tambah');
$routes->get('kriteria/hapus/(:num)', 'Kriteria::hapus/$1');
$routes->post('kriteria/edit', 'Kriteria::edit');
// Rute untuk Mahasiswa
$routes->get('mahasiswa', 'Mahasiswa::index');
$routes->post('mahasiswa/tambah', 'Mahasiswa::tambah');
$routes->get('mahasiswa/hapus/(:num)', 'Mahasiswa::hapus/$1');
$routes->post('mahasiswa/edit', 'Mahasiswa::edit');
// Rute untuk Penilaian
$routes->get('penilaian', 'Penilaian::index');
$routes->get('penilaian/input/(:num)', 'Penilaian::input/$1');
$routes->post('penilaian/simpan', 'Penilaian::simpan');
// Rute untuk Hasil SAW
$routes->get('hasil', 'Hasil::index');