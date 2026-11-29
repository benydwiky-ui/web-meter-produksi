<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PencatatanMeterController;
use App\Http\Controllers\Admin\HargaBeliController;
use App\Http\Controllers\Admin\SumberAirController;
use App\Http\Controllers\Admin\KelolaPetugasController;
use App\Http\Controllers\Admin\LaporanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

Route::get('/', function () {
    return redirect('/login');
});

// ==========================================
// RUTE PUBLIC (Belum Login)
// ==========================================

// --- Login ---
Route::get('/login', function () {
    return view('auth.login');
})->name('login');
Route::post('/login', [LoginController::class, 'login']);

// --- BLOKIR RUTE REGISTER ---
Route::get('/register', function () {
    return redirect('/login'); 
});

// --- Lupa Password ---
Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->name('password.request');

Route::post('/forgot-password', function (Request $request) {
    $request->validate(['email' => 'required|email']);
    $status = Password::sendResetLink($request->only('email'));
    return $status === Password::RESET_LINK_SENT
                ? back()->with(['status' => __($status)])
                : back()->withErrors(['email' => __($status)]);
});

Route::get('/reset-password/{token}', function ($token) {
    return redirect('/login')->with('status', 'Link reset password berhasil diklik! Silakan cek dokumentasi untuk mengganti password.');
})->name('password.reset');


// ==========================================
// RUTE PROTECTED (Wajib Login & Khusus Admin)
// ==========================================

Route::middleware(['auth', 'role:admin'])->group(function () {
    // Dashboard Admin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Laporan Admin
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

    // --- RUTE KELOLA HARGA BELI ---
    Route::get('/harga-beli', [HargaBeliController::class, 'index'])->name('harga_beli.index');
    Route::post('/harga-beli/store', [HargaBeliController::class, 'store'])->name('harga_beli.store');
    Route::post('/harga-beli/update/{id}', [HargaBeliController::class, 'update'])->name('harga_beli.update');
    Route::delete('/harga-beli/destroy/{id}', [HargaBeliController::class, 'destroy'])->name('harga_beli.destroy');

    // --- RUTE KELOLA SUMBER AIR (SUDAH DIPERBAIKI) ---
    Route::get('/sumber-air', [SumberAirController::class, 'index'])->name('sumber_air.index');
    Route::post('/sumber-air/store', [SumberAirController::class, 'store'])->name('sumber_air.store');
    Route::put('/sumber-air/update/{id}', [SumberAirController::class, 'update'])->name('sumber_air.update');
    Route::delete('/sumber-air/destroy/{id}', [SumberAirController::class, 'destroy'])->name('sumber_air.destroy');

    // --- RUTE KELOLA PETUGAS & AKSES SUMBER ---
    Route::get('/kelola-petugas', [KelolaPetugasController::class, 'index'])->name('petugas.index');
    Route::post('/kelola-petugas/store', [KelolaPetugasController::class, 'store'])->name('petugas.store');
    Route::post('/kelola-petugas/update-akses/{id}', [KelolaPetugasController::class, 'updateAkses'])->name('petugas.update_akses');
    Route::delete('/kelola-petugas/destroy/{id}', [KelolaPetugasController::class, 'destroy'])->name('petugas.destroy');
});

// ==========================================
// RUTE ADMIN & PETUGAS (Bisa Diakses Keduanya)
// ==========================================
Route::middleware(['auth'])->group(function () {
    // --- RUTE VERIFIKASI METERAN ---
    Route::get('/verifikasi-meteran', [PencatatanMeterController::class, 'index'])->name('verifikasi.index');
    Route::get('/verifikasi-meteran/{id}', [PencatatanMeterController::class, 'show'])->name('verifikasi.show');
    
    Route::put('/verifikasi-meteran/update/{id}', [PencatatanMeterController::class, 'updateStatus'])->name('verifikasi.update');
    Route::put('/verifikasi-meteran/edit/{id}', [PencatatanMeterController::class, 'updatePencatatan'])->name('verifikasi.edit');

    // --- RUTE LOGOUT ---
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    // Laporan Admin
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    // Tambahkan rute ini:
    Route::get('/laporan/cetak-pdf', [LaporanController::class, 'cetakPdf'])->name('laporan.pdf');
});