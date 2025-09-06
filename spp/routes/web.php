<?php

use App\Http\Controllers\SiswaController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\SesiController;
use App\Http\Middleware\UserAkses;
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

Route::middleware(['guest'])->group(function (){
    Route::get('/',[SesiController::class, 'index'])->name('login');
    Route::post('/',[SesiController::class, 'login']);
});


Route::middleware(['auth'])->group(function(){
    Route::get('/admin',[PetugasController::class, 'index']);
    Route::get('/admin/siswa',[PetugasController::class, 'siswa'])->middleware('userAkses:siswa');
    Route::get('/admin/admin',[PetugasController::class, 'index'])->middleware('userAkses:admin');
    Route::get('/logout',[SesiController::class, 'logout']);  
    
     // Tambahkan rute untuk halaman "siswa"
     Route::get('/home', [SiswaController::class, 'index'])->middleware('userAkses:siswa');
     Route::get('/profile', [SiswaController::class, 'siswa'])->middleware('userAkses:siswa');
     Route::get('/pembayaran', [SiswaController::class, 'pembayaran'])->middleware('userAkses:siswa');
     Route::get('/tambahpembayaran', [SiswaController::class, 'tambahpembayaran'])->middleware(('userAkses:siswa'));

      // Tambahkan rute untuk halaman "admin"
      Route::get('/page', [PetugasController::class, 'admin'])->middleware('userAkses:admin');
      Route::get('/datasiswa', [PetugasController::class, 'datasiswa'])->middleware('userAkses:admin');
      Route::get('/tambah', [PetugasController::class, 'tambah'])->middleware('userAkses:admin');
      Route::get('/tambahdatasiswa', [PetugasController::class, 'tambahdatasiswa'])->middleware('userAkses:admin');
      Route::get('/datasiswaperorang', [PetugasController::class, 'datasiswaperorang'])->middleware('userAkses:admin');
});

