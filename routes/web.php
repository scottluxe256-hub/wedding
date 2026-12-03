<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

// =======================================================
// 1. JALUR PUBLIK (Bisa Diakses Semua Orang / Meja Tamu)
// =======================================================
Route::get('/', [LoginController::class, 'index']);
Route::get('/undangan', [LoginController::class, 'index']);

// Halaman Utama Dashboard Tamu & Proses Check-in Hari H
Route::get('/dashboard-tamu', [LoginController::class, 'dashboardTamu']);
Route::post('/proses-checkin', [LoginController::class, 'prosesCheckin']);

// Form Tambah Tamu Khusus Meja Tamu (SUDAH BEBAS DARI AUTH!)
Route::get('/admin/tambah-tamu', [LoginController::class, 'tambahTamu']);
Route::post('/admin/tambah-tamu', [LoginController::class, 'simpanTamu']);

// Alur Login Form Admin
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/proses-login', [LoginController::class, 'prosesLogin']); 

// Trik VIP Enkripsi Password
Route::get('/setup-admin', function () {
    $user = App\Models\User::where('username', 'admin')->first();
    if ($user) {
        $user->password = Illuminate\Support\Facades\Hash::make('admin123');
        $user->save();
        return 'Berhasil, Scott! 🗿 Password admin sudah resmi di-Bcrypt oleh Laravel.';
    }
    return 'Gagal: Akun dengan username admin tidak ditemukan.';
});


// =======================================================
// 2. JALUR PRIVAT (Wajib Login Admin / Diproteksi 'auth')
// =======================================================
Route::middleware(['auth'])->group(function () {
    
    // Halaman Statistik Utama Admin
    Route::get('/dashboard', [LoginController::class, 'dashboard']);
    
    // Halaman Kelola Data Utama Admin
    Route::get('/kelola-data', [LoginController::class, 'kelolaData']);
    
    // Jalur Edit Tamu oleh Admin
    Route::get('/edit-tamu/{id}', [LoginController::class, 'editTamu']);
    Route::post('/edit-tamu/{id}', [LoginController::class, 'updateTamu']);

    // Jalur Hapus Tamu via AJAX
    Route::delete('/hapus-tamu/{id}', [LoginController::class, 'hapusTamu']);

    // Halaman Cetak Laporan Admin
    Route::get('/laporan', [LoginController::class, 'laporan']);

    // Jalur Logout Keamanan
    Route::get('/logout', [LoginController::class, 'logout']);
});
