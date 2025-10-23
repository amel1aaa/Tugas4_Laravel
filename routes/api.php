<?php

Log::info('routes/api.php loaded');

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\GenresController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TransactionsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//Routes untuk user
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');

// Auth
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:api');


// Bisa diakses oleh customer tanpa login
Route::apiResource('/books', BookController::class)->only(['index', 'show']);
Route::apiResource('/genres', GenresController::class)->only(['index', 'show']);
Route::apiResource('/authors', AuthorController::class)->only(['index', 'show']);

     
Route::middleware(['auth:api'])->group(function () {
    // diakses customer
    Route::apiResource('/transactions', TransactionsController::class)->only(['store', 'show']);
    Route::post('/transactions/{id}', [TransactionsController::class, 'update']);

    // Hanya bisa diakses oleh admin
    Route::middleware(['role:admin'])->group(function () {
        Route::apiResource('/books', BookController::class)->only(['store', 'update', 'destroy']);
        Route::apiResource('/genres', GenresController::class)->only(['store', 'update', 'destroy']);
        Route::apiResource('/authors', AuthorController::class)->only(['store', 'update', 'destroy']);

        Route::apiResource('/transactions', TransactionsController::class)->only(['index', 'destroy']);

    });
    
}); 
