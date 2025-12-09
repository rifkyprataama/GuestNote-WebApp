<?php

use App\Http\Controllers\GuestController;
use App\Http\Controllers\ProfileController; // Tambahan wajib
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Halaman Utama (Form Tamu)
Route::get('/', [GuestController::class, 'create'])->name('guest.form');
Route::post('/guest', [GuestController::class, 'store'])->name('guest.store');

// 2. Halaman Admin (Dashboard)
Route::get('/dashboard', [GuestController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// 3. Jalur Profile (INI YANG TADI HILANG DAN BIKIN ERROR)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 4. Jalur Login/Register bawaan
require __DIR__.'/auth.php';

// --- FIX: Pintu Darurat Logout (Mengatasi Error GET Method) ---
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

Route::get('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
});