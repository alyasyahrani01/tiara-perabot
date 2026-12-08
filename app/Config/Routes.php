<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Halaman 404 memakai layout Tiara Perabot
$routes->set404Override('App\Controllers\Errors::show404');

// ---------------------------------------------------------------
// Halaman publik
// ---------------------------------------------------------------
$routes->get('/', 'Home::index');
$routes->get('katalog', 'Catalog::index');
$routes->get('produk/(:segment)', 'Catalog::show/$1');
$routes->get('testimoni', 'Testimonial::index');
$routes->get('tentang', 'Pages::about');

// Keranjang (tamu boleh mengisi keranjang)
$routes->get('keranjang', 'Cart::index');
$routes->post('keranjang/tambah', 'Cart::add');
$routes->post('keranjang/ubah', 'Cart::update');
$routes->post('keranjang/hapus', 'Cart::remove');

// Autentikasi
$routes->get('login', 'Auth::login', ['filter' => 'guest']);
$routes->post('login', 'Auth::attemptLogin', ['filter' => 'guest']);
$routes->get('register', 'Auth::register', ['filter' => 'guest']);
$routes->post('register', 'Auth::attemptRegister', ['filter' => 'guest']);
$routes->post('logout', 'Auth::logout', ['filter' => 'auth']);

// ---------------------------------------------------------------
// Halaman wajib login
// ---------------------------------------------------------------
$routes->get('profil', 'Profile::index', ['filter' => 'auth']);
$routes->post('profil', 'Profile::update', ['filter' => 'auth']);
$routes->post('profil/password', 'Profile::password', ['filter' => 'auth']);

$routes->get('checkout', 'Checkout::index', ['filter' => 'auth']);
$routes->post('checkout', 'Checkout::process', ['filter' => 'auth']);

$routes->get('pesanan', 'Orders::index', ['filter' => 'auth']);
$routes->get('pesanan/memproses/(:segment)', 'Orders::processing/$1', ['filter' => 'auth']);
$routes->get('pesanan/berhasil/(:segment)', 'Orders::success/$1', ['filter' => 'auth']);
$routes->post('pesanan/(:segment)/bayar', 'Orders::pay/$1', ['filter' => 'auth']);
$routes->post('pesanan/(:segment)/ulasan', 'Orders::review/$1', ['filter' => 'auth']);
$routes->get('pesanan/(:segment)', 'Orders::show/$1', ['filter' => 'auth']);

// Pengajuan furniture custom
$routes->get('custom', 'Custom::index', ['filter' => 'auth']);
$routes->post('custom', 'Custom::submit', ['filter' => 'auth']);
$routes->get('custom/berhasil/(:segment)', 'Custom::success/$1', ['filter' => 'auth']);
$routes->get('pengajuan/(:segment)/foto', 'Custom::photo/$1', ['filter' => 'auth']);
$routes->get('pengajuan/(:segment)', 'Custom::show/$1', ['filter' => 'auth']);