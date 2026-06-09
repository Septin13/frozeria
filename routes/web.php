<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KategoriController;

Route::get('/', [BarangController::class, 'index']);

Route::resource('barang', BarangController::class);
Route::resource('kategori', KategoriController::class);
Route::view('/bantuan', 'bantuan');
