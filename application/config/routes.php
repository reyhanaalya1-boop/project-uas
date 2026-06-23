<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'auth';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['login'] = 'auth/login';
$route['authenticate'] = 'auth/authenticate';
$route['logout'] = 'auth/logout';

$route['dashboard'] = 'dashboard/index';

$route['produk'] = 'produk/index';
$route['produk/create'] = 'produk/create';
$route['produk/store'] = 'produk/store';
$route['produk/edit/(:num)'] = 'produk/edit/$1';
$route['produk/update/(:num)'] = 'produk/update/$1';
$route['produk/delete/(:num)'] = 'produk/delete/$1';

$route['pelanggan'] = 'pelanggan/index';
$route['pelanggan/create'] = 'pelanggan/create';
$route['pelanggan/store'] = 'pelanggan/store';
$route['pelanggan/edit/(:num)'] = 'pelanggan/edit/$1';
$route['pelanggan/update/(:num)'] = 'pelanggan/update/$1';
$route['pelanggan/delete/(:num)'] = 'pelanggan/delete/$1';

$route['sales'] = 'sales/index';
$route['sales/create'] = 'sales/create';
$route['sales/store'] = 'sales/store';
$route['sales/edit/(:num)'] = 'sales/edit/$1';
$route['sales/update/(:num)'] = 'sales/update/$1';
$route['sales/delete/(:num)'] = 'sales/delete/$1';

$route['order'] = 'order/index';
$route['order/create'] = 'order/create';
$route['order/store'] = 'order/store';
$route['order/show/(:num)'] = 'order/show/$1';
$route['order/updateStatus/(:num)'] = 'order/updateStatus/$1';

$route['laporan'] = 'laporan/index';
$route['laporan/pdf'] = 'laporan/pdf';
