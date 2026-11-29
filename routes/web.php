<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KartuController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/beranda', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/bukti-penerbitan', [KartuController::class, 'index'])->name('kartu.index');
Route::get('/penerbitan-kartu', [KartuController::class, 'create'])->name('kartu.create');

