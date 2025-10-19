<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Tabungancontroller;

Route::get('/', [TabunganController::class, 'index'])->name('home');
Route::get('/tabungan', [TabunganController::class, 'index'])->name('tabungan.index');
Route::post('/tabungan', [TabunganController::class, 'store'])->name('tabungan.store');
Route::delete('/tabungan/{id}', [TabunganController::class, 'destroy'])->name('tabungan.destroy');
Route::get('/tabungan/{id}/edit', [TabunganController::class, 'edit'])->name('tabungan.edit');
Route::put('/tabungan/{id}', [TabunganController::class, 'update'])->name('tabungan.update');