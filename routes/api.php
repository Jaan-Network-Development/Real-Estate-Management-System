<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\BookingController;
use App\Http\Controllers\Api\V1\CalendarController;
use App\Http\Controllers\Api\V1\CustomerController;
use App\Http\Controllers\Api\V1\DashboardController;
use App\Http\Controllers\Api\V1\FacebookPostController;
use App\Http\Controllers\Api\V1\InquiryController;
use App\Http\Controllers\Api\V1\PropertyController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::post('auth/login', [AuthController::class, 'login'])->middleware('throttle:auth')->name('login');

    Route::middleware(['auth:sanctum', 'api.agency', 'throttle:app'])->group(function () {
        Route::get('me', [AuthController::class, 'me'])->name('me');
        Route::post('auth/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('dashboard', [DashboardController::class, 'index'])->middleware('permission:dashboard.view')->name('dashboard');

        Route::middleware('permission:properties.view')->group(function () {
            Route::get('lookups', [PropertyController::class, 'lookups'])->name('lookups');
            Route::get('properties', [PropertyController::class, 'index'])->name('properties.index');
            Route::get('properties/{property}', [PropertyController::class, 'show'])->name('properties.show');
            Route::get('properties/{property}/photos/{image}', [PropertyController::class, 'photo'])->scopeBindings()->name('properties.photos.show');
        });

        Route::get('calendar', [CalendarController::class, 'index'])->middleware('permission:calendar.view')->name('calendar');

        Route::middleware('permission:bookings.view')->group(function () {
            Route::get('bookings', [BookingController::class, 'index'])->name('bookings.index');
            Route::get('bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
        });

        Route::middleware('permission:bookings.manage')->group(function () {
            Route::post('bookings', [BookingController::class, 'store'])->name('bookings.store');
            Route::put('bookings/{booking}', [BookingController::class, 'update'])->name('bookings.update');
            Route::delete('bookings/{booking}', [BookingController::class, 'destroy'])->name('bookings.destroy');
            Route::post('bookings/{booking}/confirm', [BookingController::class, 'confirm'])->name('bookings.confirm');
            Route::post('bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
            Route::post('bookings/{booking}/complete', [BookingController::class, 'complete'])->name('bookings.complete');
            Route::post('bookings/{booking}/reschedule', [BookingController::class, 'reschedule'])->name('bookings.reschedule');
        });

        Route::middleware('permission:customers.manage')->group(function () {
            Route::get('customers', [CustomerController::class, 'index'])->name('customers.index');
            Route::post('customers', [CustomerController::class, 'store'])->name('customers.store');
            Route::get('customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');
            Route::put('customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
        });

        Route::middleware('permission:inquiries.manage')->group(function () {
            Route::get('inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
            Route::post('inquiries', [InquiryController::class, 'store'])->name('inquiries.store');
            Route::post('inquiries/{inquiry}/status', [InquiryController::class, 'updateStatus'])->name('inquiries.status');
        });

        Route::middleware('permission:facebook.manage')->group(function () {
            Route::get('facebook', [FacebookPostController::class, 'index'])->name('facebook.index');
            Route::get('facebook/draft/{property}', [FacebookPostController::class, 'draft'])->name('facebook.draft');
            Route::post('facebook', [FacebookPostController::class, 'store'])->name('facebook.store');
        });
    });
});
