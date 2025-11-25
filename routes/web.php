<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\CheckInController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminAirlineController;
use App\Http\Controllers\Admin\AdminTicketController;
use App\Http\Controllers\Admin\AdminBookingController;

/*
|--------------------------------------------------------------------------
| Guest Routes (Belum Login)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::redirect('/', '/login'); // redirect aman

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes (Sudah Login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // User Routes
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/search', [SearchController::class, 'index'])->name('search');
    Route::get('/history', [HistoryController::class, 'index'])->name('history');
    Route::get('/checkin', [CheckInController::class, 'index'])->name('checkin');
    Route::post('/checkin', [CheckInController::class, 'process'])->name('checkin.process');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

    // Booking Routes
    Route::get('/booking/input', [BookingController::class, 'input'])->name('booking.input');
    Route::get('/booking/seat', [BookingController::class, 'seat'])->name('booking.seat');
    Route::get('/booking/payment', [BookingController::class, 'payment'])->name('booking.payment');
    Route::post('/booking/success', [BookingController::class, 'success'])->name('booking.success');

    /*
    |--------------------------------------------------------------------------
    | Admin Panel Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // User Management
        Route::get('/users', [AdminUserController::class, 'index'])->name('users');
        Route::post('/users/{id}/role', [AdminUserController::class, 'updateRole'])->name('users.role');
        Route::delete('/users/{id}', [AdminUserController::class, 'destroy'])->name('users.delete');

        // Airline Management
        Route::get('/airlines', [AdminAirlineController::class, 'index'])->name('airlines');
        Route::post('/airlines', [AdminAirlineController::class, 'store'])->name('airlines.store');
        Route::put('/airlines/{id}', [AdminAirlineController::class, 'update'])->name('airlines.update');
        Route::delete('/airlines/{id}', [AdminAirlineController::class, 'destroy'])->name('airlines.delete');

        // Ticket Management
        Route::get('/tickets', [AdminTicketController::class, 'index'])->name('tickets');
        Route::post('/tickets', [AdminTicketController::class, 'store'])->name('tickets.store');
        Route::put('/tickets/{id}', [AdminTicketController::class, 'update'])->name('tickets.update');
        Route::delete('/tickets/{id}', [AdminTicketController::class, 'destroy'])->name('tickets.delete');

        // Booking Management
        Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings');
        Route::post('/bookings/{id}/checkin', [AdminBookingController::class, 'toggleCheckin'])->name('bookings.checkin');
        Route::delete('/bookings/{id}', [AdminBookingController::class, 'destroy'])->name('bookings.delete');
    });
});
