<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/', function () {
//     return view('beranda');
// });

//route beranda
Route::get('/', [App\Http\Controllers\ProdukController::class, 'getProduk']);

//route tambah produk
Route::get('/produk/tambah', [App\Http\Controllers\ProdukController::class, 'getTambahProduk']);
Route::post('/tambah', [App\Http\Controllers\ProdukController::class, 'tambahProduk']);

//route detail produk 
Route::get('/produk/{id}', [App\Http\Controllers\ProdukController::class, 'getDetailProduk']);

//route edit produk
Route::get('/produk/{id}/edit', [App\Http\Controllers\ProdukController::class, 'getEditFunction']);
Route::put('/produk/{id}/edit', [App\Http\Controllers\ProdukController::class, 'editProduk']);

//route delete produk
Route::delete('/produk/{id}/delete', [App\Http\Controllers\ProdukController::class, 'deleteProduk']);

Route::get('/example', function () {
    return view('views.layout.master');
});

Route::resource('kategori', App\Http\Controllers\KategoriController::class);