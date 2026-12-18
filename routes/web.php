<?php

use App\Http\Controllers\OrderHistoryController;
use App\Http\Controllers\ShipmentController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'auth.login')->name('home');
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');
Route::view('/dashboard', 'dashboard')->name('dashboard');
Route::get('/shipments/create', [ShipmentController::class, 'create'])->name('shipments.create');
Route::post('/shipments/confirm', [ShipmentController::class, 'confirm'])->name('shipments.confirm');
Route::get('/shipments/confirmation', [ShipmentController::class, 'showConfirmation'])->name('shipments.confirmation');
Route::post('/shipments', [ShipmentController::class, 'store'])->name('shipments.store');
Route::get('/orders', [OrderHistoryController::class, 'index'])->name('orders.index');
Route::get('/profile', [OrderHistoryController::class, 'profile'])->name('profile');
