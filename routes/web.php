<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Models\Facility;
use Illuminate\Support\Facades\Route;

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

// Pages for logged-in users only
Route::middleware('auth')->group(function () {
    // Booking
    Route::get('/facilities/{facility}/book', [BookingController::class, 'create'])
        ->name('bookings.create');

    Route::post('/facilities/{facility}/book', [BookingController::class, 'store'])
        ->name('bookings.store');

    // My Bookings
    Route::get('/bookings', [BookingController::class, 'index'])
        ->name('bookings.index');
});

// Pages for admins only
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/bookings', [BookingController::class, 'adminIndex'])
        ->name('admin.bookings');

    Route::patch('/admin/bookings/{booking}/status', [BookingController::class, 'updateStatus'])
        ->name('admin.bookings.update');
});
