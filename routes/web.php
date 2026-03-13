<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoomTypeController;

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected routes
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Reservasi
    Route::resource('reservations', ReservationController::class);

    // Kamar
    Route::get('/rooms/check-availability', [RoomController::class, 'checkAvailability'])->name('rooms.check-availability');
    Route::resource('rooms', RoomController::class);

    // Tipe Kamar
    Route::resource('room_types', RoomTypeController::class);

    // Print Reservasi
    Route::get('/reservations/{reservation}/print', [ReservationController::class, 'print'])->name('reservations.print');

    // Manajemen Pengguna (Admin only)
    Route::middleware(['auth'])->group(function () {
        Route::post('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::resource('users', UserController::class);
    });
});
