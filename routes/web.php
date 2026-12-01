<?php

use App\Http\Controllers\CertificateController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('certificates.create')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    // Certificate Management
    Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates.index');
    Route::get('/certificates/create', [CertificateController::class, 'create'])->name('certificates.create');
    Route::post('/certificates', [CertificateController::class, 'store'])->name('certificates.store');
    Route::get('/certificates/verify/{token}', [CertificateController::class, 'verify'])->name('certificates.verify');

    // View a specific certificate
    Route::get('/certificate/{id}', [CertificateController::class, 'show'])->name('template');
    Route::get('/certificate/{id}/download', [CertificateController::class, 'downloadPdf'])->name('certificates.download');
    
    // Route names for navigation compatibility
    Route::get('/dashboard', fn() => redirect()->route('certificates.create'))->name('dashboard');
    Route::get('/my-certificates', fn() => redirect()->route('certificates.index'))->name('certificates');
});
