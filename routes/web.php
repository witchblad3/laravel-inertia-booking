<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ServiceController::class, 'index'])->name('services.index');
Route::get('/service', [ServiceController::class, 'show'])->name('services.show');
Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');

