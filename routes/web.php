<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LowonganController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\LaporanController;
use App\Http\Middleware\RoleMiddleware;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $pendaftar = null;
    if (auth()->check() && auth()->user()->role === 'admin') {
        $pendaftar = \App\Models\Pendaftar::with('lowongan')->orderByDesc('created_at')->get();
    }
    return view('dashboard', compact('pendaftar'));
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
    // Approval routes for admin
    Route::get('approval', [\App\Http\Controllers\ApprovalController::class, 'index'])->name('approval.index');
    Route::patch('approval/{id}/accept', [\App\Http\Controllers\ApprovalController::class, 'accept'])->name('approval.accept');
    Route::patch('approval/{id}/reject', [\App\Http\Controllers\ApprovalController::class, 'reject'])->name('approval.reject');
});

Route::middleware(['auth', 'role:guest'])->group(function () {
    Route::get('pendaftaran/create', [PendaftaranController::class, 'create'])->name('pendaftaran.create');
    Route::post('pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
});

require __DIR__.'/auth.php';
