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
    // return response()->json([
    //     'success'  => 200,
    //     'data' => $email,
    // ]);


Route::get('register', function () {
    return view('register');
});

Route::view('/dashboard', 'dashboard');
