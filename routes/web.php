<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InspectionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - ISS Inspection Portal (Laravel 10)
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Public Inspection Certificate Print & QR Verification
Route::get('/inspections/{inspection}/print', [InspectionController::class, 'print'])
    ->name('inspections.print');

// Public Machine Verification Card (Scanned via QR Code)
Route::get('/verify/{identifier?}', [InspectionController::class, 'verify'])
    ->where('identifier', '.*')
    ->name('inspections.verify');

// Protected Application Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/company-profile', [DashboardController::class, 'companyProfile'])->name('company.profile');

    // Inspection CRUD
    Route::resource('inspections', InspectionController::class);
});
