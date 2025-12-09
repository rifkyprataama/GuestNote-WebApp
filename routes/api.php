<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\GuestApiController; // <--- Panggil Controller yang sudah kita buat

/*
|--------------------------------------------------------------------------
| API Routes (GuestNote)
|--------------------------------------------------------------------------
*/

// Group Route untuk tamu
// Endpoint: http://127.0.0.1:8000/api/guests

// 1. GET: Untuk mengambil/melihat data (Read)
Route::get('/guests', [GuestApiController::class, 'index']);

// 2. POST: Untuk menyimpan data baru dari aplikasi luar (Create)
Route::post('/guests', [GuestApiController::class, 'store']);