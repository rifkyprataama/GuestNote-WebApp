<?php

use App\Http\Controllers\GuestController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Halaman Utama (Form Tamu - Bisa diakses siapa saja)
Route::get('/', [GuestController::class, 'create'])->name('guest.form');
Route::post('/guest', [GuestController::class, 'store'])->name('guest.store');

// 2. Halaman Admin (Dashboard)
Route::get('/dashboard', [GuestController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// 3. Jalur Khusus Admin (Profile & CRUD Tamu)
// Semua route di dalam grup ini WAJIB Login dulu
Route::middleware('auth')->group(function () {
    
    // A. Fitur Profile Bawaan Laravel
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // B. TAMBAHAN BARU: CRUD TAMU (Edit & Hapus)
    // Ini agar tombol kuning (Edit) dan merah (Hapus) berfungsi
    Route::get('/guests/{id}/edit', [GuestController::class, 'edit'])->name('guests.edit');
    Route::put('/guests/{id}', [GuestController::class, 'update'])->name('guests.update');
    Route::delete('/guests/{id}', [GuestController::class, 'destroy'])->name('guests.destroy');
});

// 4. Jalur Login/Register bawaan
require __DIR__.'/auth.php';

// --- FIX: Pintu Darurat Logout ---
Route::get('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
});