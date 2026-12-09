<?php

use App\Http\Controllers\CaseController;
use App\Http\Controllers\MasukController;
use Illuminate\Support\Facades\Route;

// Halaman Beranda & Login Detektif
Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/login', [CaseController::class, 'showLogin'])->name('login');
Route::post('/login', [CaseController::class, 'processLogin'])->name('detektif.login');
Route::get('/logout', [CaseController::class, 'logout'])->name('detektif.logout');

// Halaman Daftar Misi / Peta Level (tetap memakai /misi sesuai proyek tim)
Route::get('/misi', [CaseController::class, 'index'])->name('cases.index');
Route::get('/misi/{id}', [CaseController::class, 'show'])->name('cases.show');
Route::get('/sandi', function () {
    return view('sandi.index');
})->name('sandi.index');
Route::get('/bukti', function () {
    return view('bukti.index');
})->name('bukti.index');

Route::get('/masuk', [MasukController::class, 'form'])->name('masuk');
Route::post('/masuk', [MasukController::class, 'simpan'])->name('masuk.simpan');
Route::post('/keluar', [MasukController::class, 'keluar'])->name('keluar');
