<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('lowongan', LowonganController::class);
    Route::resource('pendaftaran', PendaftaranController::class)->only(['index', 'update', 'destroy']);
    Route::get('laporan', [LaporanController::class, 'index']);
});

Route::middleware(['auth', 'role:guest'])->group(function () {
    Route::get('lowongan', [LowonganController::class, 'index']);
    Route::post('pendaftaran', [PendaftaranController::class, 'store']);
});

require __DIR__.'/auth.php';
