<?php

use App\Http\Controllers\api\AuthController;
use App\Http\Controllers\api\CommentAndReplyController;
use App\Http\Controllers\api\FeedController;
use App\Http\Controllers\api\FeedLikeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);



Route::middleware('auth:sanctum')->group(function () {

    Route::get('/feeds', [FeedController::class, 'index']);
    Route::post('/feeds', [FeedController::class, 'store']);


    Route::post('/feeds/{feed}/like', [FeedLikeController::class, 'toggle']);
    Route::get('/feeds/{feed}/likes', [FeedLikeController::class, 'users']);

    // Get Comments + Replies
    Route::get('/feeds/{feed}/comments', [CommentAndReplyController::class, 'index']);
    // Add Comment
    Route::post('/feeds/{feed}/comments', [CommentAndReplyController::class, 'store']);
    // Add Reply
    Route::post('/comments/{comment}/reply', [CommentAndReplyController::class, 'reply']);
});
