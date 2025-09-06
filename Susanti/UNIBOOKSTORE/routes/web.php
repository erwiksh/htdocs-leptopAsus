<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AdminController;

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

Route::get('/', [BukuController::class, 'buku'])->name('home');
Route::patch('buku/{b}/buy', [BukuController::class, 'buy'])->name('buku.buy');
Route::get('admin', [AdminController::class, 'bukuAdmin'])->name('buku.admin');
Route::get('bukutambah', [AdminController::class, 'create'])->name('buku.tambah');
Route::post('bukutambah', [AdminController::class, 'store'])->name('buku.simpan');
Route::delete('admin/{buku}', [AdminController::class, 'destroy'])->name('admin.destroy');
Route::get('admin/{id}', [AdminController::class, 'edit'])->name('buku.edit');
Route::put('admin/{id}', [AdminController::class, 'update'])->name('buku.update');

Route::get('penerbit', [AdminController::class, 'penerbitAdmin'])->name('penerbit.admin');
Route::get('penerbittambah', [AdminController::class, 'tambah'])->name('penerbit.tambah');
Route::post('penerbittambah', [AdminController::class, 'tambahsimpan'])->name('penerbit.simpan');
Route::delete('penerbit/{penerbit}', [AdminController::class, 'destroypenerbit'])->name('penerbit.destroy');
Route::get('penerbit/{id}', [AdminController::class, 'editpenerbit'])->name('penerbit.edit');
Route::put('penerbit/{id}', [AdminController::class, 'updatepenerbit'])->name('penerbit.update');

Route::get('pengadaan', [AdminController::class, 'pengadaan'])->name('pengadaan.admin');
Route::get('search', [AdminController::class, 'search'])->name('search');