<?php

use App\Http\Controllers\TweetController;
use App\Http\Controllers\TweetLikeController;
use App\Http\Controllers\TweetUserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
})->name('login');

Route::post('/logout', [TweetUserController::class, 'logoutUser']);

Route::post('/services/login', [TweetUserController::class, 'loginUser']);

Route::post('/services/register', [TweetUserController::class, 'createUser']);
Route::post('/services/updateUser', [TweetUserController::class, 'updateUser']);
Route::post('/services/changePasswordUser', [TweetUserController::class, 'changePasswordUser']);

// Tweet routes
Route::post('/services/createOrUpdateTweet', [TweetController::class, 'createOrUpdateTweet']);
// return response()->json([
//     'success'  => 200,
//     'data' => $email,
// ]);

Route::get('/dashboard', [TweetController::class, 'index']);
Route::get('/services/getAllTweets', [TweetController::class, 'getAllTweets']);
Route::get('/services/getUserTweets', [TweetController::class, 'getUserTweets']);
Route::post('/services/hideOrDeleteTweet', [TweetController::class, 'hideOrDeleteTweet']);


Route::post('/services/likeOrUnlikeTweet', [TweetLikeController::class, 'likeOrUnlikeTweet']);

Route::get('register', function () {
    return view('register');
});

Route::get('profile/{user_id}', [TweetUserController::class, 'showProfile']);

