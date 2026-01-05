<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PesanController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/about', function () {
    return view('about');
});
Route::get('/tentang-kami', function () {
    return view('tentangkami');
});


Route::get('/produk',[ProductController::class,'index'])->name('listProduk');

Route::get('/pesan', [PesanController::class, 'index'])->name('pesan.index');
Route::post('/pesan', [PesanController::class, 'store'])->name('pesan.store');

Route::get('/produk', [ProductController::class, 'index'])->name('produk');
Route::get('/produk', [ProductController::class, 'index']);
Route::get('/produk/{id}', [App\Http\Controllers\ProductController::class, 'detail']);