<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;      
use App\Http\Controllers\DashboardController;  
use App\Http\Controllers\SiswaController;     
use App\Http\Controllers\GuruController;       
use App\Http\Controllers\ArticleController;   


// 1. ROUTE UNTUK TAMU (Belum Login)
Route::middleware('guest')->group(function () {
    // Halaman Login (Tampilan Awal)
    Route::get('/', function () {
        return view('auth.custom-login');
    })->name('login');

    // Proses Submit Login (Ke AuthController)
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// 2. ROUTE YANG DILINDUNGI (Harus Login Dulu)
Route::middleware(['auth'])->group(function () {
    
    // Proses Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Halaman Dashboard Utama
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD Data (Siswa, Guru, Artikel)
    Route::resource('siswas', SiswaController::class);
    Route::resource('gurus', GuruController::class);
    Route::resource('articles', ArticleController::class);

});