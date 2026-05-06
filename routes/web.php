<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PowerZoneController;
use App\Http\Controllers\FarmerController;
use App\Http\Controllers\ConnectionController;
use App\Http\Controllers\BillController;

// Auth routes (guests only)
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/bills/generate', [DashboardController::class, 'generateBills'])->name('bills.generate');
    Route::resource('power',       PowerZoneController::class);
    Route::resource('farmers',     FarmerController::class);
    Route::resource('connections', ConnectionController::class);
    Route::get('/bills/{bill}/pdf', [BillController::class, 'exportPdf'])->name('bills.pdf');
    Route::resource('bills',       BillController::class);
});
