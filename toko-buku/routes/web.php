<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// CRUD Buku - pakai resource route (1 baris = 6 route sekaligus)
Route::resource('buku', BukuController::class);
