<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ReviewController;
use App\Models\Review;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $dbReviews = Review::where('is_visible', true)->orderByDesc('created_at')->limit(20)->get(['id','name','from_location','rating','comment','created_at']);
    return view('welcome', compact('dbReviews'));
})->name('home');

Route::post('/bookings', [BookingController::class, 'store'])->middleware('throttle:10,1')->name('bookings.store');

Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
Route::post('/reviews', [ReviewController::class, 'store'])->middleware('throttle:5,1')->name('reviews.store');

Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->middleware('throttle:10,1')->name('admin.login.attempt');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

Route::middleware('admin.auth')->group(function () {
    Route::get('/admin/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::patch('/admin/bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.updateStatus');
    Route::delete('/admin/bookings/{booking}', [BookingController::class, 'destroy'])->name('bookings.destroy');

    Route::get('/admin/reviews', [ReviewController::class, 'adminIndex'])->name('admin.reviews');
    Route::patch('/admin/reviews/{review}/toggle', [ReviewController::class, 'toggleVisibility'])->name('admin.reviews.toggle');
    Route::delete('/admin/reviews/{review}', [ReviewController::class, 'destroy'])->name('admin.reviews.destroy');
});
