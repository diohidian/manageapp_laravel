<?php

use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProdukController::class, 'getProduk'])
    ->name('produk.index');

Route::get('/produk/tambah', [ProdukController::class, 'getTambahProduk'])
    ->name('produk.create');
Route::post('/tambah', [ProdukController::class, 'tambahProduk'])
    ->name('produk.store');
Route::get('/produk/{id}/edit', [ProdukController::class, 'getEditFunction'])
    ->name('produk.edit');
Route::put('/produk/{id}/edit', [ProdukController::class, 'editProduk'])
    ->name('produk.update');
Route::delete('/produk/{id}/delete', [ProdukController::class, 'deleteProduk'])
    ->name('produk.destroy');
Route::get('/produk/{id}', [ProdukController::class, 'getDetailProduk'])
    ->name('produk.show');

Route::resource('kategori', KategoriController::class)
    ->except(['edit']);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';