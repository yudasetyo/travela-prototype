<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\PackageBankController;
use App\Http\Controllers\PackageBookingController;
use App\Http\Controllers\PackageTourController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontController::class, 'index'])->name('front.index');
Route::get('/category/{category:slug}', [FrontController::class, 'category'])->name('front.category');
Route::get('/details/{packageTour:slug}', [FrontController::class, 'details'])->name('front.details');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware('can:checkout package')->group(function() {
        Route::get('/book/{packageTour:slug}', [FrontController::class, 'book'])->name('front.book');

        Route::post('/book/save/{packageTour:slug}', [FrontController::class, 'bookStore'])->name('front.book.store');

        Route::get('/book/choose-bank/{packageBooking}', [FrontController::class, 'chooseBank'])->name('front.chooseBank');

        Route::patch('/book/choose-bank/{packageBooking}/save', [FrontController::class, 'chooseBankStore'])->name('front.chooseBankStore');

        Route::get('/book/payment/{packageBooking}', [FrontController::class, 'bookPayment'])->name('front.bookPayment');

        Route::patch('/book/payment/{packageBooking}/save', [FrontController::class, 'bookPaymentStore'])->name('front.bookPaymentStore');

        Route::get('/book-finish', [FrontController::class, 'bookFinish'])->name('front.bookFinish');
    });

    Route::prefix('dashboard')->name('dashboard.')->group(function() {
        Route::middleware('can:view orders')->group(function() {
            Route::get('/my-bookings', [DashboardController::class, 'myBookings'])->name('bookings');
            Route::get('/my-bookings/details/{packageBooking}', [DashboardController::class, 'bookingDetails'])->name('booking.details');
        });
    });

    route::prefix('admin')->name('admin.')->group(function() {
        Route::middleware('can:manage categories')->group(function() {
            Route::resource('categories', CategoryController::class);
        });

        Route::middleware('can:manage packages')->group(function() {
            Route::resource('package_tours', PackageTourController::class);
        });

        Route::middleware('can:manage package banks')->group(function() {
            Route::resource('package_banks', PackageBankController::class);
        });

        Route::middleware('can:manage transactions')->group(function() {
            Route::resource('package_bookings', PackageBookingController::class);
        });
    });
});

require __DIR__.'/auth.php';
