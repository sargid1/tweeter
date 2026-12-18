<?php

use App\Http\Controllers\TweetController;
use App\Http\Controllers\TweetLikeController;
use App\Http\Controllers\TweetUserController;
use App\Http\Controllers\TweetCommentController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\SocialAuthController;

// Default pages
Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return view('login');
    })->name('login');

    Route::get('/register', function () {
        return view('register');
    });

    Route::get('/policy', function () {
        return view('policy');
    });
});

// User Routes
Route::post('/logout', [TweetUserController::class, 'logoutUser']);
Route::post('/services/login', [TweetUserController::class, 'loginUser']);
Route::post('/services/register', [TweetUserController::class, 'createUser']);
Route::post('/services/updateUser', [TweetUserController::class, 'updateUser']);
Route::post('/services/changePasswordUser', [TweetUserController::class, 'changePasswordUser']);
Route::get('profile/{user_id}', [TweetUserController::class, 'showProfile']);

// Tweet routes
Route::post('/services/createOrUpdateTweet', [TweetController::class, 'createOrUpdateTweet']);
Route::get('/dashboard', [TweetController::class, 'index']);
Route::get('/services/getAllTweets', [TweetController::class, 'getAllTweets']);
Route::get('/services/getUserTweets', [TweetController::class, 'getUserTweets']);
Route::post('/services/hideOrDeleteTweet', [TweetController::class, 'hideOrDeleteTweet']);
Route::get('/post/{post_id}', [TweetController::class, 'getPostDetailsComments']);

Route::get('/services/search', [SearchController::class, 'search'])->name('search');

// Comment routes
Route::post('/services/createOrUpdateComment', [TweetCommentController::class, 'createOrUpdateComment']);
Route::post('/services/deleteComment', [TweetCommentController::class, 'deleteComment']);

// Like routes
Route::post('/services/likeOrUnlikeTweet', [TweetLikeController::class, 'likeOrUnlikeTweet']);

// Google/ Facebook login API

Route::get('/auth/{provider}/redirect', [SocialAuthController::class, 'redirect'])
    ->whereIn('provider', ['google', 'facebook'])
    ->name('social.redirect');

Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback'])
    ->whereIn('provider', ['google', 'facebook'])
    ->name('social.callback');

