<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\LikeController;

/*
|--------------------------------------------------------------------------
| Public API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register public API routes for your application. These
| routes are loaded without authentication middleware for public access.
|
*/

// Public routes (no authentication required)
Route::get('public/posts', [PostController::class, 'publicIndex']);
Route::get('public/posts/{id}', [PostController::class, 'publicShow']);
Route::get('public/categories', [CategoryController::class, 'publicIndex']);
Route::get('public/posts/{postId}/comments', [CommentController::class, 'index']);
Route::post('public/posts/{postId}/comments', [CommentController::class, 'store']);
Route::post('public/posts/{postId}/like', [LikeController::class, 'store']);
Route::get('public/posts/{postId}/likes', [LikeController::class, 'show']);
