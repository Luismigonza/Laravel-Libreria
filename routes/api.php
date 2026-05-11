<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::ApiResource('users', UserController::class);
Route::ApiResource('author', Api\AuthorController::class);
Route::ApiResource('editorial', Api\EditorialController::class);
Route::ApiResource('book', Api\BookController::class);

