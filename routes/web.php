<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;

// SEBELUMNYA: Route::get('/', function () { return view('home'); });
// SEKARANG: Diubah agar memanggil fungsi index di ProdukController
Route::get('/', [ProdukController::class, 'index']);

// Tetap pertahankan ini untuk rute CRUD otomatis
Route::resource('produk', ProdukController::class);