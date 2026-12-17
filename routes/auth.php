<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\PasswordController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    /*
    |--------------------------------------------------------------------------
    | Login User Internal
    |--------------------------------------------------------------------------
    | Aplikasi Masagi Service App hanya digunakan oleh user internal toko.
    | Customer tidak melakukan register/login, tetapi hanya menggunakan
    | fitur tracking dengan kode resi dan nomor HP.
    |
    | Register publik dan forgot password dinonaktifkan agar aplikasi tidak
    | memiliki fitur akun/email yang tidak digunakan pada proses bisnis Masagi.
    */

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    /*
    |--------------------------------------------------------------------------
    | Password & Logout
    |--------------------------------------------------------------------------
    | User internal tetap dapat mengganti password melalui halaman profile.
    | Logout tetap aktif untuk mengakhiri sesi login.
    */

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])
        ->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});