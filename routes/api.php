<?php

Log::info('routes/api.php loaded');

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\GenresController;
use App\Http\Controllers\BookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::apiResource('/books', BookController::class);
Route::apiResource('/genres', GenresController::class);
Route::apiResource('/authors', AuthorController::class);
