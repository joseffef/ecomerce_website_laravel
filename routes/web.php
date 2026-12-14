<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PasswordResetController;

Route::get('/login', function () {
    return redirect('http://localhost:5173/login');
})->name('login');

Route::middleware('throttle:5,1')->group(function () {

    Route::post('/login', [AuthController::class, 'login']);

    Route::post('/register', [AuthController::class, 'register']);

});

Route::middleware('auth:web')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::post('/logout', [DashboardController::class, 'logout'])
        ->name('logout');

});

Route::post('/forgot-password', [
    PasswordResetController::class,
    'forgotPassword'
])->middleware('throttle:5,1')->name('password.email');

Route::post('/reset-password', [
    PasswordResetController::class,
    'resetPassword'
])->middleware('throttle:5,1')->name('password.update');