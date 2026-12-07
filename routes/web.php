<?php

use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MahasiswaController::class, 'index'])->name('mahasiswa.form');
Route::post('/simpan', [MahasiswaController::class, 'simpan'])->name('mahasiswa.simpan');
Route::get('/tampil', [MahasiswaController::class, 'tampil'])->name('mahasiswa.tampil');
Route::post('/hapus-session', [MahasiswaController::class, 'hapus'])->name('mahasiswa.hapus');

Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome');
