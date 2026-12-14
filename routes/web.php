<?php

use App\Http\Controllers\CaseController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\MasukController;
use App\Http\Middleware\EnsureDetektif;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

// Login
Route::get('/login', [CaseController::class, 'showLogin'])->name('login');
Route::post('/login', [CaseController::class, 'processLogin'])->name('login.process');

// Login Google
Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');

// Kartu detektif
Route::get('/masuk', [MasukController::class, 'form'])->name('masuk.form');
Route::post('/masuk', [MasukController::class, 'simpan'])->name('masuk.simpan');
Route::get('/kartu', [MasukController::class, 'kartu'])->name('kartu.show');
Route::post('/keluar', [MasukController::class, 'keluar'])->name('keluar');

// Game: hanya untuk yang sudah punya kartu / login
// Game: hanya untuk yang sudah punya kartu / login
Route::middleware(EnsureDetektif::class)->group(function () {
    Route::get('/misi', [CaseController::class, 'index'])->name('cases.index');
    Route::get('/misi/{id}', [CaseController::class, 'show'])->name('cases.show');
    Route::post('/misi/{id}/selesai', [CaseController::class, 'solve'])->name('cases.solve');
});

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/panduan', function () {
    return view('panduan');
})->name('panduan');

Route::get('/bukti', function () {
    return view('bukti.index');
})->name('bukti.index');

Route::get('/sandi', function () {
    return view('sandi.index');
})->name('sandi.index');
Route::get('/kartu-anggota', function () {
    return view('kartu.show');
})->name('kartu-anggota.index');

// Halaman game: hanya untuk yang sudah punya session detektif (middleware buatan Kakak)

Route::post('/logout', function () {
    Auth::logout();                  // keluarkan user dari akun
    session()->invalidate();         // hapus seluruh isi session (termasuk detektif_nama)
    session()->regenerateToken();    // buat token CSRF baru demi keamanan

    return redirect('/');            // kembali ke halaman utama
})->name('logout');
