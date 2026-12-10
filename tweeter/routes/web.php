<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('login');
});

Route::post('/login', function () {
    return view('dashboard');
});

Route::post('/services/register', function (Request $request) {
    // 1. Validate the incoming form fields
    // $validated = $request->validate([
    //     'username' => 'required|string|max:50',
    //     'content'  => 'required|string',
    // ]);

    // 2. Access specific inputs
    $email  = $request->input('email'); // or $request->username
    $allData  = $request->all();

    // 3. Process or save data (e.g., Eloquent or DB query)
    // TweetPost::create($validated);

        return response()->json([
        'success'  => 200,
        'data' => $email,
    ]);

});

Route::get('register', function () {
    return view('register');
});

Route::view('/dashboard', 'dashboard');
