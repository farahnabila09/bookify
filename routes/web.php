<?php

use Illuminate\Support\Facades\Route;
use App\Models\Facility;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AuthController;

// Homepage
Route::get('/', function () {
    $facilities = Facility::orderBy('name')->get();
    return view('home', compact('facilities'));
})->name('home');

// Login
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.submit');

// Register
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.submit');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// Facility details
Route::get('/facilities/{facility}', function (Facility $facility) {
    return view('facilities.show', compact('facility'));
})->name('facilities.show');

// Booking
Route::get('/facilities/{facility}/book', [BookingController::class, 'create'])
    ->name('bookings.create');

Route::post('/facilities/{facility}/book', [BookingController::class, 'store'])
    ->name('bookings.store');

// My Bookings
Route::get('/bookings', [BookingController::class, 'index'])
    ->name('bookings.index');

// Admin Bookings
Route::get('/admin/bookings', [BookingController::class, 'adminIndex'])
    ->name('admin.bookings');

Route::patch('/admin/bookings/{booking}/status', [BookingController::class, 'updateStatus'])
    ->name('admin.bookings.update');
