<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\PeminjamanController;

// Mengarahkan halaman utama langsung ke index buku
Route::get('/', function () {
    return redirect()->route('buku.index');
});

// Modul Buku (Menggunakan Resource Controller)
Route::resource('buku', BukuController::class);

// Modul Anggota (Menggunakan Resource Controller)
Route::resource('anggota', AnggotaController::class);

// Modul Peminjaman (Menggunakan Resource Controller)
Route::resource('peminjaman', PeminjamanController::class);



