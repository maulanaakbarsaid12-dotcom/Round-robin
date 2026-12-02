<?php

use App\Http\Controllers\RoundRobinController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RoundRobinController::class, 'index'])->name('home');
Route::post('/hitung', [RoundRobinController::class, 'hitung'])->name('hitung');
Route::get('/simulasi/{simulasi}', [RoundRobinController::class, 'show'])->name('simulasi.show');
Route::delete('/simulasi/{simulasi}', [RoundRobinController::class, 'destroy'])->name('simulasi.destroy');
Route::delete('/simulasi', [RoundRobinController::class, 'hapusSemua'])->name('simulasi.hapus-semua');