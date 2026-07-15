<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KRSController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\KelasController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ==========================================
// RUTE DI LUAR LOGIN (BISA DIAKSES PUBLIK)
// ==========================================
Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', [AuthController::class, 'registerView'])->name('register.view');
Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::get('/login', [AuthController::class, 'loginView'])->name('login.view');
Route::post('/login', [AuthController::class, 'login'])->name('login');


// ==========================================
// RUTE DI DALAM LOGIN (WAJIB LOGIN DULU)
// ==========================================
Route::middleware('auth')->group(function(){
    
    // Halaman Utama setelah Login (Dashboard)
    Route::get('/dashboard', function() {
        return view('dashboard'); 
    })->name('dashboard');

    // Proses Logout
    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    })->name('logout');

    // Rute Resource Otomatis untuk Semua Fitur Master (UAS PWL)
    Route::resource('/mahasiswa', MahasiswaController::class);
    Route::resource('/dosen', DosenController::class);
    Route::resource('/jurusan', JurusanController::class);
    Route::resource('/kelas', KelasController::class);
    Route::resource('/matakuliah', MataKuliahController::class);
    Route::resource('/krs', KRSController::class);

});