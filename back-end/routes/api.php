<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\AdminAuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/


// Admin authentication routes
Route::post('login', [AdminAuthController::class, 'login']);
Route::post('register', [AdminAuthController::class, 'register']);

// Protected admin routes
Route::middleware('auth:sanctum')->group(function () {
     Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::apiResource('posts', PostController::class)->middleware('auth:sanctum');
    Route::apiResource('categories', CategoryController::class)->middleware('auth:sanctum');
    Route::post('/logout', [AdminAuthController::class, 'logout']);
}); 