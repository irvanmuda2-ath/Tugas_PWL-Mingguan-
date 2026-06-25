<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\KontakController;

Route::get('/', [HomeController::class, 'index']);

Route::get('/mahasiswa', [MahasiswaController::class, 'index']);

Route::get('/dosen', [DosenController::class, 'index']);

Route::get('/matakuliah', [MatakuliahController::class, 'index']);

Route::get('/kontak', [KontakController::class, 'index']);