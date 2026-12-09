<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
});

Route::post('/login', function () {
    return view('dashboard');
});

Route::view('/dashboard', 'dashboard');
