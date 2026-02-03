<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DiagnosaController;
use App\Http\Controllers\DiagnosaAdminController;
use App\Http\Controllers\DiagnosaAdminKonsultasiController;
use App\Http\Controllers\GejalaController;
use App\Http\Controllers\PenyakitController;
use App\Http\Controllers\RuleController;
use App\Http\Controllers\Auth\UserPasienAuthController;

/*
|--------------------------------------------------------------------------
| HALAMAN PUBLIK
|--------------------------------------------------------------------------
*/

Route::get('/', fn () => view('landing'))->name('home');
Route::get('/tentang', fn () => view('tentang'))->name('tentang');

/*
|--------------------------------------------------------------------------
| AUTH USER / PASIEN (CUSTOM)
|--------------------------------------------------------------------------
*/

Route::get('/login-user', [UserPasienAuthController::class, 'showLogin'])
    ->name('userpasien.login');

Route::post('/login-user', [UserPasienAuthController::class, 'login'])
    ->name('userpasien.login.submit');

Route::post('/logout-user', [UserPasienAuthController::class, 'logout'])
    ->name('userpasien.logout');

Route::get('/register-user', [UserPasienAuthController::class, 'showRegister'])
    ->name('userpasien.register');

Route::post('/register-user', [UserPasienAuthController::class, 'register'])
    ->name('userpasien.register.submit');

/*
|--------------------------------------------------------------------------
| PASIEN (WAJIB LOGIN PASIEN)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:userpasien')->group(function () {

    Route::get('/konsultasi', [DiagnosaController::class, 'index'])
        ->name('konsultasi.index');

    Route::post('/konsultasi/proses', [DiagnosaController::class, 'proses'])
        ->name('konsultasi.proses');

    Route::get('/konsultasi/hasil/{id}', [DiagnosaController::class, 'hasil'])
        ->name('konsultasi.hasil');
        // MODE PERTANYAAN (EARLY STOPPING)
    Route::get('/konsultasi-pertanyaan', [DiagnosaController::class, 'index'])
        ->name('konsultasi.pertanyaan');

    Route::post('/konsultasi/jawab', [DiagnosaController::class, 'jawab'])
        ->name('konsultasi.jawab');

    // HASIL
    Route::get('/konsultasi/hasil/{id}', [DiagnosaController::class, 'hasil'])
        ->name('konsultasi.hasil');
});

/*
|--------------------------------------------------------------------------
| ADMIN (LOGIN DEFAULT LARAVEL / BREEZE)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {



    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');

    Route::get('/admin-home', fn () => view('home'))->name('admin.home');

    Route::get('/admin/konsultasi', [DiagnosaAdminKonsultasiController::class, 'index'])
        ->name('admin.konsultasi.index');

    Route::post('/admin/konsultasi/proses', [DiagnosaAdminKonsultasiController::class, 'proses'])
        ->name('admin.konsultasi.proses');

    Route::get('/admin/konsultasi/hasil/{id}', [DiagnosaAdminKonsultasiController::class, 'hasil'])
        ->name('admin.konsultasi.hasil');

    Route::resource('gejala', GejalaController::class);
    Route::resource('penyakit', PenyakitController::class);
    Route::resource('rules', RuleController::class)->except(['edit','update','show']);

    Route::get('/diagnosa', [DiagnosaAdminController::class, 'index'])
        ->name('diagnosa.index');

    Route::delete('/diagnosa/{id}', [DiagnosaAdminController::class, 'destroy'])
        ->name('diagnosa.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| ROUTE AUTH BREEZE (WAJIB)
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
