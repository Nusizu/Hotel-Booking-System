<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Customer;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Publik (Guest boleh melihat landing page & detail hotel)
|--------------------------------------------------------------------------
*/
Route::get('/', [Customer\HomeController::class, 'index'])->name('home');
Route::get('/hotels', [Customer\HotelController::class, 'index'])->name('hotels.index');
Route::get('/hotels/{hotel:slug}', [Customer\HotelController::class, 'show'])->name('hotels.show');

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.process');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.process');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Customer & Admin (harus login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/bookings', [Customer\BookingController::class, 'index'])->name('bookings.index');
    Route::get('/rooms/{room:slug}/book', [Customer\BookingController::class, 'create'])->name('bookings.create');
    Route::post('/rooms/{room:slug}/book', [Customer\BookingController::class, 'store'])->name('bookings.store');
    Route::get('/rooms/{room:slug}/availability', [Customer\BookingController::class, 'availability'])->name('bookings.availability');
    Route::get('/bookings/{booking}', [Customer\BookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{booking}/cancel', [Customer\BookingController::class, 'cancel'])->name('bookings.cancel');

    Route::get('/bookings/{booking}/pay', [Customer\PaymentController::class, 'create'])->name('payments.create');
    Route::post('/bookings/{booking}/pay', [Customer\PaymentController::class, 'store'])->name('payments.store');

    Route::get('/bookings/{booking}/invoice', [InvoiceController::class, 'show'])->name('invoices.show');
    Route::get('/bookings/{booking}/invoice/pdf', [InvoiceController::class, 'download'])->name('invoices.download');
});

/*
|--------------------------------------------------------------------------
| Admin (role: admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('hotels', Admin\HotelController::class);
    Route::resource('room-types', Admin\RoomTypeController::class);
    Route::resource('rooms', Admin\RoomController::class);
    Route::resource('bookings', Admin\BookingController::class);
    Route::resource('payments', Admin\PaymentController::class);
    Route::resource('users', Admin\UserController::class);
});
