<?php

use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\TokoController;
use App\Http\Controllers\SepatuController;
use Illuminate\Support\Facades\Route;



Route::get('/sepatu', [SepatuController::class, 'index'])->name('sepatu.index');
Route::get('/sepatu/create', [SepatuController::class, 'create'])->name('sepatu.create');
Route::get('/sepatu/{sepatu}', [SepatuController::class, 'show'])->name('sepatu.show');
Route::post('/sepatu', [SepatuController::class, 'store'])->name('sepatu.store');
Route::get('/sepatu/{sepatu}/edit', [SepatuController::class, 'edit'])->name('sepatu.edit');
Route::put('/sepatu/{sepatu}/edit', [SepatuController::class, 'update'])->name('sepatu.update');
Route::delete('/sepatu/{sepatu}/edit', [SepatuController::class, 'destroy'])->name('sepatu.destroy');

Route::get('/toko', [TokoController::class, 'index'])->name('toko.index');

Route::get('/toko/create', [TokoController::class, 'create'])->name('toko.create');

Route::get('/toko/create', [TokoController::class, 'create'])->name('toko.create');

Route::get('/toko/{toko}', [TokoController::class, 'show'])->name('toko.show');
Route::post('/toko', [TokoController::class, 'store'])->name('toko.store');
Route::post('/toko', [TokoController::class, 'store'])->name('toko.store');

Route::get('/toko/{toko}/edit', [TokoController::class, 'edit'])->name('toko.edit');
Route::put('/toko/{toko}', [TokoController::class, 'update'])->name('toko.update');
Route::delete('/toko/{toko}', [TokoController::class, 'destroy'])->name('toko.destroy');
Route::get('/karyawan', [KaryawanController::class, 'index'])->name('karyawan.index');
Route::get('/karyawan', [KaryawanController::class, 'index'])->name('karyawan.index');
Route::get('/karyawan/create', [KaryawanController::class, 'create'])->name('karyawan.create');
Route::post('/karyawan', [KaryawanController::class, 'store'])->name('karyawan.store');

Route::get('/karyawan/{karyawan}/edit', [KaryawanController::class, 'edit'])->name('karyawan.edit');
Route::put('/karyawan/{karyawan}', [KaryawanController::class, 'update'])->name('karyawan.update');
Route::delete('/karyawan/{karyawan}', [KaryawanController::class, 'destroy'])->name('karyawan.destroy');
Route::get('/', function () {
    return to_route('sepatu.index');
});
