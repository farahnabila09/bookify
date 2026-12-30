<?php

use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\FacilityStatisticsController;
use App\Http\Controllers\Admin\PendingCountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\FacilityScheduleController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WalkInSpaceController;
use App\Models\Facility;
use Illuminate\Support\Facades\Route;

// Pages for guests only (logged-in users are sent to the homepage)
Route::middleware('guest')->group(function () {
    // Login (max 5 attempts per minute to slow down password guessing)
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.submit');

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');

    // Forgot / reset password
    Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])
        ->name('password.request');

    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])
        ->middleware('throttle:5,1')
        ->name('password.email');

    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])
        ->name('password.reset');

    Route::post('/reset-password', [PasswordResetController::class, 'reset'])
        ->name('password.update');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// Public pages: anyone can browse facilities without logging in
// Homepage: facilities that need a booking
// Guests also see a welcome section with the campus photo and two walk-in space photos.
Route::get('/', function () {
    $facilities = Facility::bookable()->with(['photos', 'holidays'])->orderBy('name')->get();

    $walkInPhotos = auth()->guest()
        ? Facility::walkIn()->with('photos')->orderBy('name')->get()->filter(fn (Facility $space) => $space->image_url)->take(2)
        : collect();

    return view('home', compact('facilities', 'walkInPhotos'));
})->name('home');

// Walk-in spaces: places that need no booking (library, lounges, surau…)
Route::get('/walk-in-spaces', WalkInSpaceController::class)
    ->name('facilities.walk-in');

// Old address of the walk-in page
Route::permanentRedirect('/other-facilities', '/walk-in-spaces');

// Facility details
Route::get('/facilities/{facility}', function (Facility $facility) {
    return view('facilities.show', compact('facility'));
})->name('facilities.show');

// Pages for logged-in users only (guests are sent to the login page)
Route::middleware('auth')->group(function () {
    // Booking and My Bookings (students only - admins cannot book).
    // A guest who clicks "Book" is sent to the login page and comes back here afterwards.
    Route::middleware('student')->group(function () {
        Route::get('/facilities/{facility}/book', [BookingController::class, 'create'])
            ->name('bookings.create');

        Route::post('/facilities/{facility}/book', [BookingController::class, 'store'])
            ->name('bookings.store');

        // One week of free and taken slots for the "View schedule" pop-up
        Route::get('/facilities/{facility}/schedule', FacilityScheduleController::class)
            ->name('facilities.schedule');

        Route::get('/bookings', [BookingController::class, 'index'])
            ->name('bookings.index');

        Route::patch('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])
            ->name('bookings.cancel');

        // Printable proof that an approved booking is real (print or save as PDF)
        Route::get('/bookings/{booking}/proof', [BookingController::class, 'proof'])
            ->name('bookings.proof');
    });

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password');

    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])
        ->name('profile.photo');

    Route::delete('/profile/photo', [ProfileController::class, 'destroyPhoto'])
        ->name('profile.photo.destroy');

    Route::patch('/profile/theme', [ProfileController::class, 'updateTheme'])
        ->name('profile.theme');

    Route::patch('/profile/language', [ProfileController::class, 'updateLanguage'])
        ->name('profile.language');
});

// Pages for admins only
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Booking requests dashboard
    Route::get('/bookings', [BookingController::class, 'adminIndex'])
        ->name('bookings');

    Route::patch('/bookings/{booking}/status', [BookingController::class, 'updateStatus'])
        ->name('bookings.update');

    // Number of pending requests, polled by the menu so its red count updates without a refresh
    Route::get('/pending-count', PendingCountController::class)
        ->name('pending-count');

    // Facility management (CRUD)
    Route::get('/facilities/{facility}/delete', [AdminFacilityController::class, 'confirmDelete'])
        ->name('facilities.delete');

    Route::resource('facilities', AdminFacilityController::class)
        ->except('show');

    // Statistics & Users: one page with two tabs (separate from approving bookings)
    Route::get('/statistics', [FacilityStatisticsController::class, 'statistics'])
        ->name('statistics');

    Route::get('/users', [FacilityStatisticsController::class, 'users'])
        ->name('users.index');
});
