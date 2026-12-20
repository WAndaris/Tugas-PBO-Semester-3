<?php

use App\Http\Controllers\JadwalKuliahController;
use App\Http\Controllers\RuangController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/jadwal');

// 7 route CRUD jadwal: index, create, store, show, edit, update, destroy
Route::resource('jadwal', JadwalKuliahController::class);

// ruang cuma butuh daftar dan hapus
Route::resource('ruang', RuangController::class)->only(['index', 'destroy']);
