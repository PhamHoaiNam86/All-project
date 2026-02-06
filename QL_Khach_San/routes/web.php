<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordController;

// Public routes
Route::get('/', function () {
    return redirect('/login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/change-password', [PasswordController::class, 'showChangePasswordForm'])->name('password.change');
    Route::post('/change-password', [PasswordController::class, 'changePassword']);
    
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    
    // Resources
    Route::resource('rooms', \App\Http\Controllers\RoomController::class);
    Route::resource('services', \App\Http\Controllers\ServiceController::class);
    Route::resource('customers', \App\Http\Controllers\CustomerController::class);
    Route::resource('bookings', \App\Http\Controllers\BookingController::class);
    
    Route::resource('payments', \App\Http\Controllers\PaymentController::class)->except(['edit', 'update', 'destroy']);
    Route::get('/reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
});
