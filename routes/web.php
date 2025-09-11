<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Admin\BookingAdminController;
use App\Http\Controllers\AdminController;

Auth::routes();

Route::get('/', [BookingController::class, 'form'])->name('booking.form');
Route::post('/book', [BookingController::class, 'store'])->name('booking.store');

// Admin authentication routes
Route::get('/login', [AdminController::class, 'login'])->name('login');
Route::post('/login', [AdminController::class, 'authenticate'])->name('admin.authenticate');

Route::middleware('auth')->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/booking/{id}', [AdminController::class, 'bookingDetail'])->name('admin.booking.detail');
    Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');
});

Route::middleware(['auth'])->prefix('admin')->group(function() {
    Route::get('/bookings', [BookingAdminController::class, 'index'])->name('admin.bookings');
    Route::get('/inventory', [BookingAdminController::class, 'inventory'])->name('admin.inventory');
});
