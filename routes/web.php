<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\OrderHistoryController;

// Halaman utama
Route::redirect('/', '/login');

// Register dan Login
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

// Halaman yang wajib login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::view('/dashboard', 'dashboard')->name('dashboard');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Pengiriman
    Route::get('/shipments/create', [ShipmentController::class, 'create'])->name('shipments.create');
    Route::post('/shipments/confirm', [ShipmentController::class, 'confirm'])->name('shipments.confirm');
    Route::get('/shipments/confirmation', [ShipmentController::class, 'showConfirmation'])->name('shipments.confirmation');
    Route::post('/shipments', [ShipmentController::class, 'store'])->name('shipments.store');

    // Edit pesanan
    Route::get('/shipments/{id}/edit', [ShipmentController::class, 'edit'])->name('shipments.edit');

    // Update pesanan
    Route::put('/shipments/{id}', [ShipmentController::class, 'update'])->name('shipments.update');

    // Delete pesanan
    Route::delete('/shipments/{id}', [ShipmentController::class, 'destroy'])->name('shipments.destroy');

    // Riwayat dan profil
    Route::get('/orders', [OrderHistoryController::class, 'index'])->name('orders.index');
    Route::get('/profile', [OrderHistoryController::class, 'profile'])->name('profile');
});