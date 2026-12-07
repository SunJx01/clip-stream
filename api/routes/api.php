<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\VideoController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\LikeController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\FollowController;
use App\Http\Controllers\Api\SavedVideoController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);

Route::get('/videos', [VideoController::class, 'index']);
Route::get('/videos/trending', [VideoController::class, 'trending']);
Route::get('/videos/search', [VideoController::class, 'search']);
Route::get('/videos/{video}', [VideoController::class, 'show']);
Route::get('/videos/{video}/stream', [VideoController::class, 'stream']);
Route::get('/videos/{video}/thumbnail', [VideoController::class, 'thumbnail']);
Route::get('/videos/{video}/processing-status', [VideoController::class, 'processingStatus']);
Route::get('/users/{user}', [UserController::class, 'show']);
Route::get('/users/{user}/videos', [UserController::class, 'videos']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'me']);

    Route::get('/videos/following', [VideoController::class, 'following']);
    Route::post('/videos', [VideoController::class, 'store']);
    Route::put('/videos/{video}', [VideoController::class, 'update']);
    Route::delete('/videos/{video}', [VideoController::class, 'destroy']);
    Route::post('/videos/{video}/view', [VideoController::class, 'recordView']);
    Route::post('/videos/{video}/process', [VideoController::class, 'process']);

    Route::post('/videos/{video}/like', [LikeController::class, 'store']);
    Route::delete('/videos/{video}/like', [LikeController::class, 'destroy']);
    Route::get('/videos/{video}/likes', [LikeController::class, 'index']);

    Route::get('/videos/{video}/comments', [CommentController::class, 'index']);
    Route::post('/videos/{video}/comments', [CommentController::class, 'store']);
    Route::put('/comments/{comment}', [CommentController::class, 'update']);
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy']);

    Route::put('/users/profile', [UserController::class, 'updateProfile']);
    Route::get('/users/{user}/followers', [UserController::class, 'followers']);
    Route::get('/users/{user}/following', [UserController::class, 'following']);

    Route::post('/users/{user}/follow', [FollowController::class, 'store']);
    Route::delete('/users/{user}/follow', [FollowController::class, 'destroy']);

    Route::post('/videos/{video}/save', [SavedVideoController::class, 'store']);
    Route::delete('/videos/{video}/save', [SavedVideoController::class, 'destroy']);
    Route::get('/user/saved-videos', [SavedVideoController::class, 'index']);
});
