<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// Auth (publik)
$routes->get('login',  'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->get('logout', 'Auth::logout', ['filter' => 'auth']);

// Semua route di bawah ini wajib login.
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'Dashboard::index');

    $routes->group('dashboard', static function ($routes) {
        $routes->get('/', 'Dashboard::index');
    });

    // Master Data — hanya admin.
    $routes->group('tahun-ajaran', ['filter' => 'role:admin'], static function ($routes) {
        $routes->get('/', 'TahunAjaran::index');
        $routes->get('create', 'TahunAjaran::create');
        $routes->post('store', 'TahunAjaran::store');
        $routes->get('edit/(:num)', 'TahunAjaran::edit/$1');
        $routes->post('update/(:num)', 'TahunAjaran::update/$1');
        $routes->get('delete/(:num)', 'TahunAjaran::delete/$1');
        $routes->get('aktifkan/(:num)', 'TahunAjaran::aktifkan/$1');
    });

    $routes->group('kategori', ['filter' => 'role:admin'], static function ($routes) {
        $routes->get('/', 'Kategori::index');
        $routes->get('create', 'Kategori::create');
        $routes->post('store', 'Kategori::store');
        $routes->get('edit/(:num)', 'Kategori::edit/$1');
        $routes->post('update/(:num)', 'Kategori::update/$1');
        $routes->get('delete/(:num)', 'Kategori::delete/$1');
    });

    // Manajemen pengguna — hanya admin.
    $routes->group('pengguna', ['filter' => 'role:admin'], static function ($routes) {
        $routes->get('/', 'Pengguna::index');
        $routes->get('create', 'Pengguna::create');
        $routes->post('store', 'Pengguna::store');
        $routes->get('edit/(:num)', 'Pengguna::edit/$1');
        $routes->post('update/(:num)', 'Pengguna::update/$1');
        $routes->get('delete/(:num)', 'Pengguna::delete/$1');
    });

    // Transaksi — bendahara boleh lihat & tambah. Edit/update/delete khusus admin.
    $routes->group('transaksi', static function ($routes) {
        $routes->get('/', 'Transaksi::index');
        $routes->get('create', 'Transaksi::create');
        $routes->post('store', 'Transaksi::store');
        $routes->group('', ['filter' => 'role:admin'], static function ($routes) {
            $routes->get('edit/(:num)', 'Transaksi::edit/$1');
            $routes->post('update/(:num)', 'Transaksi::update/$1');
            $routes->get('delete/(:num)', 'Transaksi::delete/$1');
        });
    });

    $routes->group('buku-kas', static function ($routes) {
        $routes->get('/', 'BukuKas::index');
    });

    $routes->group('laporan', static function ($routes) {
        $routes->get('bulanan', 'Laporan::bulanan');
        $routes->get('bulanan/export', 'Laporan::exportBulanan');
        $routes->get('tahunan', 'Laporan::tahunan');
        $routes->get('tahunan/export', 'Laporan::exportTahunan');
        $routes->get('tahun-ajaran', 'Laporan::tahunAjaran');
        $routes->get('tahun-ajaran/export', 'Laporan::exportTahunAjaran');
    });

    // Profil pengguna sendiri.
    $routes->group('profil', static function ($routes) {
        $routes->get('/', 'Profil::index');
        $routes->post('update', 'Profil::update');
        $routes->post('ubah-password', 'Profil::ubahPassword');
    });
});
