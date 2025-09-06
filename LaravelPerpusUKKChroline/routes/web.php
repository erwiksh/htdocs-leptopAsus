<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('index');
});

//Route untuk search
Route::get('/buku/admin/cari', 'AdminController@bukucariadmin');

//Route untuk Tampilan Buku
Route::get('/buku', 'AdminController@bukutampil');
Route::get('/buku/cari', 'AdminController@bukucari');


//Route untuk Tampilan Admin
Route::get('/admin', function () {
    return view('halaman/admin/view_admin');    
});

//Route untuk Tampilan buku Admin
Route::get('/bukuadmin', 'AdminController@bukutampiladmin');
Route::post('/buku/tambah','AdminController@bukutambah');
Route::get('/buku/hapus/{id_buku}','AdminController@bukuhapus');
Route::put('/buku/edit/{id_buku}', 'AdminController@bukuedit');
Route::get('/buku/admin/cari', 'AdminController@bukucariadmin');


//Route untuk Tampilan Penerbit Admin
Route::get('/penerbitadmin', 'PenerbitController@penerbittampiladmin');
Route::post('/penerbit/tambah','PenerbitController@penerbittambah');
Route::get('/penerbit/hapus/{id_penerbit}','PenerbitController@penerbithapus');
Route::put('/penerbit/edit/{id_penerbit}', 'PenerbitController@penerbitedit');
