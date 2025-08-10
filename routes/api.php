<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\BookingSlotController;
use App\Http\Middleware\EnsureTokenIsValid;
use Illuminate\Support\Facades\Route;

Route::middleware(EnsureTokenIsValid::class)->group(function () {
    Route::get('/bookings', [BookingController::class, 'index']);
    Route::post('/bookings', [BookingController::class, 'store']);
    Route::delete('/bookings/{booking}', [BookingController::class, 'destroy']);

    Route::post('/bookings/{booking}/slots', [BookingSlotController::class, 'store']);
    Route::patch('/bookings/{booking}/slots/{slot}', [BookingSlotController::class, 'update']);
});
