<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Admin\BookingAdminController;


Auth::routes();

Route::get('/', [BookingController::class, 'form'])->name('booking.form');
Route::post('/book', [BookingController::class, 'store'])->name('booking.store');

Route::middleware(['auth'])->prefix('admin')->group(function() {
    Route::get('/bookings', [BookingAdminController::class, 'index'])->name('admin.bookings');
    Route::get('/inventory', [BookingAdminController::class, 'inventory'])->name('admin.inventory');
});

