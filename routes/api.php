<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PencatatanMeterController;
use App\Http\Controllers\Api\MasterMeteranController;

// ==========================================
// RUTE PUBLIC (Bisa diakses tanpa login)
// ==========================================
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);

// ==========================================
// RUTE PROTECTED (Wajib pakai Token dari Flutter)
// ==========================================
Route::middleware('auth:sanctum')->group(function () {
    
    // Rute Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // RUTE PROFIL & EDIT AKUN
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::post('/profile/update', [AuthController::class, 'updateProfile']);

    // RUTE SINKRONISASI & RIWAYAT PENCATATAN
    Route::post('/pencatatan/sync', [PencatatanMeterController::class, 'sync']);
    Route::get('/pencatatan/riwayat', [PencatatanMeterController::class, 'riwayat']);

    Route::get('/master-meteran', [MasterMeteranController::class, 'index']);
});