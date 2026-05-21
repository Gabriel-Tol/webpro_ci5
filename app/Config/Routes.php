<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Admin::login');
$routes->get('/home/coba-parameter/(:alpha)/(:num)/(:alphanum)', 'Home::belajar_segment/$1/$2/$3');

// Routes ubntuk login admin
$routes->get('/admin/login-admin', 'Admin::login');
$routes->get('/admin/dashboard-admin', 'Admin::dashboard');
$routes->post('/admin/autentikasi-login', 'Admin::autentikasi');
$routes->get('/admin/logout', 'Admin::logout');


// Master Data Admin
$routes->get('/admin/master-data-admin', 'Admin::master_data_admin');
$routes->get('/admin/input-admin', 'Admin::input_admin');
$routes->post('/admin/simpan-admin', 'Admin::simpan_admin');
$routes->get('/admin/edit-admin/(:alphanum)', 'Admin::edit_admin/$1');
$routes->post('/admin/update-admin', 'Admin::update_admin');
$routes->get('/admin/hapus-admin/(:alphanum)', 'Admin::hapus_admin/$1');

// Master data buku
$routes->get('/admin/master-data-buku', 'Admin::master_data_buku');
$routes->get('/admin/input-buku', 'Admin::input_buku');
$routes->post('/admin/simpan-buku', 'Admin::simpan_buku');
$routes->get('/admin/edit-buku/(:alphanum)', 'Admin::edit_buku/$1');
$routes->post('/admin/update-buku', 'Admin::update_buku');
$routes->get('/admin/hapus-buku/(:alphanum)', 'Admin::hapus_buku/$1');

// Module Anggota
$routes->get('/admin/master-data-anggota', 'Admin::master_data_anggota');
$routes->get('/admin/input-anggota', 'Admin::input_anggota');
$routes->post('/admin/simpan-anggota', 'Admin::simpan_anggota');
$routes->get('/admin/edit-anggota/(:alphanum)', 'Admin::edit_anggota/$1');
$routes->post('/admin/update-anggota', 'Admin::update_anggota');
$routes->get('/admin/hapus-anggota/(:alphanum)', 'Admin::hapus_anggota/$1');

// Module Rak
$routes->get('/admin/master-data-rak', 'Admin::master_data_rak');
$routes->get('/admin/input-rak', 'Admin::input_rak');
$routes->post('/admin/simpan-rak', 'Admin::simpan_rak');
$routes->get('/admin/edit-rak/(:alphanum)', 'Admin::edit_rak/$1');
$routes->post('/admin/update-rak', 'Admin::update_rak');
$routes->get('/admin/hapus-rak/(:alphanum)', 'Admin::hapus_rak/$1');

// Module Kategori
$routes->get('/admin/master-data-kategori', 'Admin::master_data_kategori');
$routes->get('/admin/input-kategori', 'Admin::input_kategori');
$routes->post('/admin/simpan-kategori', 'Admin::simpan_kategori');
$routes->get('/admin/edit-kategori/(:alphanum)', 'Admin::edit_kategori/$1');
$routes->post('/admin/update-kategori', 'Admin::update_kategori');
$routes->get('/admin/hapus-kategori/(:alphanum)', 'Admin::hapus_kategori/$1');

// Transaksi Peminjaman
$routes->get('/admin/peminjaman-step1', 'Admin::peminjaman_step1');
$routes->post('/admin/proses-peminjaman-step1', 'Admin::proses_peminjaman_step1');
$routes->get('/admin/peminjaman-step2', 'Admin::peminjaman_step2');
$routes->get('/admin/simpan-temp-pinjam/(:alphanum)', 'Admin::simpan_temp_pinjam/$1');
$routes->get('/admin/hapus-temp/(:alphanum)', 'Admin::hapus_temp/$1');
$routes->get('/admin/simpan-transaksi-peminjaman', 'Admin::simpan_transaksi_peminjaman');
$routes->get('/admin/data-transaksi-peminjaman', 'Admin::data_transaksi_peminjaman');
$routes->get('/admin/detail-transaksi-peminjaman/(:alphanum)', 'Admin::detail_transaksi_peminjaman/$1');
$routes->get('/admin/hapus-transaksi-peminjaman/(:alphanum)', 'Admin::hapus_transaksi_peminjaman/$1');