<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\RentalController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);

        Route::get('/books', [RentalController::class, 'books']);
        Route::post('/rent', [RentalController::class, 'rentBook']);
        Route::post('/return/{id}', [RentalController::class, 'returnBook']);
        Route::get('/my-rentals', [RentalController::class, 'myRentals']);
    });
});
