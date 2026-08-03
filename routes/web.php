<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/salam', function () {
    return "selamat datang di web laravel brigif";
});

Route::get('/hello', function () {
    return view('hello');
});
