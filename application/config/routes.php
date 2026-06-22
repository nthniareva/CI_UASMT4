<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'home';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// LOGIN ADMIN
$route['login'] = 'login/index';
$route['login/proses_login'] = 'login/proses_login';
$route['logout'] = 'login/logout';

// ADMIN
$route['admin/dashboard'] = 'admin/dashboard';
$route['admin/pendaftaran'] = 'admin/pendaftaran';
$route['admin/pendaftaran/detail/(:num)'] = 'admin/detail_pendaftaran/$1';
$route['admin/pendaftaran/setujui/(:num)'] = 'admin/setujui_pendaftaran/$1';
$route['admin/pendaftaran/tolak/(:num)'] = 'admin/tolak_pendaftaran/$1';
$route['admin/pasien'] = 'admin/pasien';
$route['admin/pasien/tambah'] = 'admin/tambah_pasien';
$route['admin/pasien/edit/(:num)'] = 'admin/edit_pasien/$1';
$route['admin/pasien/hapus/(:num)'] = 'admin/hapus_pasien/$1';
$route['admin/laporan'] = 'admin/laporan';
$route['admin/laporan/csv'] = 'admin/laporan_csv';
$route['admin/laporan/pdf'] = 'admin/laporan_pdf';

// PASIEN
$route['pasien/login'] = 'pasien/login_pasien';
$route['pasien/proses_login'] = 'pasien/proses_login';
$route['pasien/daftar'] = 'pasien/daftar_pasien';
$route['pasien/form'] = 'pasien/form_pendaftaran';
$route['pasien/simpan'] = 'pasien/simpan_pendaftaran';
$route['pasien/status'] = 'pasien/status_pendaftaran';
$route['pasien/logout'] = 'pasien/logout_pasien';