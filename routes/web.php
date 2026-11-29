<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CardibryController;

// English: GET routes render pages; POST route persists a card.
// Bahasa Indonesia: Rute GET merender halaman; rute POST menyimpan kartu.
Route::get('/', [CardibryController::class, 'beranda'])->name('beranda');
Route::get('/penerbitan-kartu', [CardibryController::class, 'penerbitan'])->name('penerbitan');
Route::post('/penerbitan-kartu', [CardibryController::class, 'issue'])->name('penerbitan.issue');
Route::get('/cetak-bukti/{card?}', [CardibryController::class, 'bukti'])->name('bukti.card');
Route::get('/cetak-bukti', [CardibryController::class, 'bukti'])->name('bukti');
