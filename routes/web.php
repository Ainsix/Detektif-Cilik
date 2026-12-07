<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CaseController;

Route::get('/', function () {
    return view('home');
});

Route::get('/misi', [CaseController::class, 'index'])->name('cases.index');
Route::get('/misi/{id}', [CaseController::class, 'show'])->name('cases.show');