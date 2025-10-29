<?php

use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\TamuController;
use Illuminate\Support\Facades\Route;

Route::get('/form', [MahasiswaController::class, 'form']);
Route::post('/simpan', [MahasiswaController::class, 'simpan']);
Route::get('/daftar-mahasiswa', [MahasiswaController::class, 'daftar']);

Route::get('/formTamu', [TamuController::class, 'formTamu']);
Route::post('/simpanTamu', [TamuController::class, 'simpanTamu']);
Route::get('/daftar-tamu', [TamuController::class, 'daftarTamu']);