<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes(['register' => false]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::livewire('/pengguna', 'pengguna')->name('pengguna')->middleware('auth', 'can:admin');
Route::livewire('/tarif', 'tarif')->name('tarif')->middleware('auth', 'can:admin');
Route::livewire('/area', 'area')->name('area')->middleware('auth', 'can:admin');
Route::livewire('/kendaraan', 'kendaraan')->name('kendaraan')->middleware('auth', 'can:admin');
Route::livewire('/transaksi', 'transaksi')->name('transaksi')->middleware('auth', 'can:petugas');
Route::livewire('/cetak', 'cetak')->name('cetak')->middleware('auth', 'can:petugas');
Route::get('/cetakstruk/{data}', [HomeController::class, 'cetak'])->middleware('auth', 'can:petugas');;