<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->middleware('web')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
    Route::get('/me', [AuthController::class, 'me'])->middleware('auth:sanctum');
});

Route::prefix('news')->group(function () {
    Route::get('/', [NewsController::class, 'index']);
    Route::post('create', [NewsController::class, 'create'])->middleware('auth:sanctum');
    Route::put('update/{id}', [NewsController::class, 'update'])->middleware('auth:sanctum');
    Route::delete('delete/{id}', [NewsController::class, 'delete'])->middleware('auth:sanctum');
    Route::get('{id}', [NewsController::class, 'getById'])->middleware('auth:sanctum');
    Route::post('{id}/publish', [NewsController::class, 'accept'])->middleware(['auth:sanctum', AdminOnly::class]);
});

Route::prefix('categories')->group(function () {
    Route::get('/', [CategoryController::class, 'index']);
    Route::middleware(AdminOnly::class)->group(function () {
        Route::post('create', [CategoryController::class, 'create'])->middleware('auth:sanctum');
        Route::delete('delete/{id}', [CategoryController::class, 'delete'])->middleware('auth:sanctum');
        Route::put('update/{id}', [CategoryController::class, 'update'])->middleware('auth:sanctum');
        Route::get('{id}', [CategoryController::class, 'getById'])->middleware('auth:sanctum');
    });
});

Route::prefix('users')->middleware(AdminOnly::class)->group(function () {
    Route::get('/', [UserController::class, 'index'])->middleware('auth:sanctum');
    Route::post('create', [UserController::class, 'create'])->middleware('auth:sanctum');
    Route::put('update/{id}', [UserController::class, 'update'])->middleware('auth:sanctum');
    Route::delete('delete/{id}', [UserController::class, 'delete'])->middleware('auth:sanctum');
});
