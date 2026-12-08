<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CaseController;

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