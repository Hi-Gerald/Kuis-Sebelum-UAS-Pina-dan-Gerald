<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\PenyewaController;

use App\Http\Controllers\KontrakSewaController;

use App\Http\Controllers\PembayaranController;

use App\Http\Controllers\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');





// TODO: Import controllers yang sudah dibuat


// TODO: Route untuk Dashboard (halaman utama)
Route::get('/', function () {
    return redirect()->route('dashboard');
});
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// TODO: Resource routes untuk CRUD Kamar
// Route::resource('kamar', KamarController::class);
Route::resource('kamar', KamarController::class);
// TODO: Resource routes untuk CRUD Penyewa
// Route::resource('penyewa', PenyewaController::class);
Route::resource('penyewa', PenyewaController::class);
// TODO: Resource routes untuk CRUD Kontrak Sewa
// Route::resource('kontrak-sewa', KontrakSewaController::class);
Route::resource('kontrak', KontrakSewaController::class);
Route::patch('kontrak/{kontrak}/status', [KontrakSewaController::class, 'updateStatus'])->name('kontrak.status');
// TODO: Resource routes untuk CRUD Pembayaran
// Route::resource('pembayaran', PembayaranController::class);
Route::resource('pembayaran', PembayaranController::class);