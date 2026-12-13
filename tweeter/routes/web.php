<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\TweetUserController;
use App\Http\Controllers\TweetController;

Route::get('/', function () {
    return view('login');
});

Route::post('/logout', [TweetUserController::class, 'logoutUser']);

Route::post('/services/login', [TweetUserController::class, 'loginUser']);

Route::post('/services/register', [TweetUserController::class, 'createUser']);

// Tweet routes
Route::post('/services/createOrUpdateTweet', [TweetController::class, 'createOrUpdateTweet']);
    // return response()->json([
    //     'success'  => 200,
    //     'data' => $email,
    // ]);

Route::post('/services/hideOrDeleteTweet', [TweetController::class, 'hideOrDeleteTweet']);
Route::get('/services/getAllTweets', [TweetController::class, 'getAllTweets']);
Route::get('/services/getUserTweets', [TweetController::class, 'getUserTweets']);


Route::get('register', function () {
    return view('register');
});

Route::get('profile/{user_id}', function () {
    return view('profile');
});

Route::view('/dashboard', 'dashboard');
