<?php

use App\Http\Controllers\JadwalKuliahController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/jadwal');

// URI statis (/create) harus ditulis sebelum URI dinamis (/{kode})
// supaya kata "create" tidak dianggap sebagai parameter kode.
Route::get('/jadwal', [JadwalKuliahController::class, 'index'])->name('jadwal.index');
Route::get('/jadwal/create', [JadwalKuliahController::class, 'create'])->name('jadwal.create');
Route::post('/jadwal', [JadwalKuliahController::class, 'store'])->name('jadwal.store');
Route::get('/jadwal/{kode}', [JadwalKuliahController::class, 'show'])->name('jadwal.show');
Route::get('/jadwal/{kode}/edit', [JadwalKuliahController::class, 'edit'])->name('jadwal.edit');
Route::match(['put', 'patch'], '/jadwal/{kode}', [JadwalKuliahController::class, 'update'])->name('jadwal.update');
Route::delete('/jadwal/{kode}', [JadwalKuliahController::class, 'destroy'])->name('jadwal.destroy');
