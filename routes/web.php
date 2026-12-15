<?php

use App\Http\Controllers\CaseController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\MasukController;
use App\Http\Middleware\EnsureDetektif;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

// Halaman Utama & Informasi
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/panduan', function () {
    return view('panduan');
})->name('panduan');

Route::get('/bukti', function () {
    return view('bukti.index');
})->name('bukti.index');

Route::get('/sandi', function () {
    return view('sandi.index');
})->name('sandi.index');

// Login & Google Auth
Route::get('/login', [CaseController::class, 'showLogin'])->name('login');
Route::post('/login', [CaseController::class, 'processLogin'])->name('login.process');
Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');

// Kartu detektif
Route::get('/masuk', [MasukController::class, 'form'])->name('masuk.form');
Route::post('/masuk', [MasukController::class, 'simpan'])->name('masuk.simpan');
Route::get('/kartu-anggota', [MasukController::class, 'kartu'])->name('kartu-anggota.index');
Route::post('/keluar', [MasukController::class, 'keluar'])->name('keluar');

// Logout
Route::post('/logout', function () {
    Auth::logout();
    session()->invalidate();
    session()->regenerateToken();

    return redirect('/');
})->name('logout');

// Halaman game: hanya untuk yang sudah punya kartu / login
Route::middleware(EnsureDetektif::class)->group(function () {
    Route::get('/misi', [CaseController::class, 'index'])->name('cases.index');
    Route::get('/misi/{id}', [CaseController::class, 'show'])->name('cases.show');
    Route::get('/misi/{id}/tersangka', [CaseController::class, 'suspects'])->name('cases.suspects');
    Route::post('/misi/{id}/selesai', [CaseController::class, 'solve'])->name('cases.solve');
    Route::post('/misi/{id}/reset', [CaseController::class, 'resetCase'])->name('cases.reset');
});
<<<<<<< HEAD

Route::post('/misi/{id}/selesai', [CaseController::class, 'solve'])
    ->name('cases.solve');
=======
Route::get('/tes-404', fn () => abort(404));
Route::get('/tes-419', fn () => abort(419));
>>>>>>> 4394cead14bc8f42f77813e32f1d591f7f964b03
