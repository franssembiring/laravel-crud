<?php

use App\Http\Controllers\BelajarController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\RoleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
// method : GET, POST, PUT, DELETE, PATCH
// GET : Lihat dan Baca Data
// POST : Mengirim data dari form, aksinya (INSERT)
// PUT : Mengirim data dari form, aksinya (UPDATE)
// DELETE : Mengirim data dari form, aksinya (DELETE)
// PATCH : Mengirim data dari form, aksinya (UPDATE) cuma 1
Route::get('counting', [BelajarController::class, 'index']);
Route::get('salam', [BelajarController::class, 'greeting']);
Route::get('hitung-tambah',[BelajarController::class, 'tambah'])->name('hitung-tambah');

// kurang
Route::get('hitung-kurang',[BelajarController::class, 'indexKurang']);
Route::post('action-kurang', [BelajarController::class, 'kurang'])->name("action-kurang");

// bagi
Route::get('hitung-bagi',[BelajarController::class, 'indexBagi']);
Route::post('action-bagi', [BelajarController::class, 'bagi'])->name("action-bagi");

// kali
Route::get('hitung-kali',[BelajarController::class, 'indexKali']);
Route::post('action-kali', [BelajarController::class, 'kali'])->name("action-kali");

// PesertaController
Route::get('peserta', [PesertaController::class, 'index']);
Route::get('create', [PesertaController::class, 'create'])->name("create");

Route::post('store-peserta', [PesertaController::class, 'store'])->name('store-peserta');
Route::get('edit/{id}', [PesertaController::class, 'edit'])->name('edit.peserta');
Route::put('update/{id}', [PesertaController::class, 'update'])->name('update.peserta');
Route::delete('delete.peserta/{id}', [PesertaController::class, 'delete'])->name('delete.peserta');

// Role
Route::resource('role', RoleController::class);
